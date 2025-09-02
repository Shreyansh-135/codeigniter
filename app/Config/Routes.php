<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'UserController::login'); // default page

// User routes
$routes->match(['GET','POST'], 'register', 'UserController::register');
$routes->match(['GET','POST'], 'login', 'UserController::login');
$routes->get('logout', 'UserController::logout');
$routes->get('users', 'UserController::index');
$routes->match(['GET','POST'], 'create', 'UserController::create');
$routes->match(['GET','POST'], 'edit/(:num)', 'UserController::edit/$1');
$routes->get('delete/(:num)', 'UserController::delete/$1');
