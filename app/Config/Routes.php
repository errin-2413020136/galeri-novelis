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

// Autentikasi (Register, Captcha, Login, Logout)
$routes->get('captcha', 'Auth::captcha');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');
