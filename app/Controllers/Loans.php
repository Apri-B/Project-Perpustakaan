<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Loans extends BaseController
{
    public function store(int $id): RedirectResponse
    {
        $db = db_connect();
        $aktif = $db->table('loans')
            ->where('user_id', session('user_id'))
            ->where('tgl_kembali', null)
            ->countAllResults();

        if ($aktif >= 3) {
            return redirect()->back()
                ->with('error', 'Maksimal 3 pinjaman aktif.');
        }

        $db->transStart();
        $db->table('books')
            ->set('stok_tersedia', 'stok_tersedia - 1', false)
            ->where('id', $id)
            ->where('stok_tersedia >', 0)
            ->update();

        $stokBerhasil = $db->affectedRows() === 1;

        if ($stokBerhasil) {
            $db->table('loans')->insert([
                'user_id'     => session('user_id'),
                'book_id'     => $id,
                'tgl_pinjam'  => date('Y-m-d'),
                'jatuh_tempo' => date('Y-m-d', strtotime('+7 days')),
            ]);
        }

        $db->transComplete();

        if (! $stokBerhasil) {
            return redirect()->back()
                ->with('error', 'Stok buku habis.');
        }

        if (! $db->transStatus()) {
            throw new \RuntimeException('Gagal menyimpan peminjaman.');
        }

        return redirect()->back()
            ->with('success', 'Peminjaman berhasil.');
    }
}
