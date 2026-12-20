<?php

namespace App\Controllers;

use App\Libraries\CoverUploadException;
use App\Libraries\LoanFine;
use App\Libraries\LoanService;
use App\Models\BookModel;
use App\Models\CategoryModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Admin extends BaseController
{
    public function index()
    {
        $db = db_connect();

        return view('admin/dashboard', [
            'books' => $db->table('books')->countAllResults(),
            'members' => $db->table('users')->where('role', 'anggota')->countAllResults(),
            'activeLoans' => $db->table('loans')->where('tgl_kembali', null)->countAllResults(),
            'lateLoans' => $db->table('loans')
                ->where('tgl_kembali', null)
                ->where('jatuh_tempo <', date('Y-m-d'))
                ->countAllResults(),
        ]);
    }

    public function books()
    {
        $books = model(BookModel::class)
            ->select('books.*, categories.nama AS kategori')
            ->join('categories', 'categories.id = books.category_id')
            ->orderBy('books.judul', 'ASC')
            ->findAll();

        return view('admin/books', [
            'books' => $books,
            'success' => session('success'),
            'error' => session('error'),
        ]);
    }

    public function newBook()
    {
        return view('admin/book-form', [
            'book' => null,
            'categories' => model(CategoryModel::class)->findAll(),
            'errors' => session('errors') ?? [],
        ]);
    }

    public function createBook()
    {
        if (! $this->validate($this->bookRules())) {
            return redirect()->to(site_url('admin/buku/tambah'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        try {
            $cover = $this->storeCoverUpload();
        } catch (CoverUploadException $exception) {
            return redirect()->to(site_url('admin/buku/tambah'))
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        $stock = (int) $this->request->getPost('stok_total');
        $inserted = model(BookModel::class)->insert($this->bookData($stock, $stock, $cover));

        if ($inserted === false) {
            return redirect()->to(site_url('admin/buku/tambah'))
                ->withInput()
                ->with('error', 'Buku gagal disimpan.');
        }

        return redirect()->to(site_url('admin/buku'))->with('success', 'Buku berhasil ditambahkan.');
    }

    public function editBook(int $id)
    {
        $book = model(BookModel::class)->find($id);

        if ($book === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/book-form', [
            'book' => $book,
            'categories' => model(CategoryModel::class)->findAll(),
            'errors' => session('errors') ?? [],
        ]);
    }

    public function updateBook(int $id)
    {
        if (! $this->validate($this->bookRules())) {
            return redirect()->to(site_url('admin/buku/' . $id . '/edit'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model = model(BookModel::class);
        $book = $model->find($id);

        if ($book === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $borrowed = (int) $book['stok_total'] - (int) $book['stok_tersedia'];
        $total = (int) $this->request->getPost('stok_total');

        if ($total < $borrowed) {
            return redirect()->to(site_url('admin/buku/' . $id . '/edit'))
                ->withInput()
                ->with('error', 'Stok total tidak boleh kurang dari jumlah buku yang sedang dipinjam.');
        }

        try {
            $cover = $this->storeCoverUpload($book['cover']);
        } catch (CoverUploadException $exception) {
            return redirect()->to(site_url('admin/buku/' . $id . '/edit'))
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        if (! $model->update($id, $this->bookData($total, $total - $borrowed, $cover))) {
            return redirect()->to(site_url('admin/buku/' . $id . '/edit'))
                ->withInput()
                ->with('error', 'Perubahan buku gagal disimpan.');
        }

        return redirect()->to(site_url('admin/buku'))->with('success', 'Buku berhasil diperbarui.');
    }

    public function deleteBook(int $id)
    {
        $db = db_connect();

        if ($db->table('loans')->where('book_id', $id)->countAllResults() > 0) {
            return redirect()->to(site_url('admin/buku'))
                ->with('error', 'Buku tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
        }

        if (! model(BookModel::class)->delete($id)) {
            return redirect()->to(site_url('admin/buku'))->with('error', 'Buku gagal dihapus.');
        }

        return redirect()->to(site_url('admin/buku'))->with('success', 'Buku berhasil dihapus.');
    }

    public function users()
    {
        $users = db_connect()->table('users')
            ->select('id, nama, email, no_hp, alamat, role, created_at')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/users', [
            'users' => $users,
            'success' => session('success'),
            'error' => session('error'),
        ]);
    }

    public function updateUserRole(int $id)
    {
        $role = $this->request->getPost('role');

        if (! in_array($role, ['anggota', 'admin'], true)) {
            return redirect()->to(site_url('admin/pengguna'))->with('error', 'Peran pengguna tidak valid.');
        }

        if ($id === (int) session('user_id')) {
            return redirect()->to(site_url('admin/pengguna'))->with('error', 'Peran akun yang sedang digunakan tidak dapat diubah.');
        }

        $db = db_connect();
        $user = $db->table('users')->select('id, role')->where('id', $id)->get()->getRowArray();

        if ($user === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($user['role'] === 'admin' && $role !== 'admin'
            && $db->table('users')->where('role', 'admin')->countAllResults() <= 1) {
            return redirect()->to(site_url('admin/pengguna'))->with('error', 'Setidaknya harus ada satu admin.');
        }

        $db->table('users')->where('id', $id)->update(['role' => $role]);

        return redirect()->to(site_url('admin/pengguna'))->with('success', 'Peran pengguna berhasil diperbarui.');
    }

    public function deleteUser(int $id)
    {
        if ($id === (int) session('user_id')) {
            return redirect()->to(site_url('admin/pengguna'))->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        $db = db_connect();
        $user = $db->table('users')->select('id, role')->where('id', $id)->get()->getRowArray();

        if ($user === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($user['role'] === 'admin' && $db->table('users')->where('role', 'admin')->countAllResults() <= 1) {
            return redirect()->to(site_url('admin/pengguna'))->with('error', 'Admin terakhir tidak dapat dihapus.');
        }

        if ($db->table('loans')->where('user_id', $id)->countAllResults() > 0) {
            return redirect()->to(site_url('admin/pengguna'))
                ->with('error', 'Pengguna tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        (new UserModel())->delete($id);

        return redirect()->to(site_url('admin/pengguna'))->with('success', 'Pengguna berhasil dihapus.');
    }

    public function loans()
    {
        $status = (string) $this->request->getGet('status');
        $builder = db_connect()->table('loans')
            ->select('loans.*, users.nama AS nama_anggota, users.email, books.judul')
            ->join('users', 'users.id = loans.user_id')
            ->join('books', 'books.id = loans.book_id');

        if ($status === 'aktif') {
            $builder->where('loans.tgl_kembali', null);
        } elseif ($status === 'kembali') {
            $builder->where('loans.tgl_kembali IS NOT NULL', null, false);
        } else {
            $status = 'semua';
        }

        $loans = $builder->orderBy('loans.tgl_pinjam', 'DESC')->get()->getResultArray();

        foreach ($loans as &$loan) {
            $loan['hari_terlambat'] = LoanFine::lateDays(
                $loan['jatuh_tempo'],
                $loan['tgl_kembali'] ?? date('Y-m-d'),
            );
            $loan['denda_tampil'] = $loan['tgl_kembali'] === null
                ? LoanFine::amount($loan['jatuh_tempo'])
                : (int) $loan['denda'];
        }
        unset($loan);

        return view('admin/loans', [
            'loans' => $loans,
            'status' => $status,
            'success' => session('success'),
            'error' => session('error'),
        ]);
    }

    public function returnLoan(int $id)
    {
        $fine = (new LoanService())->returnLoan($id);

        if ($fine === null) {
            return redirect()->to(site_url('admin/peminjaman'))
                ->with('error', 'Peminjaman tidak ditemukan atau sudah dikembalikan.');
        }

        return redirect()->to(site_url('admin/peminjaman'))
            ->with('success', 'Buku dikembalikan. Denda: Rp' . number_format($fine, 0, ',', '.') . '.');
    }

    public function reports()
    {
        $month = $this->request->getGet('bulan');

        if (! is_string($month) || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = date('Y-m');
        }

        return view('admin/reports', $this->monthlyReport($month));
    }

    public function exportExcel()
    {
        $month = $this->requestedMonth();
        if ($month === null) {
            return $this->response->setStatusCode(400)->setBody('Bulan laporan tidak valid.');
        }

        $report = $this->monthlyReport($month);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan ' . $month);
        $sheet->setCellValue('A1', 'Laporan Perpustakaan');
        $sheet->setCellValue('A2', 'Bulan');
        $sheet->setCellValue('B2', $month);
        $sheet->setCellValue('A3', 'Peminjaman');
        $sheet->setCellValue('B3', $report['summary']['pinjaman']);
        $sheet->setCellValue('A4', 'Pengembalian');
        $sheet->setCellValue('B4', $report['summary']['pengembalian']);
        $sheet->setCellValue('A5', 'Total denda tercatat');
        $sheet->setCellValue('B5', $report['summary']['denda']);
        $sheet->getStyle('A1:H1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A3:A5')->getFont()->setBold(true);
        $sheet->getStyle('B5')->getNumberFormat()->setFormatCode('"Rp" #,##0');

        $headers = ['Nama Anggota', 'Email', 'Judul Buku', 'Tanggal Pinjam', 'Jatuh Tempo', 'Tanggal Kembali', 'Denda'];
        $sheet->fromArray($headers, null, 'A7');
        $sheet->getStyle('A7:G7')->getFont()->setBold(true);

        foreach ($report['loans'] as $index => $loan) {
            $row = $index + 8;
            $text = [
                $loan['nama_anggota'],
                $loan['email'],
                $loan['judul'],
                $loan['tgl_pinjam'],
                $loan['jatuh_tempo'],
                $loan['tgl_kembali'] ?? 'Belum kembali',
            ];

            foreach ($text as $column => $value) {
                $sheet->setCellValueExplicit(
                    chr(65 + $column) . $row,
                    $value,
                    DataType::TYPE_STRING,
                );
            }

            $sheet->setCellValue('G' . $row, (int) $loan['denda']);
        }

        $lastRow = max(7, count($report['loans']) + 7);
        $sheet->getStyle('G8:G' . $lastRow)->getNumberFormat()->setFormatCode('"Rp" #,##0');
        $sheet->setAutoFilter('A7:G' . $lastRow);

        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        ob_start();
        (new Xlsx($spreadsheet))->save('php://output');
        $content = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-perpustakaan-' . $month . '.xlsx"')
            ->setBody($content);
    }

    public function exportPdf()
    {
        $month = $this->requestedMonth();
        if ($month === null) {
            return $this->response->setStatusCode(400)->setBody('Bulan laporan tidak valid.');
        }

        $report = $this->monthlyReport($month);
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('admin/report-pdf', $report), 'UTF-8');
        $pdf->setPaper('A4', 'landscape');
        $pdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-perpustakaan-' . $report['month'] . '.pdf"')
            ->setBody($pdf->output());
    }

    private function bookRules(): array
    {
        return [
            'category_id' => 'required|is_not_unique[categories.id]',
            'judul' => 'required|max_length[200]',
            'penulis' => 'required|max_length[150]',
            'isbn' => 'permit_empty|max_length[20]',
            'tahun' => 'permit_empty|integer|greater_than_equal_to[0]|less_than_equal_to[2155]',
            'sinopsis' => 'permit_empty',
            'cover_file' => 'permit_empty|is_image[cover_file]|mime_in[cover_file,image/jpeg,image/png,image/webp]|max_size[cover_file,5120]',
            'stok_total' => 'required|integer|greater_than_equal_to[0]',
        ];
    }

    private function storeCoverUpload(?string $currentCover = null): ?string
    {
        $file = $this->request->getFile('cover_file');

        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $currentCover;
        }

        if (! $file->isValid()) {
            throw new CoverUploadException('Cover gagal diunggah: ' . $file->getErrorString());
        }

        if (! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw new CoverUploadException('Format cover harus JPG, PNG, atau WEBP.');
        }

        $directory = FCPATH . 'covers';
        if (! is_dir($directory) || ! is_writable($directory)) {
            throw new CoverUploadException('Folder public/covers tidak dapat ditulisi.');
        }

        $filename = $file->getRandomName();
        $file->move($directory, $filename);

        return $filename;
    }

    private function bookData(int $total, int $available, ?string $cover): array
    {
        $value = fn (string $field): string => trim((string) $this->request->getPost($field));

        return [
            'category_id' => (int) $this->request->getPost('category_id'),
            'judul' => $value('judul'),
            'penulis' => $value('penulis'),
            'isbn' => $value('isbn') === '' ? null : $value('isbn'),
            'tahun' => $value('tahun') === '' ? null : (int) $value('tahun'),
            'sinopsis' => $value('sinopsis') === '' ? null : $value('sinopsis'),
            'cover' => $cover,
            'stok_total' => $total,
            'stok_tersedia' => $available,
        ];
    }

    private function requestedMonth(): ?string
    {
        $month = $this->request->getGet('bulan');

        if (! is_string($month) || ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            return null;
        }

        return $month;
    }

    private function monthlyReport(string $month): array
    {
        $start = $month . '-01';
        $end = (new \DateTimeImmutable($start))->modify('+1 month')->format('Y-m-d');
        $builder = db_connect()->table('loans')
            ->select('loans.*, users.nama AS nama_anggota, users.email, books.judul')
            ->join('users', 'users.id = loans.user_id')
            ->join('books', 'books.id = loans.book_id')
            ->groupStart()
                ->groupStart()
                    ->where('loans.tgl_pinjam >=', $start)
                    ->where('loans.tgl_pinjam <', $end)
                ->groupEnd()
                ->orGroupStart()
                    ->where('loans.tgl_kembali >=', $start)
                    ->where('loans.tgl_kembali <', $end)
                ->groupEnd()
            ->groupEnd()
            ->orderBy('loans.tgl_pinjam', 'ASC');
        $loans = $builder->get()->getResultArray();

        $summary = [
            'pinjaman' => 0,
            'pengembalian' => 0,
            'denda' => 0,
        ];

        foreach ($loans as &$loan) {
            if ($loan['tgl_pinjam'] >= $start && $loan['tgl_pinjam'] < $end) {
                $summary['pinjaman']++;
            }

            if ($loan['tgl_kembali'] !== null && $loan['tgl_kembali'] >= $start && $loan['tgl_kembali'] < $end) {
                $summary['pengembalian']++;
                $summary['denda'] += (int) $loan['denda'];
            }
        }
        unset($loan);

        return [
            'month' => $month,
            'loans' => $loans,
            'summary' => $summary,
        ];
    }
}
