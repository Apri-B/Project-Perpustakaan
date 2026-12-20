<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Halaman Publik
$routes->get('/', 'Publik::beranda');
$routes->get('katalog', 'Publik::katalog');
$routes->get('buku/(:num)', 'Publik::detail/$1');
$routes->get('403', 'Publik::ditolak');

// Autentikasi
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('daftar', 'Auth::daftar');
$routes->post('daftar', 'Auth::simpan');
$routes->post('logout', 'Auth::logout');

// Halaman Anggota
$routes->group('member', ['filter' => ['auth', 'member']], static function ($routes) {

    // Dashboard
    $routes->get('dashboard', 'Member::dashboard');

    // Peminjaman
    $routes->get('peminjaman/aktif', 'Member::activeLoans');
    $routes->get('peminjaman/riwayat', 'Member::historyLoans');
    $routes->post('peminjaman/pinjam/(:num)', 'Loans::store/$1');

    // Proses pengembalian buku
    $routes->post('peminjaman/kembalikan/(:num)', 'Member::returnBook/$1');

    // Profil
    $routes->get('profil', 'Member::profile');
});
// Halaman 404
$routes->set404Override(static fn () => view('errors/404'));
