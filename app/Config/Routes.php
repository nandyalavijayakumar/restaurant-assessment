<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('api/orders', 'Api\Orders::index');
$routes->get('cart', 'Cart::index');

$routes->get('cart/add/(:num)', 'Cart::add/$1');

$routes->get('cart/increase/(:num)', 'Cart::increase/$1');

$routes->get('cart/decrease/(:num)', 'Cart::decrease/$1');

$routes->get('cart/remove/(:num)', 'Cart::remove/$1');
