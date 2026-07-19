<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Dashboard::index');
$routes->get('/artikel', 'Artikel::index');
$routes->get('/artikel/create', 'Artikel::create');

$routes->post('/artikel/save', 'Artikel::save');
$routes->get('/artikel/edit/(:num)', 'Artikel::edit/$1');
$routes->post('/artikel/update/(:num)', 'Artikel::update/$1');
$routes->get('/artikel/delete/(:num)', 'Artikel::delete/$1');
$routes->get('/feedback', 'Feedback::index');
$routes->get('/feedback/create', 'Feedback::create');
$routes->post('/feedback/save', 'Feedback::save');