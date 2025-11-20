<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


$routes->group('register', function($routes){
    $routes->get('/', 'RegisterController::index');
    $routes->post('/', 'RegisterController::store');
});


$routes->get('/about', 'About::index');
$routes->get('/news', 'News::index');

$routes->get('/news', 'News::index');
$routes->get('/news/(:any)', 'News::viewNews/$1');

$routes->group('admin', function($routes){
    $routes->get('news', 'NewsAdmin::index');
    $routes->get('news/(:segment)/preview', 'NewsAdmin::preview/$1');
    $routes->add('news/new', 'NewsAdmin::create');
    $routes->add('news/(:segment)/edit', 'NewsAdmin::edit/$1');
    $routes->get('news/(:segment)/delete', 'NewsAdmin::delete/$1');
    
});


$routes->group('login', function ($routes) {
    $routes->get('/', 'LoginController::index');
    $routes->post('/', 'LoginController::login');
});

$routes->get('/dashboard', 'Dashboard::index');


$routes->group('logout', function ($routes) {
    $routes->get('/', 'LogoutController::index');
});

$routes->get('/', 'DocumentController::index');

// Document routes
$routes->group('documents', function($routes) {
    $routes->get('/', 'DocumentController::index');
    $routes->get('upload', 'DocumentController::upload');
    $routes->post('store', 'DocumentController::store');
    $routes->get('view/(:num)', 'DocumentController::view/$1');
    $routes->get('download/(:num)', 'DocumentController::download/$1');
    $routes->get('delete/(:num)', 'DocumentController::delete/$1');
});