<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::register');
$routes->get('logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('booking/(:num)', 'BookingController::create/$1');
    $routes->post('booking/store', 'BookingController::store');
    $routes->get('my-bookings', 'BookingController::myBookings');
    $routes->post('my-bookings/upload/(:num)', 'BookingController::uploadPayment/$1');
    $routes->post('my-bookings/cancel/(:num)', 'BookingController::cancel/$1');
});

$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('courts', 'Admin\CourtController::index');
    $routes->post('courts/store', 'Admin\CourtController::store');
    $routes->post('courts/update/(:num)', 'Admin\CourtController::update/$1');
    $routes->post('courts/delete/(:num)', 'Admin\CourtController::delete/$1');
    $routes->get('bookings', 'Admin\BookingController::index');
    $routes->post('bookings/status/(:num)', 'Admin\BookingController::updateStatus/$1');
});
