<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Admin Routes
$routes->get('admin-login','Admin\Login::index');
$routes->post('admin/User/adminlogin','Admin\Login::adminLogin');
$routes->get('admin/dashboard','Admin\Login::dashboard');

$routes->get('admin/profile','Admin\Login::profile');
$routes->post('admin/profile/update','Admin\Login::updateProfile');
$routes->get('admin/logout','Admin\Login::logout');

// Homepage Section CRUD Routes
$routes->get('admin/sections/(:segment)',           'Admin\HomeSection::index/$1');
$routes->get('admin/sections/(:segment)/create',    'Admin\HomeSection::create/$1');
$routes->post('admin/sections/(:segment)/store',    'Admin\HomeSection::store/$1');
$routes->get('admin/sections/(:segment)/edit/(:num)',   'Admin\HomeSection::edit/$1/$2');
$routes->post('admin/sections/(:segment)/update/(:num)','Admin\HomeSection::update/$1/$2');
$routes->get('admin/sections/(:segment)/delete/(:num)', 'Admin\HomeSection::delete/$1/$2');
$routes->get('admin/sections/(:segment)/toggle/(:num)', 'Admin\HomeSection::toggleStatus/$1/$2');

    // FrontEnd Routes
$routes->get('/','Home::index');
$routes->get('about','Home::aboutUs');
$routes->get('services','Home::services');
$routes->get('service-details/(:segment)','Home::serviceDetails/$1');
$routes->get('service-details','Home::serviceDetails');
$routes->get('portfolio','Home::portfolio');
$routes->get('faqs','Home::faqs');
$routes->get('blogs','Home::blogs');
$routes->get('blog-details/(:segment)','Home::blogDetails/$1');
$routes->get('blog-details','Home::blogDetails');
$routes->get('contact','Home::contact');
$routes->post('contact/submit','Home::submitContact');
$routes->get('testimonials','Home::testimonial');
$routes->get('thank-you','Home::thankYou');
$routes->get('services/(:segment)','Home::servicesByCategory/$1');
$routes->get('terms-conditions','Home::termsConditions');
$routes->get('privacy-policy','Home::privacyPolicy');



