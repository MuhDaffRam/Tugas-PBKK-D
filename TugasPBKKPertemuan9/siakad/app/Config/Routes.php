<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AuthController::loginForm');
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('master', 'Admin\MasterController::index');
    $routes->post('prodi/store', 'Admin\MasterController::storeProdi');
    $routes->post('matkul/store', 'Admin\MasterController::storeMatkul');
    $routes->post('kelas/store', 'Admin\MasterController::storeKelas');
    $routes->post('mahasiswa/store', 'Admin\MasterController::storeMahasiswa');
});

$routes->group('dosen', ['filter' => 'role:dosen'], static function ($routes) {
    $routes->get('dashboard', 'Dosen\DashboardController::index');
    $routes->get('nilai/(:num)', 'Dosen\NilaiController::kelas/$1');
    $routes->post('nilai/update/(:num)', 'Dosen\NilaiController::update/$1');
});

$routes->group('mahasiswa', ['filter' => 'role:mahasiswa'], static function ($routes) {
    $routes->get('dashboard', 'Mahasiswa\DashboardController::index');
    $routes->get('frs', 'Mahasiswa\FrsController::index');
    $routes->post('frs/ambil/(:num)', 'Mahasiswa\FrsController::ambil/$1');
    $routes->post('frs/drop/(:num)', 'Mahasiswa\FrsController::drop/$1');
    $routes->get('nilai', 'Mahasiswa\FrsController::nilai');
    $routes->get('cetak-frs', 'Mahasiswa\FrsController::cetakFrs');
    $routes->get('cetak-transkrip', 'Mahasiswa\FrsController::cetakTranskrip');
});
