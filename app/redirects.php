<?php

/*
 * Old URL => new URL. Each is a permanent (301) redirect; any query string is kept.
 * /about/ → /about (trailing slashes) is handled by core; redirects that need a lookup (index.php?page=, the old
 * booking pages and images) are in app/routes.php.
 */

return [
    '/rentals' => '/',
    '/taxi.php' => '/taxi',
    '/vip.php' => '/vip',
    '/antigua.php' => '/antigua',
    '/faq.php' => '/faq',
    '/contact.php' => '/contact',
    '/about-bigs.php' => '/about',
    '/reservation' => '/book-now',
];
