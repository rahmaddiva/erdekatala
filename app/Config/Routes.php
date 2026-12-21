<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Public Routes (tanpa perlu login)
$routes->get('/', 'PublicController::landingpage');
$routes->get('/public/landingpage', 'PublicController::landingpage');
$routes->get('/getDesaByKecamatan/(:num)', 'PublicController::getDesaByKecamatan/$1');
$routes->get('/getDesaByKecamatanSlug/(:segment)', 'PublicController::getDesaByKecamatanSlug/$1');
$routes->get('/getDallapDesa/(:segment)', 'PublicController::getDallapDesa/$1');
$routes->get('/public/krs-desa/(:num)', 'PublicController::getKrsDesa/$1');

// Auth Routes
$routes->get('/login', 'AuthController::index');
$routes->post('/proses_login', 'AuthController::proses_login');
$routes->post('/logout', 'AuthController::logout');

// Dashboard Routes (perlu login)
$routes->get('/dashboard', 'DashboardController::index');
$routes->get('/dashboard/chart', 'DashboardController::chart');
$routes->post('/dashboard/chart/generate', 'DashboardController::generateChart');
$routes->get('/profile', 'AuthController::profile');
$routes->post('/profile/update', 'AuthController::update_profile');
$routes->post('/profile/password', 'AuthController::change_password');
$routes->post('/profile/skip-default-password', 'AuthController::skipDefaultPassword');
$routes->post('/profile/kecamatan/update', 'AuthController::updateKecamatanProfile');

// routes kecamatan
$routes->get('/kecamatan', 'KecamatanController::index');
$routes->get('/kecamatan/create', 'KecamatanController::create');
$routes->post('/kecamatan/store', 'KecamatanController::store');
$routes->get('/kecamatan/edit/(:num)', 'KecamatanController::edit/$1');
$routes->post('/kecamatan/update/(:num)', 'KecamatanController::update/$1');
$routes->post('/kecamatan/delete/(:num)', 'KecamatanController::delete/$1');

// routes desa
$routes->get('/desa', 'DesaController::index');
$routes->post('/desa/store', 'DesaController::store');
$routes->post('/desa/update/(:num)', 'DesaController::update/$1');
$routes->post('/desa/delete/(:num)', 'DesaController::delete/$1');

// routes dusun
$routes->get('/dusun', 'DusunController::index');
$routes->post('/dusun/store', 'DusunController::store');
$routes->post('/dusun/update/(:num)', 'DusunController::update/$1');
$routes->post('/dusun/delete/(:num)', 'DusunController::delete/$1');

// routes rt
$routes->get('/rt', 'RtController::index');
$routes->post('/rt/store', 'RtController::store');
$routes->post('/rt/update/(:num)', 'RtController::update/$1');
$routes->post('/rt/delete/(:num)', 'RtController::delete/$1');

// routes laporan agregat
$routes->get('/laporan', 'LaporanAgregatController::index');
$routes->post('/laporan', 'LaporanAgregatController::index');
$routes->get('/laporan/input', 'LaporanAgregatController::create');
$routes->post('/laporan/store', 'LaporanAgregatController::store');
$routes->get('/laporan/edit/(:num)', 'LaporanAgregatController::edit/$1');
$routes->post('/laporan/update/(:num)', 'LaporanAgregatController::update/$1');
$routes->post('/laporan/delete/(:num)', 'LaporanAgregatController::delete/$1');
$routes->get('laporan/export-options', 'LaporanAgregatController::exportOptions');
$routes->post('laporan/export-options', 'LaporanAgregatController::exportOptions');
$routes->get('laporan/export/(:any)', 'LaporanAgregatController::export/$1');
$routes->get('laporan/getPreviousData', 'LaporanAgregatController::getPreviousData');
$routes->get('/laporan/riwayat/(:num)', 'LaporanAgregatController::getRiwayat/$1');
$routes->get('/laporan/aktivitas', 'LaporanAgregatController::aktivitas');
$routes->get('laporan/detailDesa/(:num)', 'LaporanAgregatController::detailDesa/$1');

// Pembaruan aplikasi (riwayat rilis dari kode, tanpa database)
$routes->get('/pembaruan', 'PembaruanController::index');

// AJAX Routes untuk Chained Dropdown
$routes->get('dashboard/getDesaByKecamatan/(:num)', 'DashboardController::getDesaByKecamatan/$1');
$routes->get('dashboard/getDusunByDesa/(:num)', 'DashboardController::getDusunByDesa/$1');
$routes->get('dashboard/getRtByDusun/(:num)', 'DashboardController::getRtByDusun/$1');

// Data Tabel
$routes->get('/data-tabel', 'DataTabelController::index');

// User CRUD
$routes->get('/users', 'UserController::index');
$routes->get('/users/create', 'UserController::create');
$routes->post('/users/store', 'UserController::store');
$routes->get('/users/edit/(:num)', 'UserController::edit/$1');
$routes->post('/users/update/(:num)', 'UserController::update/$1');
$routes->post('/users/delete/(:num)', 'UserController::delete/$1');
$routes->post('/users/reset-passwords', 'UserController::resetPasswords');
$routes->post('/users/reset-password/(:num)', 'UserController::resetOnePassword/$1');
$routes->post('/users/password-policy', 'UserController::passwordPolicy');

// Manajemen Role & Permission (admin_dinas)
$routes->get('/roles', 'RoleController::index');
$routes->get('/roles/create', 'RoleController::create');
$routes->post('/roles/store', 'RoleController::store');
$routes->get('/roles/edit/(:segment)', 'RoleController::edit/$1');
$routes->post('/roles/update/(:segment)', 'RoleController::update/$1');
$routes->post('/roles/delete/(:segment)', 'RoleController::delete/$1');

// -------------------------------------------------------
// API Public Routes (filter: apikeyauth)
// -------------------------------------------------------
$routes->group('api', function ($routes) {
    // Docs & registrasi key (tanpa auth)
    $routes->get('docs', 'ApiDocsController::index');
    $routes->get('guide', 'ApiDocsController::guide');
    $routes->get('register', 'ApiDocsController::register');
    $routes->post('register', 'ApiDocsController::store');

    // Endpoint data (wajib API key)
    $routes->group('v1', ['filter' => 'apikeyauth'], function ($routes) {
        $routes->get('info', 'ApiController::info');
        $routes->get('kecamatan', 'ApiController::kecamatan');
        $routes->get('desa', 'ApiController::desa');
        $routes->get('laporan', 'ApiController::laporan');
        $routes->get('laporan/rekap/kecamatan', 'ApiController::rekapKecamatan');
        $routes->get('laporan/rekap/desa', 'ApiController::rekapDesa');
        $routes->get('bkkbn/krs', 'ApiController::bkkbnKrs');
        $routes->get('bkkbn/dallap', 'ApiController::bkkbnDallap');
        $routes->get('bkkbn/yankb', 'ApiController::bkkbnYankb');
    });

    // Endpoint peta (publik tanpa key) — sengaja DI LUAR grup apikeyauth
    $routes->group('v1/map', function ($routes) {
        $routes->get('kecamatan', 'ApiController::mapKecamatan');
        $routes->get('desa', 'ApiController::mapDesa');
    });
});

// Manajemen API key oleh admin_dinas (perlu login)
$routes->get('/apikeys', 'ApiKeyAdminController::index');
$routes->get('/apikeys/create', 'ApiKeyAdminController::create');
$routes->post('/apikeys/store', 'ApiKeyAdminController::store');
$routes->post('/apikeys/revoke/(:num)', 'ApiKeyAdminController::revoke/$1');
$routes->post('/apikeys/activate/(:num)', 'ApiKeyAdminController::activate/$1');
$routes->post('/apikeys/delete/(:num)', 'ApiKeyAdminController::delete/$1');

// Notifikasi Bell
$routes->get('/notifikasi/list', 'NotifikasiController::list');
$routes->post('/notifikasi/read/(:num)', 'NotifikasiController::read/$1');
$routes->post('/notifikasi/read_all', 'NotifikasiController::read_all');
$routes->post('/notifikasi/delete/(:num)', 'NotifikasiController::delete/$1');

// -------------------------------------------------------
// Dynamic Kecamatan Pages (harus di AKHIR agar tidak bentrok)
// URL: /kurau, /pelaihari, /tambang-ulang, dll
// -------------------------------------------------------
$routes->get('/(:segment)', 'PublicController::kecamatan/$1');
