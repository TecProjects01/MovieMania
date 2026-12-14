<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', 'Home::index');
$routes->get('/filme/(:num)', 'Home::detalhes/$1');
$routes->post('/filme/alugar/(:num)', 'Home::alugar/$1');

$routes->match(['get', 'post'], '/login', 'Login::index');
$routes->match(['get', 'post'], '/cadastrar', 'Login::cadastrar');
$routes->get('/logout', 'Login::logout');

/* Agrupamento */
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Admin\Home::index');

    $routes->get('filmes', 'Admin\Filmes::index');
    $routes->match(['get', 'post'], 'filmes/criar', 'Admin\Filmes::criar');
    $routes->match(['get', 'post'], 'filmes/editar/(:num)', 'Admin\Filmes::editar/$1');
    $routes->get('filmes/excluir/(:num)', 'Admin\Filmes::excluir/$1');

    $routes->get('categorias', 'Admin\Categorias::index');
    $routes->match(['get', 'post'], 'categorias/criar', 'Admin\Categorias::criar');
    $routes->match(['get', 'post'], 'categorias/editar/(:num)', 'Admin\Categorias::editar/$1');
    $routes->get('categorias/excluir/(:num)', 'Admin\Categorias::excluir/$1');

    $routes->get('locacoes', 'Admin\Locacoes::index');
    $routes->get('locacoes/devolver/(:num)', 'Admin\Locacoes::devolver/$1');
});