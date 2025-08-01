<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->post('/home/save', 'Home::save');
$routes->get('/halodunia', 'halloworld::halodunia');
$routes->get('/form', 'form::formView');
$routes->post('/submit-form', 'form::submitForm');
$routes->get('/latihanview', 'halo::index');
$routes->get('profile', 'form::profile');
$routes->get('about', 'form::about');
$routes->get('silvi', 'form::silvi');
$routes->get('/CRUD', 'CRUD::index');
$routes->get('/CRUD/tambah', 'CRUD::tambah');      // menampilkan form
$routes->post('/CRUD/tambah', 'CRUD::simpan');     // menyimpan form (TAMBAHKAN INI)
$routes->get('/CRUD/hapus/(:num)', 'CRUD::hapus/$1');
$routes->get('/CRUD/edit/(:num)', 'CRUD::edit/$1');
$routes->post('/CRUD/editan', 'CRUD::editan');
$routes->get('/CRUD/hapus/(:segment)', 'CRUD::hapus$1');
$routes->get('/CRUD/edit/(:segment)', 'CRUD::edit/$1');
$routes->post('/CRUD/edit/(:segment)', 'CRUD::update/$1'); // untuk submit update
$routes->get('/CRUD/edit/(:segment)', 'CRUD::edit/$1');
