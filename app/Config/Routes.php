<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// 1. Ruta Principal
$routes->get('/', 'Home::index');

// 2. Grupo de Autenticación (Login, Registro, Logout)
$routes->group('auth', function($routes) {
    // Vistas
    $routes->get('login',    'AuthController::Login',    ['as' => 'loginForm']);
    $routes->get('register', 'AuthController::Register', ['as' => 'registerForm']);
    $routes->get('forget',   'AuthController::Forget',   ['as' => 'forgetForm']);
    
    // Procesos
    $routes->post('login',    'AuthController::loginProcess',    ['as' => 'loginProcess']);
    $routes->post('register', 'AuthController::registerProcess', ['as' => 'registerProcess']);
    
    // Logout (Ahora dentro de /auth/logout)
    $routes->get('logout',    'AuthController::logout',          ['as' => 'logout']);
});

// 3. Dashboards
$routes->get('/dashboard', 'Dashboard::index', ['as' => 'userDashboard']);

// 4. Grupo Admin (Gestión de Niveles y Roles)
// He combinado tus dos grupos 'admin' en uno solo para que sea más limpio
$routes->group('admin', ['filter' => 'role'], function($routes) {
    $routes->get('dashboard', 'Admin::index', ['as' => 'adminDashboard']); 
    
    // CRUD de Niveles (Levels)
    $routes->get('create',         'Levels::create',    ['as' => 'createLevel']);
    $routes->get('read',           'Levels::read',      ['as' => 'readLevel']);
    $routes->get('delete/(:num)',  'Levels::delete/$1', ['as' => 'deleteLevel']);
    $routes->get('update/(:num)',  'Levels::update/$1', ['as' => 'updateLevel']);

    // API de Niveles
    $routes->post('apiCreate',     'Levels::apiCreate', ['as' => 'apiCreate']);
    $routes->post('apiDelete',     'Levels::apiDelete', ['as' => 'apiDelete']);
    $routes->post('apiUpdate',     'Levels::apiUpdate', ['as' => 'apiUpdate']);
});

// 5. Servicios (APIs Externas)
$routes->group('services', function($routes) {
    $routes->get('geolocation',  'Api::geolocation', ['as' => 'apiGeolocationGet']);
    $routes->post('geolocation', 'Api::geolocation', ['as' => 'apiGeolocationPost']);
    $routes->get('telegram',     'Api::telegram',    ['as' => 'apiTelegramGet']);
});

// 6. Mensajería de Profesores (Tu práctica de Telegram)
$routes->post('/mensaje/enviar', 'MensajeController::enviar', ['as' => 'enviarMensaje']);