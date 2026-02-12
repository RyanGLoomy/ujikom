<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Admin::dashboard');
$routes->get('/produk', 'Admin::index');
$routes->get('/produk/tambah', 'Admin::create');
$routes->post('/produk/simpan', 'Admin::store');
$routes->get('/produk/edit/(:num)', 'Admin::edit/$1');
$routes->post('/produk/update/(:num)', 'Admin::update/$1');
$routes->get('/produk/hapus/(:num)', 'Admin::delete/$1');