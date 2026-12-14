<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('projects', 'Home::projects');
$routes->get('contact', 'Home::contact');
$routes->post('contact/send', 'Home::sendMessage');
$routes->get('school', 'Home::school');
$routes->get('developer', 'Home::developer');
