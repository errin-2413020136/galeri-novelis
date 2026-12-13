<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Segmen 1: User Tamu
$routes->get('/', 'Home::index');
$routes->get('profil', 'Home::profil');
$routes->get('gallery', 'Home::gallery');
$routes->get('gallery/(:num)', 'Home::galleryDetail/$1');
$routes->get('artikel/(:segment)', 'Home::artikelDetail/$1');
$routes->get('contact', 'Home::contact');
$routes->post('contact', 'Home::submitContact');
