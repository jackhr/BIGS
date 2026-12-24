<?php
/** Antigua: the text and the link list, both edited in the admin. @var string $body (cleaned) @var list<array> $links */
$page = 'antigua';
$path = '/antigua';
$title = 'About Antigua the Island - Bigs Car Rental & Taxi Service';
$description = 'Get information about where to go and what to do when in Antigua. From hotels to restarants to yachting and more.';
include __DIR__ . '/../partials/header.php';
?>

    <section class="masthead background-img">
        <div class="background"></div>
        <div class="section-inner-wrap">
            <hgroup>
                <h1>About Antigua</h1>
                <h3>Explore Antigua on your own terms with a reliable car from Bigs.</h3>
            </hgroup>
        </div>
    </section>

    <section class="features background-solid">
        <div class="section-inner-wrap">
            <hgroup>
                <h2>Antigua</h2>
            </hgroup>
            <div class="rich"><?= $body ?></div>
<?php if ($links !== []) { ?>
            <ul class="link-list">
<?php foreach ($links as $link) { ?>
                <li><a href="<?= e(safe_url($link['url'])) ?>" target="_blank" rel="noopener"><?= e($link['label']) ?></a></li>
<?php } ?>
            </ul>
<?php } ?>
        </div>
    </section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
