<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->match(['get', 'post'], '/cadastrar', 'Login::cadastrar');
$routes->match(['get', 'post'], '/login', 'Login::index');
$routes->get('/logout', 'Login::logout');
$routes->get('/admin', 'Admin\Home::index', ['filter' => 'auth']);
$routes->get('/admin/empresas', 'Admin\Empresas::index', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/empresas/inserir', 'Admin\Empresas::inserir', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/empresas/editar/(:num)', 'Admin\Empresas::editar/$1', ['filter' => 'auth']);
$routes->post('/admin/empresas/excluir/(:num)', 'Admin\Empresas::excluir/$1', ['filter' => 'auth']);
$routes->get('/admin/candidatos', 'Admin\Candidatos::index', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/candidatos/inserir', 'Admin\Candidatos::inserir', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/candidatos/editar/(:num)', 'Admin\Candidatos::editar/$1', ['filter' => 'auth']);
$routes->post('/admin/candidatos/excluir/(:num)', 'Admin\Candidatos::excluir/$1', ['filter' => 'auth']);
$routes->get('/admin/candidaturas', 'Admin\Candidaturas::index', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/candidaturas/inserir', 'Admin\Candidaturas::inserir', ['filter' => 'auth']);
$routes->match(['get', 'post'], '/admin/candidaturas/editar/(:num)', 'Admin\Candidaturas::editar/$1', ['filter' => 'auth']);
$routes->post('/admin/candidaturas/excluir/(:num)', 'Admin\Candidaturas::excluir/$1', ['filter' => 'auth']);