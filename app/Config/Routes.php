<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->match(['get', 'post'], '/cadastrar', 'Login::cadastrar');
$routes->match(['get', 'post'],'/cadastrar/empresa','Login::cadastrarEmpresa',['filter' => 'csrf']);
$routes->match(['get', 'post'], '/login', 'Login::index');
$routes->get('/logout', 'Login::logout');
$routes->get('/admin', 'Admin\Home::index', ['filter' => 'auth:admin']);
$routes->get('/admin/usuarios', 'Admin\Usuarios::index', ['filter' => 'auth:admin']);
$routes->match(['get', 'post'],'/admin/usuarios/inserir','Admin\Usuarios::inserir',['filter' => ['auth:admin', 'csrf']]);
$routes->match(['get', 'post'],'/admin/usuarios/editar/(:num)','Admin\Usuarios::editar/$1',['filter' => ['auth:admin', 'csrf']]);
$routes->post('/admin/usuarios/excluir/(:num)','Admin\Usuarios::excluir/$1',['filter' => ['auth:admin', 'csrf']]);
$routes->get('/admin/empresas', 'Admin\Empresas::index', ['filter' => 'auth:admin']);
$routes->match(['get', 'post'], '/admin/empresas/inserir', 'Admin\Empresas::inserir', ['filter' => 'auth:admin']);
$routes->match(['get', 'post'], '/admin/empresas/editar/(:num)', 'Admin\Empresas::editar/$1', ['filter' => 'auth:admin']);
$routes->post('/admin/empresas/excluir/(:num)', 'Admin\Empresas::excluir/$1', ['filter' => 'auth:admin']);
$routes->get('/admin/candidatos', 'Admin\Candidatos::index', ['filter' => 'auth:admin']);
$routes->match(['get', 'post'], '/admin/candidatos/inserir', 'Admin\Candidatos::inserir', ['filter' => 'auth:admin']);
$routes->match(['get', 'post'], '/admin/candidatos/editar/(:num)', 'Admin\Candidatos::editar/$1', ['filter' => 'auth:admin']);
$routes->post('/admin/candidatos/excluir/(:num)', 'Admin\Candidatos::excluir/$1', ['filter' => ['auth:admin', 'csrf']]);
$routes->get('/admin/candidaturas', 'Admin\Candidaturas::index', ['filter' => 'auth:admin']);
$routes->match(['get', 'post'], '/admin/candidaturas/inserir', 'Admin\Candidaturas::inserir', ['filter' => 'auth:admin']);
$routes->match(['get', 'post'], '/admin/candidaturas/editar/(:num)', 'Admin\Candidaturas::editar/$1', ['filter' => 'auth:admin']);
$routes->post('/admin/candidaturas/excluir/(:num)', 'Admin\Candidaturas::excluir/$1', ['filter' => 'auth:admin']);
$routes->get('/empresa', 'Empresa\Home::index', ['filter' => 'auth:empresa']);
$routes->get('/candidato', 'Candidato\Home::index', ['filter' => 'auth:candidato']);
$routes->get('/candidato/candidaturas', 'Candidato\Candidaturas::index', ['filter' => 'auth:candidato']);
$routes->get('/empresa/candidaturas', 'Empresa\Candidaturas::index', ['filter' => 'auth:empresa']);
$routes->post('/candidato/candidaturas/solicitar/(:num)', 'Candidato\Candidaturas::solicitar/$1', ['filter' => ['auth:candidato', 'csrf']]);
$routes->get('/empresa/vagas','Empresa\Vagas::mostra_somente_vagas_da_empresa_cadastrada', ['filter' => 'auth:empresa']);
$routes->match(['get', 'post'],'/empresa/vagas/inserir','Empresa\Vagas::formDaVaga_e_publicacaoDaVaga',['filter' => ['auth:empresa', 'csrf']]);
$routes->match(['get', 'post'],'/empresa/vagas/editar/(:num)','Empresa\Vagas::editar_vaga_postada/$1',['filter' => ['auth:empresa', 'csrf']]);
$routes->post('/empresa/vagas/excluir/(:num)', 'Empresa\Vagas::excluir_vaga_preservando_candidaturas/$1', ['filter' => ['auth:empresa', 'csrf']]);
$routes->post('/empresa/candidaturas/status/(:num)','Empresa\Candidaturas::alterarStatus/$1',['filter' => ['auth:empresa', 'csrf']]);