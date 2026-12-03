<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/login', 'AuthPages::login');
$routes->get('register', 'Home::register');
$routes->get('/dashboard/mahasiswa', 'Dashboard::mahasiswa');
$routes->get('/buat-laporan', 'Dashboard::buatLaporan');
$routes->get('/laporan-saya', 'Dashboard::laporanSaya');
$routes->get('/klaim-saya', 'Dashboard::klaimSaya');
$routes->get('/dashboard/admin', 'Dashboard::admin');
$routes->get('/admin/laporan', 'Dashboard::adminLaporan');
$routes->get('/admin/klaim', 'Dashboard::adminKlaim');


$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    $routes->get('health', 'Health::index');

    $routes->get('categories', 'Categories::index');
    $routes->post('categories', 'Categories::create');
    $routes->put('categories/(:num)', 'Categories::update/$1');
    $routes->delete('categories/(:num)', 'Categories::delete/$1');

    $routes->post('register', 'Auth::register');
    $routes->post('login', 'Auth::login');
    $routes->get('me', 'Auth::me', ['filter' => 'auth']);
    $routes->post('logout', 'Auth::logout', ['filter' => 'auth']);
    $routes->get('admin/test', 'Admin::test', [
    'filter' => 'admin-auth' 
]);
$routes->get('reports', 'Reports::index');
$routes->get('admin/reports', 'Reports::adminIndex', ['filter' => 'admin-auth']);
$routes->get('my-reports', 'Reports::myReports', ['filter' => 'auth']);
$routes->post('reports', 'Reports::create', [
    'filter' => 'auth'
]);
$routes->get('reports/(:num)', 'Reports::show/$1');
$routes->put('reports/(:num)', 'Reports::update/$1', [
    'filter' => 'auth'
]);
$routes->delete('reports/(:num)', 'Reports::delete/$1', [
    'filter' => 'auth'
]);
$routes->put('reports/(:num)/verify', 'Reports::verify/$1', [
    'filter' => 'admin-auth'
]);

$routes->post('claims', 'Claims::create', ['filter' => 'auth']);
$routes->get('claims', 'Claims::index', ['filter' => 'auth']);

$routes->get('admin/claims', 'Claims::adminIndex', ['filter' => 'admin-auth']);
$routes->put('admin/claims/(:num)/review', 'Claims::review/$1', ['filter' => 'admin-auth']);

});
