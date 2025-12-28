<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/campaigns', 'Campaigns::index');
$routes->get('/campaigns/(:num)', 'Campaigns::show/$1');
$routes->get('/campaigns/donate/(:num)', 'Campaigns::donate/$1');
$routes->post('/campaigns/donate', 'Campaigns::submitDonation');
$routes->get('/volunteers', 'Volunteers::index');
$routes->get('/volunteers/(:num)', 'Volunteers::show/$1');
$routes->post('/volunteers/join/(:num)', 'Volunteers::join/$1');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::attemptRegister');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/about', 'Home::about');
$routes->get('/privacy', 'Home::privacy');
$routes->get('/terms', 'Home::terms');
$routes->get('/stories', 'Stories::index');
$routes->get('/stories/(:num)', 'Stories::show/$1');

// Comments
$routes->post('/comments/store', 'Comments::store');

$routes->get('/dashboard', 'Dashboard::index');
$routes->get('/dashboard/user', 'Dashboard::user');
$routes->get('/dashboard/admin', 'Dashboard::admin');
$routes->post('/dashboard/upload-avatar', 'Dashboard::uploadAvatar');
$routes->get('/dashboard/my-donations', 'Dashboard::myDonations');
$routes->get('/dashboard/settings', 'Dashboard::settings');
$routes->post('/dashboard/settings', 'Dashboard::updateSettings');
$routes->post('/dashboard/update-password', 'Dashboard::updatePassword');

// Admin - Campaign Management
$routes->get('/admin/campaigns', 'Admin\CampaignsController::index');
$routes->get('/admin/campaigns/create', 'Admin\CampaignsController::create');
$routes->post('/admin/campaigns/store', 'Admin\CampaignsController::store');
$routes->get('/admin/campaigns/edit/(:num)', 'Admin\CampaignsController::edit/$1');
$routes->post('/admin/campaigns/update/(:num)', 'Admin\CampaignsController::update/$1');
$routes->post('/admin/campaigns/delete/(:num)', 'Admin\CampaignsController::delete/$1');

// Admin - Story Management
$routes->get('/admin/stories', 'Admin\StoriesController::index');
$routes->get('/admin/stories/create', 'Admin\StoriesController::create');
$routes->post('/admin/stories/store', 'Admin\StoriesController::store');
$routes->get('/admin/stories/edit/(:num)', 'Admin\StoriesController::edit/$1');
$routes->post('/admin/stories/update/(:num)', 'Admin\StoriesController::update/$1');
$routes->post('/admin/stories/delete/(:num)', 'Admin\StoriesController::delete/$1');
$routes->post('/admin/stories/toggle-publish/(:num)', 'Admin\StoriesController::togglePublish/$1');

// Admin - Volunteer Management
$routes->group('admin', function ($routes) {
    // Volunteer Opportunities Management
    $routes->get('opportunities', 'Admin\VolunteerOpportunitiesController::index');
    $routes->get('opportunities/create', 'Admin\VolunteerOpportunitiesController::create');
    $routes->post('opportunities/store', 'Admin\VolunteerOpportunitiesController::store');
    $routes->get('opportunities/edit/(:num)', 'Admin\VolunteerOpportunitiesController::edit/$1');
    $routes->post('opportunities/update/(:num)', 'Admin\VolunteerOpportunitiesController::update/$1');
    $routes->post('opportunities/delete/(:num)', 'Admin\VolunteerOpportunitiesController::delete/$1');
});

// Temporary route to fix admin role
$routes->get('/fix-role', 'FixRole::index');

$routes->group('admin', function ($routes) {
    // Volunteers (Users) Management
    $routes->get('volunteers', 'Admin\VolunteersController::index');
    $routes->get('volunteers/create', 'Admin\VolunteersController::create');
    $routes->post('volunteers/store', 'Admin\VolunteersController::store');
    $routes->get('volunteers/edit/(:num)', 'Admin\VolunteersController::edit/$1');
    $routes->post('volunteers/update/(:num)', 'Admin\VolunteersController::update/$1');
    $routes->post('volunteers/delete/(:num)', 'Admin\VolunteersController::delete/$1');
    $routes->get('volunteers/export', 'Admin\VolunteersController::export');

    $routes->get('campaigns/export-donors/(:num)', 'Admin\CampaignsController::exportDonors/$1');
});

$routes->post('comments/store', 'CommentsController::store');
