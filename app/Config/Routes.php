<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Dashboard');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

// Dashboard Routes
$routes->get('/', 'Dashboard::index');
$routes->get('/dashboard', 'Dashboard::index');

// Statistik Kriminalitas Routes
$routes->group('statistik', function($routes) {
    $routes->get('/', 'StatistikController::index');
    $routes->get('chart', 'StatistikController::chart');
    $routes->get('tabel', 'StatistikController::tabel');
    
    // API endpoints
    $routes->get('getData', 'StatistikController::getData');
    $routes->get('getChartData', 'StatistikController::getChartData');
    $routes->get('getSummary', 'StatistikController::getSummary');
});

$routes->group('peta', function($routes) {
    // Main page
    $routes->get('/', 'PetaController::index');
    
    // API endpoints untuk filter
    $routes->get('getMapData', 'PetaController::getMapData');
    $routes->get('getWilayahData', 'PetaController::getWilayahData');
    $routes->get('getForestData', 'PetaController::getForestData');
    $routes->get('getHeatmapData', 'PetaController::getHeatmapData');
    $routes->get('kontur2', 'PetaController::getKontur2Data');
    $routes->get('getClusteringData', 'PetaController::getClusteringData');
    $routes->get('getWilayahBounds', 'PetaController::getWilayahBounds');
    $routes->get('getStatistics', 'PetaController::getStatistics');
    $routes->get('getAvailableKecamatan', 'PetaController::getAvailableKecamatan');
    $routes->post('uploadGeoJSON', 'PetaController::uploadGeoJSON');
    $routes->post('saveCrimeData', 'PetaController::saveCrimeData');
    
    
    // Legacy endpoints
    $routes->get('data', 'PetaController::getMapData');
    $routes->post('update', 'PetaController::updateData');
    $routes->post('addIncident', 'PetaController::addIncident');
});

// API Routes
$routes->group('api', function($routes) {
    $routes->get('geojson', 'ApiController::getGeoJson');
    $routes->get('markers', 'ApiController::getMarkers');
    $routes->post('incident', 'ApiController::addIncident');
});