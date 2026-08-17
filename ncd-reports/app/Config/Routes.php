<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

//$routes->get('/report', 'Report::index');
$routes->get('api/get-hospitals', 'HealthOffice::readCsv');

$routes->post('api/call_report', 'Report::call_database');