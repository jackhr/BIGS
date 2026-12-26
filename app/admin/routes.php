<?php

declare(strict_types=1);

use Core\Admin\AdminRoutes;

/*
 * Every URL of the Bigs admin portal at /admin. Each route registered on $admin requires a logged-in admin and a
 * valid CSRF token on POST (core enforces both); only routes marked public: true skip the login check.
 * Handlers: app/admin/<topic>.php. Views: app/admin/views/. Menu: views/layout.php.
 */

require __DIR__ . '/admin.php';
require __DIR__ . '/account.php';
require __DIR__ . '/requests.php';
require __DIR__ . '/vehicles.php';
require __DIR__ . '/content.php';

return static function (AdminRoutes $admin): void {
    // Account screens (keep these on every site).
    $admin->get('/login', 'admin_login_form', public: true);
    $admin->post('/login', 'admin_login', public: true);
    $admin->post('/logout', 'admin_logout');
    $admin->get('', 'admin_home');
    $admin->get('/password', 'admin_password_form');
    $admin->post('/password', 'admin_password');
    $admin->get('/users', 'admin_users');
    $admin->post('/users', 'admin_user_add');
    $admin->post('/users/{id}/delete', 'admin_user_delete');
    $admin->get('/audit', 'admin_audit');

    // Taxi and VIP escort requests from the site's forms (rental bookings are in HQ Rentals).
    $admin->get('/requests', 'admin_requests');
    $admin->get('/requests/{id}', 'admin_request');
    $admin->post('/requests/{id}/status', 'admin_request_status');

    // Vehicles and the three fleets (rental, taxi, VIP). Bookings are in HQ Rentals.
    $admin->get('/vehicles', 'admin_vehicles');
    $admin->post('/fleets/{fleet}/order', 'admin_fleet_order');
    $admin->post('/fleets/{fleet}/sort-by-price', 'admin_fleet_sort_by_price');
    $admin->post('/fleets/{fleet}/add', 'admin_fleet_add');
    $admin->post('/fleets/{fleet}/{id}/remove', 'admin_fleet_remove');
    $admin->get('/vehicles/new', 'admin_vehicle_new');
    $admin->post('/vehicles', 'admin_vehicle_create');
    $admin->get('/vehicles/{id}', 'admin_vehicle_edit');
    $admin->post('/vehicles/{id}', 'admin_vehicle_update');
    $admin->post('/vehicles/{id}/delete', 'admin_vehicle_delete');

    // Home page: the intro texts and the feature boxes. ("Things to Know" is the starred FAQs.)
    $admin->get('/home-page', 'admin_home_page');
    $admin->post('/home-page', 'admin_home_page_save');
    $admin->post('/home-page/boxes/order', 'admin_box_order');
    $admin->get('/home-page/boxes/new', 'admin_box_new');
    $admin->post('/home-page/boxes', 'admin_box_create');
    $admin->get('/home-page/boxes/{id}', 'admin_box_edit');
    $admin->post('/home-page/boxes/{id}', 'admin_box_update');
    $admin->post('/home-page/boxes/{id}/delete', 'admin_box_delete');

    // FAQ: questions and answers; the star puts one on the home page too.
    $admin->get('/faq', 'admin_faqs');
    $admin->post('/faq/order', 'admin_faq_order');
    $admin->get('/faq/new', 'admin_faq_new');
    $admin->post('/faq', 'admin_faq_create');
    $admin->get('/faq/{id}', 'admin_faq_edit');
    $admin->post('/faq/{id}', 'admin_faq_update');
    $admin->post('/faq/{id}/star', 'admin_faq_star');
    $admin->post('/faq/{id}/delete', 'admin_faq_delete');

    // Antigua page: the text and the links.
    $admin->get('/antigua', 'admin_antigua');
    $admin->post('/antigua', 'admin_antigua_save');
    $admin->post('/antigua/links/order', 'admin_link_order');
    $admin->post('/antigua/links', 'admin_link_create');
    $admin->post('/antigua/links/{id}', 'admin_link_update');
    $admin->post('/antigua/links/{id}/delete', 'admin_link_delete');
};
