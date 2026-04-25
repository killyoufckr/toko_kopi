<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/login', 'AuthController::index');
$routes->post('/loginAction', 'AuthController::loginAction');
$routes->get('/register', 'AuthController::register');
$routes->post('/registerAction', 'AuthController::registerAction');

$routes->group('admin', ['filter' => 'auth'], function($routes){
$routes->get('dashboard', 'AdminController::dashboard');
$routes->post('update-status/(:num)', 'AdminController::updateStatus/$1');
$routes->get('/logout', 'AuthController::logout');
});

$routes->get('/', 'Home::index');
$routes->get('/produk', 'ProdukController::index');
$routes->get('/keranjang', 'KeranjangController::index');

$routes->post('produk', 'produk::feature');
$routes->put('produk/1', 'produk::feature');
$routes->delete('produk/1', 'produk::feature');

$routes->post('keranjang', 'keranjang::feature');
$routes->put('keranjang/1', 'keranjang::feature');
$routes->delete('keranjang/1', 'keranjang::feature');