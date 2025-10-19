<?php

$routes->get('/', 'Post::index');
$routes->get('/posts', 'Post::index');
$routes->get('/posts/create', 'Post::create');
$routes->post('/posts/store', 'Post::store');
$routes->get('/posts/edit/(:num)', 'Post::edit/$1');
$routes->post('/posts/update/(:num)', 'Post::update/$1');
$routes->get('/posts/delete/(:num)', 'Post::delete/$1');

$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::storeRegister');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::storeLogin');
$routes->get('/logout', 'Auth::logout');
