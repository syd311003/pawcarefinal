<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::index');
$routes->get('auth', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->get('auth/logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    // Master Kategori
    $routes->get('category/delete/(:num)', 'CategoryController::delete/$1');
    $routes->resource('category', [
        'controller' => 'CategoryController',
        'except' => 'show'
    ]);

    // Master Barang
    // Master Barang
    $routes->get('item/delete/(:num)', 'ItemController::delete/$1');

    $routes->resource('item', [
        'controller' => 'ItemController',
        'except'     => 'show',
    ]);

    // Inventory
    $routes->get('inventory', 'InventoryController::index');
    $routes->get('inventory/in', 'InventoryController::in');
    $routes->post('inventory/storeIn', 'InventoryController::storeIn');
    $routes->get('inventory/out', 'InventoryController::out');
    $routes->post('inventory/storeOut', 'InventoryController::storeOut');

    // Profil Admin
    $routes->get('user/delete/(:num)', 'UserController::delete/$1');
    $routes->resource('user', ['controller' => 'UserController', 'except' => 'show']);

    // Laporan
    $routes->get('report', 'ReportController::index');
});
