<?php
/**
 * @var string $tab rental|taxi|vip|all @var list<array<string,mixed>> $all every vehicle, by name
 * @var array<string,int> $counts vehicles per fleet
 * @var list<array<string,mixed>> $fleet (fleet tabs) the fleet in order @var list<array<string,mixed>> $others (fleet tabs) the rest
 */
$fleetBadges = static function (array $v): string {
    $out = '';
    foreach (FLEETS as $fleet => [$column]) {
        if ($v[$column] !== null) {
            $out .= '<span class="badge fleet-' . e($fleet) . '">' . e(['rental' => 'Rental', 'taxi' => 'Taxi', 'vip' => 'VIP'][$fleet]) . ' ' . e($v[$column]) . '</span> ';
        }
    }
    return $out === '' ? '<span class="badge off">Not shown</span>' : $out;
};
$price = static fn (array $v): string => (float) $v['price_twoday'] > 0 || (float) $v['price_day'] > 0
    ? 'US$' . e(vehicle_price($v['price_twoday'])) . ' / US$' . e(vehicle_price($v['price_day']))
    : '<span class="muted">—</span>';
?>
<section class="card">
    <div class="card-head">
        <h1>Vehicles</h1>
        <a class="button" href="/admin/vehicles/new<?= $tab !== 'all' ? '?fleet=' . e($tab) : '' ?>">Add a vehicle</a>
    </div>
    <nav class="tabs">
<?php foreach (FLEETS as $key => [, $label]) { ?>
        <a href="/admin/vehicles?fleet=<?= e($key) ?>" class="<?= $tab === $key ? 'current' : '' ?>"><?= e($label) ?> <span class="count"><?= e($counts[$key]) ?></span></a>
<?php } ?>
        <a href="/admin/vehicles?fleet=all" class="<?= $tab === 'all' ? 'current' : '' ?>">All vehicles <span class="count"><?= e(count($all)) ?></span></a>
    </nav>

<?php if ($tab === 'all') { ?>
    <p class="muted">Every vehicle, and the fleets it is in (with its place in each). A vehicle in no fleet is shown nowhere on the site. Click a name to edit it.</p>
    <table data-sort-table="vehicles">
        <thead><tr>
            <th></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="1">Vehicle</button></th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="2">Category</button></th>
            <th>Fleets</th>
            <th aria-sort="none"><button type="button" class="th-sort" data-col="4" data-type="number">Per day / single day</button></th>
        </tr></thead>
        <tbody>
<?php foreach ($all as $v) { ?>
            <tr class="<?= $v['rental_position'] === null && $v['taxi_position'] === null && $v['vip_position'] === null ? 'is-off' : '' ?>">
                <td><img class="thumb" src="<?= e(vehicle_image_url($v)) ?>" alt=""></td>
                <td><a href="/admin/vehicles/<?= e($v['id']) ?>"><?= e($v['vehicle']) ?></a><br><span class="muted"><?= e($v['people']) ?> seats · <?= $v['4wd'] ? '4wd' : '2wd' ?> · <?= $v['manual'] ? 'auto/manual' : 'automatic' ?></span></td>
                <td><?= e(VEHICLE_CATEGORIES[$v['type']][0] ?? ucfirst((string) $v['type'])) ?></td>
                <td><?= $fleetBadges($v) ?></td>
                <td data-sort-value="<?= e((float) $v['price_twoday']) ?>"><?= $price($v) ?></td>
            </tr>
<?php } ?>
        </tbody>
    </table>
<?php } else { ?>
<?php
    $intro = [
        'rental' => 'The rental fleet on the home page ("Our Rental Fleet"), in this order. The filter tabs above it come from each vehicle\'s category. Prices are only what the page shows: bookings and live prices are in HQ Rentals.',
        'taxi' => 'The taxi fleet on the Taxi page ("Our Taxi Fleet"), in this order.',
        'vip' => 'The VIP fleet on the V.I.P. page ("Our VIP Fleet"), in this order.',
    ][$tab];
?>
    <p class="muted"><?= e($intro) ?> Drag ⠿ to reorder (or focus it and use the arrow keys); it saves by itself.</p>
<?php if ($tab === 'rental' && count($fleet) > 1) { ?>
    <form method="post" action="/admin/fleets/rental/sort-by-price" class="inline toolbar-form" data-confirm="Reorder the rental fleet by price, lowest first? This replaces the current order.">
        <?= csrf_field() ?><button type="submit" class="secondary small">Order by price, lowest first</button>
    </form>
<?php } ?>
    <form method="post" action="/admin/fleets/<?= e($tab) ?>/order" id="order-form" hidden><?= csrf_field() ?></form>
<?php if ($fleet === []) { ?>
    <p class="muted">No vehicles in this fleet yet: the section is hidden on the site until you add one.</p>
<?php } else { ?>
    <ol class="sort-list" data-sortable data-order-form="order-form">
<?php foreach ($fleet as $v) { ?>
        <li data-id="<?= e($v['id']) ?>">
            <button type="button" class="drag-handle" aria-label="Move <?= e($v['vehicle']) ?> (drag, or use the arrow keys)" title="Drag to reorder"><span aria-hidden="true">⠿</span></button>
            <span class="pos"><?= e($v[FLEETS[$tab][0]]) ?></span>
            <img class="thumb" src="<?= e(vehicle_image_url($v)) ?>" alt="" draggable="false">
            <span class="grow">
                <a href="/admin/vehicles/<?= e($v['id']) ?>"><?= e($v['vehicle']) ?></a><br>
                <span class="muted"><?php if ($tab === 'rental') { ?><?= e(VEHICLE_CATEGORIES[$v['type']][0] ?? ucfirst((string) $v['type'])) ?> · US$<?= e(vehicle_price($v['price_twoday'])) ?> per day · US$<?= e(vehicle_price($v['price_day'])) ?> single day<?php } else { ?><?= e($v['people']) ?> seats<?php } ?></span>
            </span>
            <form method="post" action="/admin/fleets/<?= e($tab) ?>/<?= e($v['id']) ?>/remove" class="inline">
                <?= csrf_field() ?><button type="submit" class="secondary small" title="Take it off this fleet (the vehicle is kept)">Take off</button>
            </form>
        </li>
<?php } ?>
    </ol>
<?php } ?>
<?php if ($others !== []) { ?>
    <form method="post" action="/admin/fleets/<?= e($tab) ?>/add" class="inline add-row">
        <?= csrf_field() ?>
        <label class="inline-label" for="add-vehicle">Add to this fleet</label>
        <select name="vehicle_id" id="add-vehicle" required>
            <option value="">Choose a vehicle…</option>
<?php foreach ($others as $v) { ?>
            <option value="<?= e($v['id']) ?>"><?= e($v['vehicle']) ?></option>
<?php } ?>
        </select>
        <button type="submit" class="small">Add at the end</button>
    </form>
<?php } ?>
<?php } ?>
</section>
