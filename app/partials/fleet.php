<?php
/*
 * A fleet as a row of vehicles (name and photo), for the taxi and VIP pages. The rental fleet on the home page has
 * its own markup (prices, filters) in app/pages/home.php.
 * @var list<array<string,mixed>> $vehicles @var string $heading
 */
?>
<section class="vehicle-select background-solid">
    <div class="section-inner-wrap">
        <hgroup>
            <h2><?= e($heading) ?></h2>
        </hgroup>
        <div class="vehicle-select-all-vehicles">
<?php foreach ($vehicles as $vehicle) { ?>
            <div class="vehicle-select-car">
                <h4><?= e($vehicle['vehicle']) ?></h4>
                <img src="<?= e(vehicle_image_url($vehicle)) ?>" width="250" height="125" alt="<?= e($vehicle['vehicle']) ?>" loading="lazy">
            </div>
<?php } ?>
        </div>
    </div>
</section>
