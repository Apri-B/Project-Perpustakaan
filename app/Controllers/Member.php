<?php

namespace App\Controllers;

class Member extends BaseController
{
    // DASHBOARD
    public function dashboard()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('user_id');

        $aktif = $db->table('loans')
            ->where('user_id', $userId)
            ->where('tgl_kembali', null)
            ->countAllResults();

        $riwayat = $db->table('loans')
            ->where('user_id', $userId)
            ->where('tgl_kembali IS NOT NULL', null, false)
            ->countAllResults();

        $terlambat = $db->table('loans')
            ->where('user_id', $userId)
            ->where('tgl_kembali', null)
            ->where('jatuh_tempo <', date('Y-m-d'))
            ->countAllResults();

        return view('member/dashboard', [
            'title' => 'Dashboard',
            'active' => 'dashboard',
            'nama' => session()->get('nama'),
            'pinjamanAktif' => $aktif,
            'totalDipinjam' => $aktif + $riwayat,
            'terlambat' => $terlambat,
        ]);
    }

    // PEMINJAMAN SAYA
    public function activeLoans()
    {
        $db = \Config\Database::connect();

        $loans = $db->table('loans')
            ->select('loans.*, books.judul, books.penulis')
            ->join('books', 'books.id = loans.book_id')
            ->where('loans.user_id', session()->get('user_id'))
            ->where('loans.tgl_kembali', null)
            ->orderBy('loans.jatuh_tempo', 'ASC')
            ->get()
            ->getResultArray();

        return view('member/loans-active', [
            'title' => 'Peminjaman Saya',
            'active' => 'peminjaman',
            'nama' => session()->get('nama'),
            'loans' => $loans,
        ]);
    }

    // RIWAYAT PEMINJAMAN
    public function historyLoans()
    {
        $db = \Config\Database::connect();

        $loans = $db->table('loans')
            ->select('loans.*, books.judul, books.penulis')
            ->join('books', 'books.id = loans.book_id')
            ->where('loans.user_id', session()->get('user_id'))
            ->where('loans.tgl_kembali IS NOT NULL', null, false)
            ->orderBy('loans.tgl_kembali', 'DESC')
            ->get()
            ->getResultArray();

        return view('member/loans-history', [
            'title' => 'Riwayat Peminjaman',
            'active' => 'riwayat',
            'nama' => session()->get('nama'),
            'loans' => $loans,
        ]);
    }

    // MENGEMBALIKAN BUKU
    public function returnBook($id)
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        $loan = $db->table('loans')
            ->where('id', $id)
            ->where('user_id', session()->get('user_id'))
            ->where('tgl_kembali', null)
            ->get()
            ->getRowArray();

        if (!$loan) {
            $db->transRollback();

            return redirect()->to(site_url('member/peminjaman/aktif'))
                ->with('error', 'Peminjaman tidak ditemukan.');
        }

        $db->table('loans')
            ->where('id', $id)
            ->update([
                'tgl_kembali' => date('Y-m-d')
            ]);

        $db->table('books')
            ->where('id', $loan['book_id'])
            ->set('stok_tersedia', 'stok_tersedia + 1', false)
            ->update();

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->to(site_url('member/peminjaman/aktif'))
                ->with('error', 'Pengembalian gagal.');
        }

        $db->transCommit();

        return redirect()->to(site_url('member/peminjaman/aktif'))
            ->with('success', 'Buku berhasil dikembalikan.');
    }

    // PROFIL
    public function profile()
    {
        return view('member/profile', [
            'title' => 'Profil',
            'active' => 'profil',
            'nama' => session()->get('nama'),
        ]);
    }
}
