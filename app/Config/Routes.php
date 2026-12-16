<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public pages (no login needed)
$routes->get('/', 'Pages::index');
$routes->get('about', 'Pages::about');
$routes->get('directory', 'Pages::directory');
$routes->get('policy', 'Pages::policy');

// Register and log in (only for people who are not logged in yet)
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::saveRegister');
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::checkLogin');
});
$routes->get('logout', 'Auth::logout');

// Customer pages (must be logged in as a customer)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('profile', 'Profile::index');
    $routes->get('profile/edit', 'Profile::edit');
    $routes->post('profile/edit', 'Profile::update');

    $routes->get('booking', 'Booking::create');
    $routes->post('booking', 'Booking::store');
    $routes->get('payment/(:num)', 'Payment::show/$1');
    $routes->post('payment/(:num)', 'Payment::pay/$1');
});

// Admin pages (only the administrator)
$routes->group('admin', ['filter' => 'admin', 'namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $routes->get('bookings', 'Bookings::index');
    $routes->get('bookings/edit/(:num)', 'Bookings::edit/$1');
    $routes->post('bookings/edit/(:num)', 'Bookings::update/$1');
    $routes->post('bookings/delete/(:num)', 'Bookings::delete/$1');

    $routes->get('customers', 'Customers::index');
    $routes->get('customers/edit/(:num)', 'Customers::edit/$1');
    $routes->post('customers/edit/(:num)', 'Customers::update/$1');

    $routes->get('revenue', 'Revenue::index');
});

// Any other URL
$routes->set404Override('App\Controllers\Pages::notFound');
