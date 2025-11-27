<?php

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Session;

// Start session
Session::start();

// Create router
$router = new Router();

// Public routes
$router->get('/', 'DashboardController@index');
$router->get('/auth/login', 'AuthController@showLogin');
$router->post('/auth/login', 'AuthController@login');
$router->get('/auth/register', 'AuthController@showRegister');
$router->post('/auth/register', 'AuthController@register');
$router->get('/auth/logout', 'AuthController@logout');
$router->get('/auth/google', 'AuthController@googleRedirect');
$router->get('/auth/google-callback', 'AuthController@googleCallback');

// Dashboard
$router->get('/dashboard', 'DashboardController@index');

// Air Quality routes
$router->get('/air-quality', 'AirQualityController@index');
$router->get('/air-quality/{id}', 'AirQualityController@show');
$router->get('/air-quality/location/{id}', 'AirQualityController@byLocation');
$router->post('/air-quality/fetch', 'AirQualityController@fetchFromApi');
$router->get('/air-quality/history/{id}', 'AirQualityController@history');

// Locations routes (CRUD)
$router->get('/locations', 'LocationController@index');
$router->get('/locations/create', 'LocationController@create');
$router->post('/locations/store', 'LocationController@store');
$router->get('/locations/{id}/edit', 'LocationController@edit');
$router->post('/locations/{id}/update', 'LocationController@update');
$router->post('/locations/{id}/delete', 'LocationController@delete');

// Alerts routes (CRUD)
$router->get('/alerts', 'AlertController@index');
$router->get('/alerts/create', 'AlertController@create');
$router->post('/alerts/store', 'AlertController@store');
$router->get('/alerts/{id}/edit', 'AlertController@edit');
$router->post('/alerts/{id}/update', 'AlertController@update');
$router->post('/alerts/{id}/delete', 'AlertController@delete');

// Notifications routes
$router->get('/notifications', 'NotificationController@index');
$router->post('/notifications/subscribe', 'NotificationController@subscribe');
$router->post('/notifications/unsubscribe', 'NotificationController@unsubscribe');

// API endpoints for charts
$router->get('/api/charts/timeseries/{id}', 'DashboardController@getTimeseriesData');
$router->get('/api/charts/comparison', 'DashboardController@getComparisonData');
$router->get('/api/charts/distribution', 'DashboardController@getDistributionData');
$router->get('/api/charts/heatmap', 'DashboardController@getHeatmapData');

//users management routes
$router->get('/users', 'UserController@index');
$router->get('/users/create', 'UserController@create');
$router->post('/users/store', 'UserController@store');
$router->get('/users/{id}/edit', 'UserController@edit');
$router->post('/users/{id}/update', 'UserController@update');
$router->post('/users/{id}/delete', 'UserController@delete');

//analytics dashboard routes
$router->get('/analytics', 'AnalyticsController@index');
$router->get('/analytics/export', 'AnalyticsController@export');

// 404 handler
$router->notFound(function() {
    http_response_code(404);
    echo "404 - Page Not Found";
});

// Dispatch the router
$router->dispatch();
