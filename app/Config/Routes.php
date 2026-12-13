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

// Segmen 2: User Login
$routes->group('user', ['filter' => 'auth:user,admin'], static function ($routes) {
    $routes->get('dashboard', 'UserDashboard::index');
    $routes->get('profile', 'UserDashboard::profile');
    $routes->post('profile', 'UserDashboard::updateProfile');

    // CRUD Galeri Novelis User
    $routes->get('gallery', 'UserGallery::index');
    $routes->get('gallery/create', 'UserGallery::create');
    $routes->post('gallery/store', 'UserGallery::store');
    $routes->get('gallery/edit/(:num)', 'UserGallery::edit/$1');
    $routes->post('gallery/update/(:num)', 'UserGallery::update/$1');
    $routes->post('gallery/delete/(:num)', 'UserGallery::delete/$1');

    // CRUD Artikel User
    $routes->get('articles', 'UserArticle::index');
    $routes->get('articles/create', 'UserArticle::create');
    $routes->post('articles/store', 'UserArticle::store');
    $routes->get('articles/edit/(:num)', 'UserArticle::edit/$1');
    $routes->post('articles/update/(:num)', 'UserArticle::update/$1');
    $routes->post('articles/delete/(:num)', 'UserArticle::delete/$1');
});
