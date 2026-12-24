<?php
$page = 'not-found';
$title = 'Page not found - Bigs Car Rental';
$description = 'This page does not exist.';
include __DIR__ . '/../partials/header.php';
?>

    <section class="masthead background-img">
        <div class="background"></div>
        <div class="section-inner-wrap">
            <hgroup>
                <h1>Page not found</h1>
            </hgroup>
        </div>
    </section>

    <section class="features background-solid">
        <div class="section-inner-wrap">
            <p>Sorry, that page does not exist. <a href="/">Go to the home page</a> or <a href="/book-now">book a car</a>.</p>
        </div>
    </section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
