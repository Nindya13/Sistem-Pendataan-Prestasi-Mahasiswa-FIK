<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// PUBLIC ROUTES
$routes->get('/', 'PublicController::index'); // homepage slider
$routes->get('/prestasi', 'PublicController::listPrestasi'); // list prestasi
$routes->get('/prestasi/(:num)', 'PublicController::detailPrestasi/$1'); // detail prestasi

// sertifikat (lihat & download)
$routes->get('/prestasi/download/(:num)', 'SertifikatController::download/$1');
$routes->get('/prestasi/view/(:num)', 'SertifikatController::view/$1');