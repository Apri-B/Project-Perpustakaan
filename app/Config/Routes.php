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

// Halaman Admin
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('buku', 'Admin::books');
    $routes->get('buku/tambah', 'Admin::newBook');
    $routes->post('buku', 'Admin::createBook');
    $routes->get('buku/(:num)/edit', 'Admin::editBook/$1');
    $routes->post('buku/(:num)/update', 'Admin::updateBook/$1');
    $routes->post('buku/(:num)/hapus', 'Admin::deleteBook/$1');
    $routes->get('kategori', 'Admin::categories');
    $routes->post('kategori', 'Admin::createCategory');
    $routes->post('kategori/(:num)/update', 'Admin::updateCategory/$1');
    $routes->post('kategori/(:num)/hapus', 'Admin::deleteCategory/$1');
    $routes->get('pengguna', 'Admin::users');
    $routes->get('pengguna/tambah', 'Admin::newUser');
    $routes->post('pengguna', 'Admin::createUser');
    $routes->post('pengguna/(:num)/role', 'Admin::updateUserRole/$1');
    $routes->post('pengguna/(:num)/hapus', 'Admin::deleteUser/$1');
    $routes->get('peminjaman', 'Admin::loans');
    $routes->post('peminjaman/(:num)/kembalikan', 'Admin::returnLoan/$1');
    $routes->get('laporan', 'Admin::reports');
    $routes->get('laporan/excel', 'Admin::exportExcel');
    $routes->get('laporan/pdf', 'Admin::exportPdf');
});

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
