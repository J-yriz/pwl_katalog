<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('api', function ($routes) {
    $routes->get('services', 'ServiceController::index');
    $routes->post('services', 'ServiceController::create');
    $routes->put('services/(:num)', 'ServiceController::update/$1');
    $routes->delete('services/(:num)', 'ServiceController::delete/$1');
    $routes->patch('services/(:num)/toggle', 'ServiceController::toggleStatus/$1');
});
