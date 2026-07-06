<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

// Auth Routes
$routes->group('auth', function($routes) {
    $routes->get('/', 'AuthController::index');
    $routes->post('login', 'AuthController::login');
});

$routes->get('logout', 'AuthController::logout');

// Dashboard
$routes->get('dashboard', 'Home::dashboard', ['filter' => 'auth']);

// Laundry Services
$routes->group('services', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'LaundryServiceController::index');
    $routes->get('create', 'LaundryServiceController::create');
    $routes->post('store', 'LaundryServiceController::store');
    $routes->get('show/(:num)', 'LaundryServiceController::show/$1');
    $routes->get('edit/(:num)', 'LaundryServiceController::edit/$1');
    $routes->post('update/(:num)', 'LaundryServiceController::update/$1');
    $routes->get('delete/(:num)', 'LaundryServiceController::delete/$1');
    $routes->get('restore/(:num)', 'LaundryServiceController::restore/$1');
    $routes->get('pdf', 'LaundryServiceController::generatePDF');
});

// Customers
$routes->group('customers', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'CustomerController::index');
    $routes->get('create', 'CustomerController::create');
    $routes->post('store', 'CustomerController::store');
    $routes->get('edit/(:num)', 'CustomerController::edit/$1');
    $routes->post('update/(:num)', 'CustomerController::update/$1');
    $routes->get('delete/(:num)', 'CustomerController::delete/$1');
    $routes->get('restore/(:num)', 'CustomerController::restore/$1');
});

// Cart
$routes->group('cart', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'CartController::index');
    $routes->post('insert', 'CartController::insert');
    $routes->post('update/(:num)', 'CartController::update/$1');
    $routes->get('total', 'CartController::total');
    $routes->get('remove/(:num)', 'CartController::remove/$1');
    $routes->get('destroy', 'CartController::destroy');
});