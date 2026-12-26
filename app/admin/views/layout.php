<?php
/** @var string $title @var string $content @var array|null $user @var list<array{type:string,message:string}> $flash @var string $siteName */
// The Bigs admin layout and menu. Add a link here for each screen in app/admin/routes.php.
$path = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$current = static fn (string $href): string => ($path === $href || str_starts_with($path, $href . '/')) ? 'current' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($title) ?> · <?= e($siteName) ?> admin</title>
    <link rel="icon" type="image/png" href="<?= e(asset('img/bigs-logo.png')) ?>">
    <link rel="stylesheet" href="<?= e(admin_asset('admin.css')) ?>">
    <script src="<?= e(admin_asset('editor.js')) ?>" defer></script>
    <script src="<?= e(admin_asset('admin.js')) ?>" defer></script>
</head>
<body>
<header class="admin-header">
    <a class="admin-brand" href="/admin">
        <img src="<?= e(asset('img/bigs-logo-white.png')) ?>" alt="<?= e($siteName) ?>" width="60" height="40">
        <span>Admin</span>
    </a>
    <?php if ($user !== null): ?>
        <nav class="admin-nav">
            <?php $newRequests = admin_new_request_count(); ?>
            <a href="/admin/requests" class="<?= $current('/admin/requests') ?>">Requests<?php if ($newRequests > 0): ?> <span class="count" title="New requests"><?= e($newRequests) ?></span><?php endif; ?></a>
            <a href="/admin/vehicles" class="<?= $current('/admin/vehicles') ?>">Vehicles</a>
            <a href="/admin/home-page" class="<?= $current('/admin/home-page') ?>">Home page</a>
            <a href="/admin/faq" class="<?= $current('/admin/faq') ?>">FAQ</a>
            <a href="/admin/antigua" class="<?= $current('/admin/antigua') ?>">Antigua</a>
            <span class="nav-gap"></span>
            <a href="/admin/users" class="<?= $current('/admin/users') ?>">Admin users</a>
            <a href="/admin/audit" class="<?= $current('/admin/audit') ?>">Audit log</a>
            <a href="/admin/password" class="<?= $current('/admin/password') ?>">Password</a>
            <a href="/" target="_blank">View site ↗</a>
            <form method="post" action="/admin/logout" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="link">Log out (<?= e($user['name']) ?>)</button>
            </form>
        </nav>
    <?php endif; ?>
</header>
<main class="admin-main">
    <?php foreach ($flash as $message): ?>
        <p class="flash flash-<?= e($message['type']) ?>"><?= e($message['message']) ?></p>
    <?php endforeach; ?>
    <?= $content /* already-escaped HTML from the screen's own template */ ?>
</main>
</body>
</html>
