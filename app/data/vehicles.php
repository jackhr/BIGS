<?php

declare(strict_types=1);

use Core\Db;

/*
 * Vehicles and the three fleets they are shown in: the rental fleet (home page, "Our Fleet"), the taxi fleet
 * (/taxi) and the VIP fleet (/vip). A vehicle is in a fleet when its <fleet>_position is set (1, 2, 3… in that
 * fleet's order); one vehicle can be in several. All of it is managed in the admin under Vehicles.
 * Bookings are taken by HQ Rentals, so the prices here are only what the home page shows: keep them in step with
 * the HQ portal.
 */

/** fleet => [position column, label]. */
const FLEETS = [
    'rental' => ['rental_position', 'Rental fleet (home page)'],
    'taxi' => ['taxi_position', 'Taxi fleet'],
    'vip' => ['vip_position', 'VIP fleet'],
];

/** Rental categories: the filter tabs above the rental fleet (type => tab label, select label). */
const VEHICLE_CATEGORIES = [
    'compact' => ['Compact', 'Compact Vehicles'],
    'midsize' => ['Mid Size', 'Mid Size Vehicles'],
    'jeep' => ['Jeep', 'Jeeps'],
    'truck' => ['Truck', 'Trucks'],
    'van' => ['Van', 'Vans'],
    'luxury' => ['Luxury', 'Luxury Vehicles'],
];

/** The vehicles in one fleet, in its order. */
function fleet_vehicles(string $fleet): array
{
    $column = FLEETS[$fleet][0];
    return Db::all("SELECT * FROM vehicles WHERE $column IS NOT NULL ORDER BY $column, id");
}

/** URL of a vehicle's photo (public/uploads/vehicles/700/<image>), or the logo when it has none. */
function vehicle_image_url(array $vehicle): string
{
    $image = (string) ($vehicle['image'] ?? '');
    return $image === '' ? asset('img/bigs-logo.png') : upload('vehicles/700/' . $image);
}

function vehicle_find(int $id): ?array
{
    return Db::one('SELECT * FROM vehicles WHERE id = ?', [$id]);
}

/** A price as the site shows it: 45 → "45", 45.5 → "45.50". */
function vehicle_price(mixed $price): string
{
    $price = round((float) $price, 2);
    return $price == floor($price) ? (string) (int) $price : number_format($price, 2, '.', '');
}

/** The vehicle a photo of the old site belonged to (images/vehicles/<slug>.jpg), for the old addresses. */
function vehicle_by_old_image(string $file): ?array
{
    if (!preg_match('~^([a-z0-9_-]+)\.jpg$~i', $file, $m)) {
        return null;
    }
    return Db::one('SELECT * FROM vehicles WHERE slug = ? AND image IS NOT NULL ORDER BY id LIMIT 1', [$m[1]]);
}
