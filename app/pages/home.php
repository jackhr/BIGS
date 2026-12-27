<?php
/**
 * Home page (Rentals): the HQ Rentals booking box, the intro with its feature boxes, "Things to Know" (the starred
 * FAQs) and the rental fleet. Everything but the booking box is edited in the admin.
 * @var array{heading: string, subheading: string, body: string} $intro @var list<array> $boxes @var list<array> $faqs
 * @var list<array> $vehicles
 */
$page = 'rentals';
$path = '/';
$title = 'Bigs Car Rental Antigua - Cars, Jeeps, Trucks, Vans and Luxury Vehicles';
$description = 'Reliable rental cars in Antigua and best service on the island. Bigs make its easy to stop searching and start driving.';
$schema = ['business' => fleet_catalog_schema($vehicles)];
include __DIR__ . '/../partials/header.php';
// Only the tabs for categories that have a vehicle in the fleet.
$inFleet = array_unique(array_column($vehicles, 'type'));
$categories = array_filter(VEHICLE_CATEGORIES, static fn (string $type): bool => in_array($type, $inFleet, true), ARRAY_FILTER_USE_KEY);
?>

    <section class="masthead background-img">
        <div class="background"></div>
        <div class="section-inner-wrap">
            <hgroup>
                <h1>Bigs Car Rental</h1>
                <h2 id="book-now">Book Now:</h2>
            </hgroup>
            <div class="hq-box">
                <script src="https://bigs-car-rental-2.bigscarrental.com/public/car-rental/integrations/assets/integrator"></script>
                <div
                    class="hq-rental-software-integration"
                    data-integrator_link="https://bigs-car-rental-2.bigscarrental.com/public/car-rental/integrations"
                    data-brand="xpoaimmo-ug8h-escv-ywvj-9s2vctvhv49l"
                    data-snippet="reservation-form"
                    data-skip_language=""
                    data-skip_redirect="1"
                    data-reservation_page="<?= e(url('/book-now')) ?>"
                    data-layout="vertical"
                    data-currency=""
                    data-rate_type_uuid=""
                    data-referral=""
                ></div>
            </div>
        </div>
    </section>

    <section class="features background-solid">
        <div class="section-inner-wrap">
            <hgroup>
                <h2><?= e($intro['heading']) ?></h2>
<?php if ($intro['subheading'] !== '') { ?>
                <h3><?= e($intro['subheading']) ?></h3>
<?php } ?>
            </hgroup>
            <div class="feature-boxes">
<?php foreach ($boxes as $box) { [$src, $w, $h] = feature_icon($box['icon']); ?>
                <div class="feature-box">
                    <img src="<?= e($src) ?>" alt="" width="<?= e($w) ?>" height="<?= e($h) ?>">
                    <h4><?= e($box['title']) ?></h4>
                    <div class="rich"><?= rich_text_clean((string) $box['body']) ?></div>
                </div>
<?php } ?>
            </div>
            <div class="rich center intro-body"><?= $intro['body'] /* cleaned by page_text() */ ?></div>
        </div>
    </section>

<?php if ($faqs !== []) { ?>
    <section class="rental-info">
        <div class="section-inner-wrap">
            <h2 class="rental-info-title">Things to Know About Your Rental</h2>
            <div class="rental-info-grid">
<?php foreach ($faqs as $faq) { ?>
                <div class="rental-info-card">
                    <h3><?= e($faq['question']) ?></h3>
                    <div class="rich"><?= rich_text_clean((string) $faq['answer']) ?></div>
                </div>
<?php } ?>
            </div>
            <p class="rental-info-more"><a class="button" href="/faq">See all FAQs</a></p>
        </div>
    </section>
<?php } ?>

    <section class="vehicle-select background-solid" id="fleet">
        <div class="section-inner-wrap">
            <hgroup>
                <h2>Our Rental Fleet</h2>
            </hgroup>
<?php if (count($categories) > 1) { ?>
            <nav class="vehicle-select" aria-label="Vehicle type">
                <a class="current" href="#fleet" data-type="all" aria-pressed="true">All</a><?php foreach ($categories as $type => [$tab]) { ?> |
                <a href="#fleet" data-type="<?= e($type) ?>" aria-pressed="false"><?= e($tab) ?></a><?php } ?>

            </nav>
            <select class="vehicle-select" aria-label="Vehicle type">
                <option value="all" selected>All Vehicles</option>
<?php foreach ($categories as $type => [, $option]) { ?>
                <option value="<?= e($type) ?>"><?= e($option) ?></option>
<?php } ?>
            </select>
<?php } ?>
            <div class="vehicle-select-all-vehicles">
<?php foreach ($vehicles as $vehicle) { ?>
                <div class="vehicle-select-car" data-type="<?= e($vehicle['type']) ?>">
                    <h4><?= e($vehicle['vehicle']) ?></h4>
                    <img src="<?= e(vehicle_image_url($vehicle)) ?>" width="250" height="125" alt="<?= e($vehicle['vehicle']) ?>" loading="lazy">
                    <table><tr>
                        <td title="Holds <?= e($vehicle['people']) ?> People"><img src="<?= e(asset('img/icon/people.png')) ?>" width="20" height="20" alt=""> <?= e($vehicle['people']) ?></td>
                        <td title="<?= $vehicle['4wd'] ? '4-Wheel Drive' : '2-Wheel Drive' ?>"><img src="<?= e(asset('img/icon/4wd.png')) ?>" width="20" height="20" alt=""> <?= $vehicle['4wd'] ? '4wd' : '2wd' ?></td>
                        <td title="<?= $vehicle['manual'] ? 'Automatic or Manual' : 'Automatic' ?> Transmission"><img src="<?= e(asset('img/icon/transmission.png')) ?>" width="20" height="20" alt=""> <?= $vehicle['manual'] ? 'a/m' : 'a' ?></td>
                    </tr></table>
                    <table class="price">
<?php if ((float) $vehicle['price_twoday'] > 0) { ?>
                        <tr><td><img src="<?= e(asset('img/icon/price.png')) ?>" width="20" height="20" alt=""> <strong>US$<?= e(vehicle_price($vehicle['price_twoday'])) ?></strong> per day</td></tr>
<?php } ?>
<?php if ((float) $vehicle['price_day'] > 0) { ?>
                        <tr><td><img src="<?= e(asset('img/icon/price.png')) ?>" width="20" height="20" alt=""> US$<?= e(vehicle_price($vehicle['price_day'])) ?> single day</td></tr>
<?php } ?>
                    </table>
                </div>
<?php } ?>
            </div>
        </div>
    </section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
