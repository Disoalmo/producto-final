<?php

use CodeIgniter\Router\RouteCollection;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Register::index');
$routes->post('newUser', 'Register::store');
$routes->get('login', 'Register::login');
$routes->post('loginVerification', 'Dashboard::verify');
$routes->post('addImage', 'Dashboard::add');
$routes->post('logout', 'Register::logout');
$routes->get('show', 'Dashboard::show');
$routes->get('destroy', 'Dashboard::destroy');
$routes->get('eliminate/(:num)', 'Dashboard::eliminate/$1');