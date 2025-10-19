<?php
namespace Config;

use CodeIgniter\Routing\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */
$routes = Services::routes();

// Load the system's routing file first
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

/*
 * --------------------------------------------------------------------
 * Application Routes
 * --------------------------------------------------------------------
 */
$routes->get('/', 'Modules\Post\Controllers\Post::index');

// --------------------------------------------------------------------
// AUTO-LOAD MODULE ROUTES
// --------------------------------------------------------------------
$modulesPath = APPPATH . 'Modules/';
$modules     = scandir($modulesPath);

foreach ($modules as $module) {
    if ($module === '.' || $module === '..') {
        continue;
    }

    $routePath = $modulesPath . $module . '/Config/Routes.php';
    if (file_exists($routePath)) {
        require $routePath;
    }
}
