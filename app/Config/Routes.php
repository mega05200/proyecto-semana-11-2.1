<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('unidades', 'UnidadesController::index');
$routes->get('unidades/registrar', 'UnidadesController::registrar');
$routes->post('unidades/guardar', 'UnidadesController::guardar');
$routes->get('unidades/editar/(:num)', 'UnidadesController::editar/$1');
$routes->post('unidades/modificar', 'UnidadesController::modificar');
$routes->get('unidades/eliminar/(:num)', 'UnidadesController::eliminar/$1');
    