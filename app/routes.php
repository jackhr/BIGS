<?php

declare(strict_types=1);

use Core\Admin\AdminRoutes;
use Core\Request;
use Core\Response;
use Core\Router;
use Core\View;

/*
 * URL => page. Page templates live in app/pages/. Rental bookings are made in the HQ Rentals widget (home page
 * and /book-now); this site shows the fleets and the page texts (from the database, edited in the admin) and
 * stores and sends the taxi and VIP escort requests.
 */

return static function (Router $router): void {
    $router->get('/', static fn (): Response => View::page('home', [
        'intro' => ['heading' => page_text('home_intro_heading'), 'subheading' => page_text('home_intro_subheading'), 'body' => page_text('home_intro_body')],
        'boxes' => feature_boxes(),
        'faqs' => faqs(true),
        'vehicles' => fleet_vehicles('rental'),
    ]));
    $router->get('/taxi', static fn (): Response => View::page('taxi', ['vehicles' => fleet_vehicles('taxi')]));
    $router->get('/vip', static fn (): Response => View::page('vip', ['vehicles' => fleet_vehicles('vip')]));
    $router->get('/antigua', static fn (): Response => View::page('antigua', ['body' => page_text('antigua_body'), 'links' => antigua_links()]));
    $router->get('/faq', static fn (): Response => View::page('faq', ['faqs' => faqs()]));
    $router->get('/contact', static fn (): Response => View::page('contact'));
    $router->get('/about', static fn (): Response => View::page('about'));
    $router->get('/book-now', static fn (): Response => View::page('book-now'));

    // JSON endpoints used by public/assets/js/site.js. They only accept JSON, which a form on another site cannot
    // send, so they need no CSRF token. The answers never echo the submission or the office's addresses.
    foreach (array_keys(TRANSFER_KINDS) as $kind) {
        $router->post('/api/' . $kind, static function (Request $request) use ($kind): Response {
            $data = json_body($request);
            if ($data === null) {
                return Response::json(['success' => false, 'message' => 'error', 'status' => 400, 'data' => []], 400);
            }
            if (($refused = form_guard($request, $data, $kind)) !== null) {
                [$message, $status] = $refused;
                return Response::json(['success' => false, 'message' => $message, 'status' => $status, 'data' => []], $status);
            }
            $error = transfer_request_send($kind, $data, $request->ip());
            return $error === null
                ? Response::json(['success' => true, 'message' => 'success', 'status' => 200, 'data' => []])
                : Response::json(['success' => false, 'message' => $error, 'status' => 422, 'data' => []], 422);
        });
    }

    // Old addresses (the fixed ones are in app/redirects.php).
    // index.php?page=reservations|faq|antigua: links from the site before the old one.
    $router->get('/index.php', static function (Request $request): Response {
        $to = ['reservations' => '/book-now', 'faq' => '/faq', 'antigua' => '/antigua'][$request->query('page')] ?? '/';
        return Response::redirect($to, 301);
    });
    // The old booking pages: the HQ steps are on /book-now now. HQ adds its own query string; keep it.
    $router->get('/reservation-form.php', static fn (Request $r): Response => old_url_redirect($r, '/book-now'));
    $router->get('/rental-form.php', static fn (Request $r): Response => old_url_redirect($r, '/book-now'));
    // Old vehicle photos were images/vehicles/<slug>.jpg; other images images/<...>.
    $router->get('/images/vehicles/{file}', static function (Request $r, array $p): Response {
        $vehicle = vehicle_by_old_image($p['file']);
        return $vehicle !== null ? Response::redirect(vehicle_image_url($vehicle), 301) : Response::notFound();
    });
    $router->get('/images/{folder}/{file}', static fn (Request $r, array $p): Response
        => Response::redirect(asset('img/' . $p['folder'] . '/' . $p['file']), 301));
    $router->get('/images/{file}', static fn (Request $r, array $p): Response => Response::redirect(asset('img/' . $p['file']), 301));

    // The admin portal at /admin, defined in app/admin/.
    (require __DIR__ . '/admin/routes.php')(new AdminRoutes($router));
};
