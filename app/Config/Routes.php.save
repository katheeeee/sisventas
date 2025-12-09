<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/login', 'Auth::login');
$routes->post('/login/do', 'Auth::doLogin');
$routes->get('/logout', 'Auth::logout');

$routes->get('/productos', 'Productos::index');
$routes->get('/productos/crear', 'Productos::crear');
$routes->post('/productos/guardar', 'Productos::guardar');

$routes->get('/productos/editar/(:num)', 'Productos::editar/$1');
$routes->post('/productos/actualizar', 'Productos::actualizar');

$routes->get('/productos/eliminar/(:num)', 'Productos::eliminar/$1');
$routes->get('/clientes', 'Clientes::index');
$routes->get('/clientes/crear', 'Clientes::crear');
$routes->post('/clientes/guardar', 'Clientes::guardar');

$routes->get('/clientes/editar/(:num)', 'Clientes::editar/$1');
$routes->post('/clientes/actualizar', 'Clientes::actualizar');

$routes->get('/clientes/eliminar/(:num)', 'Clientes::eliminar/$1');

$routes->get('/ventas', 'Ventas::index');
$routes->get('/ventas/crear', 'Ventas::crear');
$routes->post('/ventas/guardar', 'Ventas::guardar');
