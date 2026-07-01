<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Route Home (Publik)
$routes->get('/', 'Home::index');

// Route Auth Login (Publik)
$routes->get('Auth', 'Auth::index');
$routes->post('Auth/loginAdmin', 'Auth::loginAdmin');
$routes->get('Auth/logout', 'Auth::logout');

// Route Admin Dashboard (Protected dengan Filter Admin)
$routes->get('Admin/Dashboard', 'Admin\Dashboard::index', ['filter' => 'admin']);

// Route Admin InputData (Protected dengan Filter Admin)
$routes->get('Admin/InputData', 'Admin\InputData::index', ['filter' => 'admin']);
$routes->post('Admin/InputData/insertTilas', 'Admin\InputData::insertTilas', ['filter' => 'admin']);

