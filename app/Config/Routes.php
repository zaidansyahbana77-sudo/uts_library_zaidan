<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'BookController::index');

// Group Routes untuk Books
$routes->get('books', 'BookController::index');
$routes->get('books/create', 'BookController::create');
$routes->post('books/save', 'BookController::save');
$routes->get('books/edit/(:num)', 'BookController::edit/$1');
$routes->post('books/update/(:num)', 'BookController::update/$1');
$routes->get('books/delete/(:num)', 'BookController::delete/$1');