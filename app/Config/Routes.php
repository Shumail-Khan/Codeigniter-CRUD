<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/employees', 'Employees::index');
$routes->get('/employees/create', 'Employees::create');
$routes->post('/employees/store', 'Employees::store');
$routes->get('/employees/show/(:num)', 'Employees::show/$1');
$routes->get('/employees/edit/(:num)', 'Employees::edit/$1');
$routes->post('/employees/update/(:num)', 'Employees::update/$1');
$routes->get('/employees/delete/(:num)', 'Employees::delete/$1');

$routes->group('api', function($routes) {
    $routes->get('employees', 'Api\EmployeesApi::index');
    $routes->get('employees/(:num)', 'Api\EmployeesApi::show/$1');
    $routes->post('employees', 'Api\EmployeesApi::create');
    $routes->put('employees/(:num)', 'Api\EmployeesApi::update/$1');
    $routes->delete('employees/(:num)', 'Api\EmployeesApi::delete/$1');
});
