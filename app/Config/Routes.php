<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('katalog', 'Home::katalog');
$routes->get('katalog/(:num)', 'Home::detail/$1');
$routes->get('ketentuan', 'Home::ketentuan');

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('books', 'BookController::index');
    $routes->get('borrowings', 'BorrowingController::index');
    $routes->post('books/(:num)/borrow', 'BorrowingController::borrow/$1');
    $routes->post('logout', 'AuthController::logout');
});

$routes->get(
    'books/lookup-isbn/(:segment)',
    'BookController::lookupIsbn/$1',
    ['filter' => 'role:admin']
);

$routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes): void {
    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/new', 'CategoryController::new');
    $routes->post('categories', 'CategoryController::create');
    $routes->get('categories/(:num)/edit', 'CategoryController::edit/$1');
    $routes->put('categories/(:num)', 'CategoryController::update/$1');
    $routes->delete('categories/(:num)', 'CategoryController::delete/$1');

    $routes->get('books', 'BookController::index');
    $routes->get('books/new', 'BookController::create');
    $routes->post('books', 'BookController::store');
    $routes->get('books/(:num)/edit', 'BookController::edit/$1');
    $routes->put('books/(:num)', 'BookController::update/$1');
    $routes->delete('books/(:num)', 'BookController::delete/$1');

    $routes->post('borrowings/(:num)/return', 'BorrowingController::returnBook/$1');
});
