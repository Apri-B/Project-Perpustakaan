<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\BookModel;
use App\Models\CategoryModel;

class Publik extends BaseController
{
    public function beranda()
    {
        $db = db_connect();
        $stat = [
            'Total buku'      => $db->table('books')->countAllResults(),
            'Anggota'         => $db->table('users')->where('role', 'anggota')->countAllResults(),
            'Sedang dipinjam' => $db->table('loans')->where('tgl_kembali', null)->countAllResults(),
        ];

        $kolomBuku = 'books.*, categories.nama AS kategori, books.stok_tersedia AS stok, books.stok_total AS total';
        $terbaru = (new BookModel())
            ->select($kolomBuku)
            ->join('categories', 'categories.id = books.category_id')
            ->orderBy('books.id', 'DESC')
            ->findAll(4);
        $populer = (new BookModel())
            ->select($kolomBuku)
            ->select('COUNT(loans.id) AS jumlah_pinjam')
            ->join('categories', 'categories.id = books.category_id')
            ->join('loans', 'loans.book_id = books.id', 'left')
            ->groupBy('books.id')
            ->orderBy('jumlah_pinjam', 'DESC')
            ->orderBy('books.id', 'DESC')
            ->findAll(4);

        return view('home', [
            'stat'    => $stat,
            'terbaru' => $terbaru,
            'populer' => $populer,
        ]);
    }

    public function katalog()
{
    $model = new BookModel();

    $q        = trim((string) $this->request->getGet('q'));
    $kategori = (string) $this->request->getGet('kategori');
    $status   = (string) $this->request->getGet('status');
    $urut     = (string) $this->request->getGet('urut');

    // alias supaya cocok dengan book_card: kategori, stok, total
    $model->select('books.*, categories.nama AS kategori, books.stok_tersedia AS stok, books.stok_total AS total')
          ->join('categories', 'categories.id = books.category_id');

    if ($q !== '') {
        $model->groupStart()
                ->like('books.judul', $q)
                ->orLike('books.penulis', $q)
                ->orLike('books.isbn', $q)
              ->groupEnd();
    }
    if ($kategori !== '') {
        $model->where('books.category_id', $kategori);
    }
    if ($status === 'tersedia') {
        $model->where('books.stok_tersedia >', 0);
    } elseif ($status === 'habis') {
        $model->where('books.stok_tersedia', 0);
    }

    match ($urut) {
        'judul'  => $model->orderBy('books.judul', 'ASC'),
        'terlama' => $model->orderBy('books.id', 'ASC'),
        default  => $model->orderBy('books.id', 'DESC'),
    };

    $buku = $model->paginate(8);

    return view('books/index', [
        'buku'           => $buku,
        'total'          => $model->pager->getTotal(),
        'daftarKategori' => (new CategoryModel())->findAll(),
        'q' => $q, 'kategori' => $kategori, 'status' => $status, 'urut' => $urut,
        'halaman'        => $model->pager->getCurrentPage(),
        'jumlahHalaman'  => max(1, $model->pager->getPageCount()),
    ]);
}

    public function detail(int $id)
    {
        $model = new BookModel();
        $b = $model
            ->select('books.*, categories.nama AS kategori, books.stok_tersedia AS stok, books.stok_total AS total')
            ->join('categories', 'categories.id = books.category_id')
            ->find($id);

        if ($b === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $terkait = $model
            ->select('books.*, categories.nama AS kategori, books.stok_tersedia AS stok, books.stok_total AS total')
            ->join('categories', 'categories.id = books.category_id')
            ->where('books.id !=', $id)
            ->orderBy('books.id', 'DESC')
            ->findAll(4);

        return view('books/show', [
            'b'       => $b,
            'terkait' => $terkait,
        ]);
    }
}
