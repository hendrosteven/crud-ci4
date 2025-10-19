<?php

$routes->group('posts', ['namespace' => 'App\Modules\Post\Controllers'], static function ($routes) {
    $routes->get('/', 'Post::index');
    $routes->get('create', 'Post::create');
    $routes->post('store', 'Post::store');
    $routes->get('edit/(:num)', 'Post::edit/$1');
    $routes->post('update/(:num)', 'Post::update/$1');
    $routes->get('delete/(:num)', 'Post::delete/$1');
});
