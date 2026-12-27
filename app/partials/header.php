<?php
/*
 * Page header: <head>, logo and the menu. Each page sets before including this file:
 *   $page         short name, also the <body> id (<page>-page) that picks the masthead photo in site.css:
 *                 rentals, taxi, vip, antigua, faq, contact, about, book-now, not-found
 *   $path         the page's address, e.g. '/taxi' (for the canonical link)
 *   $title        the <title>
 *   $description  meta description
 *   $scripts      scripts from outside hosts (optional; e.g. captcha_script()), loaded deferred
 *   $schema       additions to the structured data (optional; see app/data/structured_data.php)
 *
 * Search engines may list the site on production only: every page outside production (staging, local) and the
 * 404 page say noindex.
 */
$noindex = ($page ?? '') === 'not-found' || !Core\Config::isProduction();
$scripts = $scripts ?? [];
$nav = [
    '/' => ['rentals', 'Rentals'],
    '/taxi' => ['taxi', 'Taxi'],
    '/vip' => ['vip', 'V.I.P.'],
    '/antigua' => ['antigua', 'Antigua'],
    '/faq' => ['faq', 'F.A.Q.'],
    '/contact' => ['contact', 'Contact'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="<?= $noindex ? 'noindex, nofollow' : 'index, follow' ?>">
    <meta name="description" content="<?= e($description) ?>">
    <title><?= e($title) ?></title>
<?php if (!$noindex && isset($path)) { ?>
    <link rel="canonical" href="<?= e(url($path)) ?>">
<?php } ?>
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:image" content="<?= e(url('/assets/img/bgs/AntiguaShirleyHeightsView-TSstock-iSP5064704Large.jpg')) ?>">
<?php if (($page ?? '') !== 'not-found') { ?>
    <?= structured_data_tag($schema ?? []) ?>
<?php } ?>
    <link rel="icon" type="image/png" href="<?= e(asset('img/bigs-logo.png')) ?>">
    <link rel="preload" href="<?= e(asset('fonts/plus-jakarta-sans.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
    <script src="<?= e(asset('js/site.js')) ?>" defer></script>
<?php foreach ($scripts as $script) { ?>
    <script src="<?= e($script) ?>" async defer></script>
<?php } ?>
</head>
<body id="<?= e($page) ?>-page">

    <div id="nav-overlay"></div>
    <header>
        <div class="section-inner-wrap">
            <a href="/" class="logo-link"><img class="logo-color" src="<?= e(asset('img/bigs-logo.png')) ?>" width="100" height="67" alt="Bigs Car Rental"><img class="logo-white" src="<?= e(asset('img/bigs-logo-white.png')) ?>" width="200" height="67" alt=""></a>
            <nav id="site-nav">
<?php foreach ($nav as $href => [$key, $label]) { ?>
                <a class="<?= $page === $key ? 'current' : '' ?>" href="<?= e($href) ?>"><span><?= e($label) ?></span></a>
<?php } ?>
            </nav>
            <button type="button" id="mobile-menu" aria-controls="site-nav" aria-expanded="false"><img src="<?= e(asset('img/menu.png')) ?>" width="40" height="28" alt="Menu"></button>
        </div>
    </header>
