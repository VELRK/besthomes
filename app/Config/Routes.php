<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Public REST API (mockapi-compatible shape)
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api', 'filter' => 'cors'], static function ($routes) {
    $routes->options('(:any)', static function () {
        return service('response')->setStatusCode(204);
    });

    $routes->resource('projects', ['controller' => 'Projects', 'except' => ['new', 'edit']]);
    $routes->resource('enquiries', ['controller' => 'Enquiries', 'except' => ['new', 'edit']]);
    $routes->resource('contacts', ['controller' => 'Contacts', 'except' => ['new', 'edit']]);
    $routes->resource('blogs', ['controller' => 'Blogs', 'except' => ['new', 'edit']]);
    $routes->resource('testimonials', ['controller' => 'Testimonials', 'except' => ['new', 'edit']]);
    $routes->resource('videos', ['controller' => 'Videos', 'except' => ['new', 'edit']]);
    $routes->resource('amenities', ['controller' => 'Amenities', 'except' => ['new', 'edit']]);
    $routes->resource('gallery', ['controller' => 'Gallery', 'except' => ['new', 'edit']]);

    $routes->get('stats', 'Stats::index');
    $routes->get('stats/(:num)', 'Stats::show/$1');
    $routes->put('stats/(:num)', 'Stats::update/$1');
});

// Admin panel (views)
$routes->get('admin/login', 'Admin\Auth::login');
$routes->post('admin/login', 'Admin\Auth::attemptLogin');
$routes->get('admin/logout', 'Admin\Auth::logout');

$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'adminauth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('projects', 'Projects::index');
    $routes->get('projects/create', 'Projects::create');
    $routes->post('projects/store', 'Projects::store');
    $routes->get('projects/edit/(:num)', 'Projects::edit/$1');
    $routes->post('projects/update/(:num)', 'Projects::update/$1');
    $routes->get('projects/delete/(:num)', 'Projects::delete/$1');

    $routes->get('enquiries', 'Enquiries::index');
    $routes->post('enquiries/status/(:num)', 'Enquiries::status/$1');
    $routes->get('enquiries/delete/(:num)', 'Enquiries::delete/$1');

    $routes->get('contacts', 'Contacts::index');
    $routes->post('contacts/status/(:num)', 'Contacts::status/$1');
    $routes->get('contacts/delete/(:num)', 'Contacts::delete/$1');

    $routes->get('blogs', 'Blogs::index');
    $routes->get('blogs/create', 'Blogs::create');
    $routes->post('blogs/store', 'Blogs::store');
    $routes->get('blogs/edit/(:num)', 'Blogs::edit/$1');
    $routes->post('blogs/update/(:num)', 'Blogs::update/$1');
    $routes->get('blogs/delete/(:num)', 'Blogs::delete/$1');

    $routes->get('testimonials', 'Testimonials::index');
    $routes->get('testimonials/create', 'Testimonials::create');
    $routes->post('testimonials/store', 'Testimonials::store');
    $routes->get('testimonials/edit/(:num)', 'Testimonials::edit/$1');
    $routes->post('testimonials/update/(:num)', 'Testimonials::update/$1');
    $routes->get('testimonials/delete/(:num)', 'Testimonials::delete/$1');

    $routes->get('videos', 'Videos::index');
    $routes->get('videos/create', 'Videos::create');
    $routes->post('videos/store', 'Videos::store');
    $routes->get('videos/edit/(:num)', 'Videos::edit/$1');
    $routes->post('videos/update/(:num)', 'Videos::update/$1');
    $routes->get('videos/delete/(:num)', 'Videos::delete/$1');

    $routes->get('amenities', 'Amenities::index');
    $routes->get('amenities/create', 'Amenities::create');
    $routes->post('amenities/store', 'Amenities::store');
    $routes->get('amenities/edit/(:num)', 'Amenities::edit/$1');
    $routes->post('amenities/update/(:num)', 'Amenities::update/$1');
    $routes->get('amenities/delete/(:num)', 'Amenities::delete/$1');

    $routes->get('gallery', 'Gallery::index');
    $routes->get('gallery/create', 'Gallery::create');
    $routes->post('gallery/store', 'Gallery::store');
    $routes->get('gallery/edit/(:num)', 'Gallery::edit/$1');
    $routes->post('gallery/update/(:num)', 'Gallery::update/$1');
    $routes->get('gallery/delete/(:num)', 'Gallery::delete/$1');

    $routes->get('stats', 'Stats::edit');
    $routes->post('stats/update', 'Stats::update');
});
