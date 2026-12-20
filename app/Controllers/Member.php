<?php

namespace App\Controllers;

use App\Libraries\LoanFine;
use App\Libraries\LoanService;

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

        foreach ($loans as &$loan) {
            $loan['hari_terlambat'] = LoanFine::lateDays($loan['jatuh_tempo']);
            $loan['denda_sementara'] = LoanFine::amount($loan['jatuh_tempo']);
        }
        unset($loan);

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

        foreach ($loans as &$loan) {
            $loan['denda'] = LoanFine::recordedAmount($loan);
        }
        unset($loan);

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
        $fine = (new LoanService())->returnLoan((int) $id, (int) session()->get('user_id'));

        if ($fine === null) {
            return redirect()->to(site_url('member/peminjaman/aktif'))
                ->with('error', 'Peminjaman tidak ditemukan.');
        }

        return redirect()->to(site_url('member/peminjaman/aktif'))
            ->with('success', 'Buku berhasil dikembalikan. Denda: Rp' . number_format($fine, 0, ',', '.') . '.');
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
