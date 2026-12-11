<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->match(['get', 'post'], '/cadastrar', 'Login::cadastrar');
$routes->match(['get', 'post'], '/login', 'Login::index');
$routes->get('/logout', 'Login::logout');
$routes->get('/admin', 'Admin\Home::index', ['filter' => 'auth']);