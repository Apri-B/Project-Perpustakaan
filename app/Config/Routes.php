<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Publik::beranda');
$routes->get('katalog', 'Publik::katalog');
$routes->get('buku/(:num)', 'Publik::detail/$1');
$routes->get('403', 'Publik::ditolak');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('daftar', 'Auth::daftar');
$routes->post('daftar', 'Auth::simpan');
$routes->post('logout', 'Auth::logout');
$routes->set404Override(static fn () => view('errors/404'));
