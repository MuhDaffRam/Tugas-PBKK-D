<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'ShopController::index');
$routes->get('product/(:num)', 'ShopController::detail/$1');

$routes->get('cart', 'CartController::index');
$routes->post('cart/add', 'CartController::add');
$routes->post('cart/remove/(:segment)', 'CartController::remove/$1');

$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::login');
$routes->get('logout', 'AuthController::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('checkout', 'OrderController::checkout');
    $routes->post('checkout', 'OrderController::placeOrder');
    $routes->get('my-orders', 'OrderController::myOrders');
});

$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('products', 'Admin\ProductController::index');
    $routes->post('products/store', 'Admin\ProductController::store');
    $routes->post('products/delete/(:num)', 'Admin\ProductController::delete/$1');
    $routes->get('orders', 'Admin\OrderController::index');
    $routes->post('orders/status/(:num)', 'Admin\OrderController::updateStatus/$1');
});
