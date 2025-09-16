<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');      // halaman utama
$routes->get('gallery', 'Gallery::index'); // halaman gallery
