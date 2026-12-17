<?php

namespace App\Controllers;

use App\Libraries\DataBuku;
use CodeIgniter\Exceptions\PageNotFoundException;

class Publik extends BaseController
{
    public function beranda()
    {
        $buku = DataBuku::semua();

        return view('home', [
            'terbaru' => array_slice($buku, 0, 4),
            'populer' => array_slice($buku, 4, 4),
        ]);
    }

    public function katalog()
    {
        $semua = DataBuku::semua();
        $q = trim((string) $this->request->getGet('q'));
        $kategori = (string) $this->request->getGet('kategori');
        $status = (string) $this->request->getGet('status');
        $urut = (string) $this->request->getGet('urut');

        $hasil = array_values(array_filter($semua, static function ($b) use ($q, $kategori, $status) {
            if ($q !== '' && stripos($b['judul'] . ' ' . $b['penulis'] . ' ' . $b['isbn'], $q) === false) {
                return false;
            }
            if ($kategori !== '' && $b['kategori'] !== $kategori) {
                return false;
            }
            if ($status === 'tersedia') {
                return $b['stok'] > 0;
            }

            return $status !== 'habis' || $b['stok'] === 0;
        }));

        if ($urut === 'judul') {
            usort($hasil, static fn ($a, $b) => strcmp($a['judul'], $b['judul']));
        }

        $jumlahHalaman = max(1, (int) ceil(count($hasil) / 8));
        $halaman = min($jumlahHalaman, max(1, (int) $this->request->getGet('page')));

        return view('books/index', [
            'buku' => array_slice($hasil, ($halaman - 1) * 8, 8),
            'total' => count($semua),
            'daftarKategori' => array_unique(array_column($semua, 'kategori')),
            'q' => $q,
            'kategori' => $kategori,
            'status' => $status,
            'urut' => $urut,
            'halaman' => $halaman,
            'jumlahHalaman' => $jumlahHalaman,
        ]);
    }

    public function detail($id)
    {
        $semua = DataBuku::semua();
        foreach ($semua as $b) {
            if ($b['id'] === (int) $id) {
                $lain = array_filter($semua, static fn ($x) => $x['id'] !== $b['id']);

                return view('books/show', [
                    'b' => $b,
                    'terkait' => array_slice($lain, 0, 4),
                ]);
            }
        }

        throw PageNotFoundException::forPageNotFound();
    }

    public function ditolak()
    {
        return $this->response->setStatusCode(403)->setBody(view('errors/403'));
    }
}
