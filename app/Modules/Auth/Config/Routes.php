<?php

$routes->group('', ['namespace' => 'App\Modules\Auth\Controllers'], static function ($routes) {
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::storeRegister');
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::storeLogin');
    $routes->get('logout', 'Auth::logout');
});
