<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::saveRegister');

$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::checkLogin');

$routes->get('/logout', 'AuthController::logout');

$routes->get('/user_dashboard', 'DashboardController::user_dashboard');
$routes->get('/admin_dashboard', 'DashboardController::admin_dashboard');
$routes->get('/users', 'DashboardController::users');

$routes->get('profile', 'ProfileController::profile');
$routes->post('profile/update', 'ProfileController::updateProfile');

$routes->get('/product_categories', 'ProductController::create');
$routes->post('/product_categories', 'ProductController::update');







