<?php
/** @var array<string,mixed> $vehicle @var array<string,string> $categories type => label */
$isNew = $vehicle['id'] === null;
$action = $isNew ? '/admin/vehicles' : '/admin/vehicles/' . $vehicle['id'];
$check = static fn (string $f): string => (int) $vehicle[$f] === 1 ? ' checked' : '';
?>
<p><a href="/admin/vehicles">← Vehicles</a></p>
<section class="card">
    <h1><?= $isNew ? 'New vehicle' : e($vehicle['vehicle']) ?></h1>
    <form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="vehicle-form">
            <div>
                <div class="grid">
                    <label>Name <input type="text" name="vehicle" value="<?= e($vehicle['vehicle']) ?>" maxlength="30" required></label>
                    <label>Category (the filter tab on the home page)
                        <select name="type" required>
<?php foreach ($categories as $type => $label) { ?>
                            <option value="<?= e($type) ?>"<?= $vehicle['type'] === $type ? ' selected' : '' ?>><?= e($label) ?></option>
<?php } ?>
                        </select>
                    </label>
                    <label>Price per day, 2 days or more (US$) <input type="number" name="price_twoday" value="<?= e($vehicle['price_twoday'] === '' ? '' : vehicle_price($vehicle['price_twoday'])) ?>" min="0" step="0.01"></label>
                    <label>Price for a single day (US$) <input type="number" name="price_day" value="<?= e($vehicle['price_day'] === '' ? '' : vehicle_price($vehicle['price_day'])) ?>" min="0" step="0.01"></label>
                    <label>Seats <input type="number" name="people" value="<?= e($vehicle['people']) ?>" min="1" max="99" required></label>
                </div>
                <p class="muted">Prices show on the home page only (rental fleet); leave one empty or 0 to hide it. Keep them in step with HQ Rentals, where the bookings are made.</p>
                <div class="checks">
                    <label class="check"><input type="checkbox" name="4wd" value="1"<?= $check('4wd') ?>> 4-wheel drive</label>
                    <label class="check"><input type="checkbox" name="manual" value="1"<?= $check('manual') ?>> Manual available (shows "a/m"; otherwise "a" for automatic)</label>
                </div>
                <fieldset class="fleets">
                    <legend>Shown in</legend>
<?php foreach (FLEETS as $fleet => [$column, $label]) { ?>
                    <label class="check"><input type="checkbox" name="fleets[]" value="<?= e($fleet) ?>"<?= $vehicle[$column] !== null ? ' checked' : '' ?>> <?= e($label) ?><?= !$isNew && $vehicle[$column] !== null ? ' <span class="muted">(position ' . e($vehicle[$column]) . ')</span>' : '' ?></label>
<?php } ?>
                    <p class="muted">Newly ticked fleets add the vehicle at the end; reorder on the Vehicles page. Untick all three to hide it everywhere.</p>
                </fieldset>
            </div>
            <div class="photo-field">
                <span class="label">Photo</span>
                <img class="photo-preview" src="<?= e(vehicle_image_url($vehicle)) ?>" alt="" data-preview-for="photo">
                <label class="file-button">Choose a new photo
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp,image/avif">
                </label>
                <span class="muted">JPEG, PNG, WebP or AVIF. The site shows it at 250 × 125: a vehicle on a white background, about twice as wide as it is high, looks best.</span>
            </div>
        </div>
        <button type="submit"><?= $isNew ? 'Add vehicle' : 'Save' ?></button>
    </form>
</section>
<?php if (!$isNew) { ?>
<section class="card danger-zone">
    <h2>Delete this vehicle</h2>
    <p class="muted">Takes it off every fleet and deletes it. To only hide it, untick the fleets above instead.</p>
    <form method="post" action="/admin/vehicles/<?= e($vehicle['id']) ?>/delete" data-confirm="Delete <?= e($vehicle['vehicle']) ?>? This cannot be undone.">
        <?= csrf_field() ?><button type="submit" class="danger">Delete vehicle</button>
    </form>
</section>
<?php } ?>
