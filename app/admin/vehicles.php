<?php

declare(strict_types=1);

use Core\Audit;
use Core\Config;
use Core\Db;
use Core\Request;
use Core\Response;
use Core\UploadError;
use Core\Uploads;

/*
 * Vehicles and the three fleets (app/data/vehicles.php): the rental fleet on the home page, the taxi fleet on
 * /taxi and the VIP fleet on /vip. A vehicle is in a fleet when its <fleet>_position is set; a vehicle in no fleet
 * is shown nowhere. The Vehicles page has a tab per fleet (drag to reorder, add, take off) and a tab with every
 * vehicle; each vehicle's own page has its details, photo and fleet checkboxes. Every change renumbers the fleet
 * 1, 2, 3…, so there are never gaps or duplicates. New members of a fleet go to the end.
 */

const VEHICLE_NUMBERS = [
    // field => [label, min, max, whole number?]
    'price_twoday' => ['Price per day, 2 days or more (US$)', 0, 100000, false],
    'price_day' => ['Price for a single day (US$)', 0, 100000, false],
    'people' => ['Seats', 1, 99, true],
];

/** Labels for the audit log's "what changed" (column => label). */
const VEHICLE_LABELS = [
    'vehicle' => 'Name', 'type' => 'Category', 'price_twoday' => 'Price per day (2+ days)', 'price_day' => 'Price (single day)',
    'people' => 'Seats', '4wd' => '4WD', 'manual' => 'Manual available',
    'rental_position' => 'Rental fleet', 'taxi_position' => 'Taxi fleet', 'vip_position' => 'VIP fleet',
];
const VEHICLE_FLAGS = ['4wd', 'manual'];

/** The fleet named in the URL, or null. */
function admin_fleet_param(array $params): ?string
{
    $fleet = (string) ($params['fleet'] ?? '');
    return isset(FLEETS[$fleet]) ? $fleet : null;
}

function admin_vehicles(Request $request): Response
{
    $tab = $request->query('fleet');
    if (!isset(FLEETS[$tab]) && $tab !== 'all') {
        $tab = 'rental';
    }
    $all = Db::all('SELECT * FROM vehicles ORDER BY vehicle, id');
    $data = ['tab' => $tab, 'all' => $all, 'counts' => []];
    foreach (FLEETS as $fleet => [$column]) {
        $data['counts'][$fleet] = count(array_filter($all, static fn (array $v): bool => $v[$column] !== null));
    }
    if ($tab !== 'all') {
        $column = FLEETS[$tab][0];
        $data['fleet'] = fleet_vehicles($tab);
        $data['others'] = array_values(array_filter($all, static fn (array $v): bool => $v[$column] === null));
    }
    return admin_render('vehicles/index', $data, 'Vehicles');
}

// ---------------------------------------------------------------------------------------------------------
// Fleets

/** A fleet in order: [id => name]. @return array<int, string> */
function admin_fleet_lineup(string $fleet): array
{
    return array_column(fleet_vehicles($fleet), 'vehicle', 'id');
}

/** Numbers the fleet 1, 2, 3… (keeping its order, or in $order when given: a list of ids). @param ?list<int> $order */
function admin_fleet_renumber(string $fleet, ?array $order = null): void
{
    admin_renumber('vehicles', FLEETS[$fleet][0], $order ?? array_map('intval', array_keys(admin_fleet_lineup($fleet))));
}

/** Records a change in a fleet's lineup in the audit log. @param array<int, string> $before */
function admin_fleet_logged(string $fleet, array $before, int $id): void
{
    $after = admin_fleet_lineup($fleet);
    if ($after !== $before) {
        Audit::log('fleet_changed', 'vehicle', $id, ['fleet' => $fleet, 'changes' => [FLEETS[$fleet][1] => [
            admin_names(array_values($before)), admin_names(array_values($after)),
        ]]]);
    }
}

function admin_fleet_back(string $fleet, string $message = '', string $type = 'ok'): Response
{
    return admin_back('/admin/vehicles?fleet=' . $fleet, $message, $type);
}

/** New order from dragging: order[] = vehicle ids, top first. */
function admin_fleet_order(Request $request, array $params): Response
{
    $fleet = admin_fleet_param($params);
    if ($fleet === null) {
        return admin_back('/admin/vehicles');
    }
    $before = admin_fleet_lineup($fleet);
    $order = admin_posted_order($request, array_map('intval', array_keys($before)));
    Db::transaction(static fn () => admin_fleet_renumber($fleet, $order));
    admin_fleet_logged($fleet, $before, $order[0] ?? 0);
    return admin_fleet_back($fleet, 'Order saved.');
}

/** Orders the fleet by price, lowest first (as the old home page did: single-day price, then name). */
function admin_fleet_sort_by_price(Request $request, array $params): Response
{
    $fleet = admin_fleet_param($params);
    if ($fleet === null) {
        return admin_back('/admin/vehicles');
    }
    $column = FLEETS[$fleet][0];
    $before = admin_fleet_lineup($fleet);
    $order = array_map('intval', array_column(Db::all("SELECT id FROM vehicles WHERE $column IS NOT NULL ORDER BY price_day, vehicle, id"), 'id'));
    Db::transaction(static fn () => admin_fleet_renumber($fleet, $order));
    admin_fleet_logged($fleet, $before, $order[0] ?? 0);
    return admin_fleet_back($fleet, 'Ordered by price, lowest first.');
}

function admin_fleet_add(Request $request, array $params): Response
{
    $fleet = admin_fleet_param($params);
    $vehicle = vehicle_find((int) $request->input('vehicle_id'));
    if ($fleet === null || $vehicle === null) {
        return admin_back('/admin/vehicles?fleet=' . ($fleet ?? 'rental'), 'Choose a vehicle to add.', 'error');
    }
    $before = admin_fleet_lineup($fleet);
    if (!isset($before[(int) $vehicle['id']])) {
        Db::transaction(static fn () => admin_fleet_renumber($fleet, [...array_map('intval', array_keys($before)), (int) $vehicle['id']]));
        admin_fleet_logged($fleet, $before, (int) $vehicle['id']);
    }
    return admin_fleet_back($fleet, 'Added ' . $vehicle['vehicle'] . ' to the ' . strtolower(FLEETS[$fleet][1]) . '.');
}

function admin_fleet_remove(Request $request, array $params): Response
{
    $fleet = admin_fleet_param($params);
    $id = (int) $params['id'];
    if ($fleet === null) {
        return admin_back('/admin/vehicles');
    }
    $before = admin_fleet_lineup($fleet);
    if (!isset($before[$id])) {
        return admin_fleet_back($fleet);
    }
    $column = FLEETS[$fleet][0];
    Db::transaction(static function () use ($fleet, $column, $id): void {
        Db::exec("UPDATE vehicles SET $column = NULL WHERE id = ?", [$id]);
        admin_fleet_renumber($fleet);
    });
    admin_fleet_logged($fleet, $before, $id);
    return admin_fleet_back($fleet, 'Took ' . $before[$id] . ' off the ' . strtolower(FLEETS[$fleet][1]) . '.');
}

// ---------------------------------------------------------------------------------------------------------
// One vehicle

function admin_vehicle_new(Request $request): Response
{
    $blank = ['id' => null, 'vehicle' => '', 'type' => 'compact', 'price_twoday' => '', 'price_day' => '', 'people' => 5,
        '4wd' => 0, 'manual' => 0, 'image' => null, 'rental_position' => null, 'taxi_position' => null, 'vip_position' => null];
    $fleet = $request->query('fleet');
    if (isset(FLEETS[$fleet])) {
        $blank[FLEETS[$fleet][0]] = 0;   // ticked: arriving from that fleet's tab
    }
    return admin_render('vehicles/edit', ['vehicle' => $blank, 'categories' => admin_vehicle_categories()], 'New vehicle');
}

function admin_vehicle_edit(Request $request, array $params): Response
{
    $vehicle = vehicle_find((int) $params['id']);
    if ($vehicle === null) {
        return admin_back('/admin/vehicles?fleet=all', 'That vehicle no longer exists.', 'error');
    }
    return admin_render('vehicles/edit', ['vehicle' => $vehicle, 'categories' => admin_vehicle_categories((string) $vehicle['type'])], $vehicle['vehicle']);
}

/** Category choices: the filter tabs, plus any other category already in use (shown under "All" only). @return array<string, string> */
function admin_vehicle_categories(string $current = ''): array
{
    $choices = array_map(static fn (array $labels): string => $labels[0], VEHICLE_CATEGORIES);
    $used = array_column(Db::all('SELECT DISTINCT type FROM vehicles ORDER BY type'), 'type');
    foreach ([...$used, $current] as $type) {
        if ($type !== '' && !isset($choices[$type])) {
            $choices[$type] = ucfirst($type) . ' (no tab: under "All" only)';
        }
    }
    return $choices;
}

function admin_vehicle_create(Request $request): Response
{
    [$fields, $error] = admin_vehicle_fields($request);
    if ($error !== null) {
        return admin_back('/admin/vehicles/new', $error, 'error');
    }
    $fleets = admin_vehicle_fleets_ticked($request);
    $fields['slug'] = admin_vehicle_slug($fields['vehicle']);
    $fields['showing'] = 1;      // not used by this site (see 0001_baseline.sql)
    $fields['price_week'] = 0;   // not used by this site
    $id = Db::transaction(static function () use ($fields, $fleets): int {
        $columns = array_keys($fields);
        Db::exec(
            'INSERT INTO vehicles (`' . implode('`, `', $columns) . '`) VALUES (' . implode(', ', array_fill(0, count($columns), '?')) . ')',
            array_values($fields)
        );
        $id = Db::insertId();
        admin_vehicle_set_fleets($id, $fleets);
        return $id;
    });
    Audit::log('vehicle_added', 'vehicle', $id, ['name' => $fields['vehicle'], 'fleets' => implode(', ', $fleets) ?: 'none']);
    $photoError = admin_vehicle_save_photo($request, $id);
    return $photoError === null
        ? admin_back('/admin/vehicles/' . $id, 'Added ' . $fields['vehicle'] . '.')
        : admin_back('/admin/vehicles/' . $id, 'Added ' . $fields['vehicle'] . ', but the photo was not saved: ' . $photoError, 'error');
}

function admin_vehicle_update(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $before = vehicle_find($id);
    if ($before === null) {
        return admin_back('/admin/vehicles?fleet=all', 'That vehicle no longer exists.', 'error');
    }
    [$fields, $error] = admin_vehicle_fields($request);
    if ($error !== null) {
        return admin_back('/admin/vehicles/' . $id, $error, 'error');
    }
    $fleets = admin_vehicle_fleets_ticked($request);
    Db::transaction(static function () use ($fields, $fleets, $id): void {
        $set = implode(', ', array_map(static fn (string $c): string => "`$c` = ?", array_keys($fields)));
        Db::exec("UPDATE vehicles SET $set WHERE id = ?", [...array_values($fields), $id]);
        admin_vehicle_set_fleets($id, $fleets);
    });
    $after = vehicle_find($id) ?? $before;
    // Fleets show as "In (position n)" / "Not in" in the log.
    $place = static fn (array $v): array => array_map(static fn ($p) => $p === null ? 'Not in' : 'In (position ' . $p . ')',
        array_intersect_key($v, array_flip(['rental_position', 'taxi_position', 'vip_position'])));
    $changes = admin_changes([...$before, ...$place($before)], [...$after, ...$place($after)], VEHICLE_LABELS, VEHICLE_FLAGS);
    if ($changes !== []) {
        Audit::log('vehicle_updated', 'vehicle', $id, ['name' => $after['vehicle'], 'changes' => $changes]);
    }
    $photoError = admin_vehicle_save_photo($request, $id);
    return $photoError === null
        ? admin_back('/admin/vehicles/' . $id, 'Saved ' . $fields['vehicle'] . '.')
        : admin_back('/admin/vehicles/' . $id, 'The details were saved, but the photo was not: ' . $photoError, 'error');
}

function admin_vehicle_delete(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $vehicle = vehicle_find($id);
    if ($vehicle === null) {
        return admin_back('/admin/vehicles?fleet=all');
    }
    Db::transaction(static function () use ($id): void {
        Db::exec('DELETE FROM vehicles WHERE id = ?', [$id]);
        foreach (array_keys(FLEETS) as $fleet) {
            admin_fleet_renumber($fleet);
        }
    });
    $image = (string) ($vehicle['image'] ?? '');
    if ($image !== '' && Db::value('SELECT COUNT(*) FROM vehicles WHERE image = ?', [$image]) == 0) {
        Uploads::deleteImage(BASE_PATH . '/public/uploads/vehicles', $image, (array) Config::get('vehicle_photos.widths', [700]));
    }
    Audit::log('vehicle_deleted', 'vehicle', $id, ['name' => $vehicle['vehicle']]);
    return admin_back('/admin/vehicles?fleet=all', 'Deleted ' . $vehicle['vehicle'] . '.');
}

/**
 * Reads and checks the vehicle form. Returns [columns => values, null] or [null, message].
 * @return array{0: ?array<string, mixed>, 1: ?string}
 */
function admin_vehicle_fields(Request $request): array
{
    $name = $request->input('vehicle');
    $type = strtolower($request->input('type'));
    if ($name === '' || mb_strlen($name) > 30) {
        return [null, 'Please enter a name (up to 30 characters).'];
    }
    if (!preg_match('/^[a-z0-9 -]{1,20}$/', $type)) {
        return [null, 'Please choose a category.'];
    }
    $fields = ['vehicle' => $name, 'type' => $type];
    foreach (VEHICLE_NUMBERS as $field => [$label, $min, $max, $whole]) {
        $value = $request->input($field);
        if ($value === '' && !$whole) {
            $value = '0';   // a price left empty is not shown on the site
        }
        if (!is_numeric($value) || $value < $min || $value > $max || ($whole && (string) (int) $value !== ltrim($value, '+'))) {
            return [null, $label . ' must be a ' . ($whole ? 'whole ' : '') . 'number from ' . $min . ' to ' . $max . '.'];
        }
        $fields[$field] = $whole ? (int) $value : round((float) $value, 2);
    }
    foreach (VEHICLE_FLAGS as $flag) {
        $fields[$flag] = $request->input($flag) === '1' ? 1 : 0;
    }
    return [$fields, null];
}

/** The fleets ticked on the vehicle form. @return list<string> */
function admin_vehicle_fleets_ticked(Request $request): array
{
    return array_values(array_intersect(array_keys(FLEETS), $request->inputList('fleets')));
}

/** Puts a vehicle in exactly these fleets: new ones at the end, kept ones where they were, the rest taken off. @param list<string> $fleets */
function admin_vehicle_set_fleets(int $id, array $fleets): void
{
    foreach (FLEETS as $fleet => [$column]) {
        $in = Db::value("SELECT $column FROM vehicles WHERE id = ?", [$id]) !== null;
        $want = in_array($fleet, $fleets, true);
        if ($want && !$in) {
            $last = (int) Db::value("SELECT COALESCE(MAX($column), 0) FROM vehicles");
            Db::exec("UPDATE vehicles SET $column = ? WHERE id = ?", [$last + 1, $id]);
        } elseif (!$want && $in) {
            Db::exec("UPDATE vehicles SET $column = NULL WHERE id = ?", [$id]);
            admin_fleet_renumber($fleet);
        }
    }
}

/** Saves an uploaded photo (if one was chosen) as the vehicle's image. Returns null or an error message. */
function admin_vehicle_save_photo(Request $request, int $id): ?string
{
    $files = Uploads::files($request->files, 'photo');
    if ($files === []) {
        return null;
    }
    $settings = (array) Config::get('vehicle_photos');
    $dir = BASE_PATH . '/public/uploads/vehicles';
    try {
        $name = Uploads::saveImage($files[0], $dir, $settings['widths'], (int) $settings['max_bytes'], null, (string) ($settings['format'] ?? 'jpeg'));
    } catch (UploadError $e) {
        return $e->getMessage();
    }
    $old = (string) Db::value('SELECT image FROM vehicles WHERE id = ?', [$id]);
    Db::exec('UPDATE vehicles SET image = ? WHERE id = ?', [$name, $id]);
    // Two vehicles can share a photo (e.g. the same van in two fleets' records): only delete the old file if
    // nothing uses it.
    if ($old !== '' && Db::value('SELECT COUNT(*) FROM vehicles WHERE image = ?', [$old]) == 0) {
        Uploads::deleteImage($dir, $old, $settings['widths']);
    }
    Audit::log('vehicle_photo_changed', 'vehicle', $id, ['changes' => ['Photo' => [$old ?: '—', $name]]]);
    return null;
}

/** A unique slug for a new vehicle ("Toyota Yaris" → toyota_yaris). Kept for the old photo addresses. */
function admin_vehicle_slug(string $name): string
{
    $base = trim((string) preg_replace('/[^a-z0-9]+/', '_', strtolower($name)), '_') ?: 'vehicle';
    $slug = $base;
    for ($i = 2; Db::value('SELECT id FROM vehicles WHERE slug = ?', [$slug]) !== null; $i++) {
        $slug = $base . '_' . $i;
    }
    return $slug;
}
