<?php

declare(strict_types=1);

use Core\Db;

/*
 * The page content edited in the admin (tables from database/migrations/0003_content.sql):
 *   faqs           the FAQ page; starred ones are also in "Things to Know" on the home page, in the same order
 *   page_texts     single texts by key (PAGE_TEXTS below)
 *   feature_boxes  the boxes under the home page intro
 *   antigua_links  the link list on the Antigua page
 * Rich texts are cleaned again when shown (app/data/rich_text.php), so the pages can print them as they are.
 */

/** key => [label in the admin, rich text?]. */
const PAGE_TEXTS = [
    'home_intro_heading' => ['Heading', false],
    'home_intro_subheading' => ['Subheading', false],
    'home_intro_body' => ['Text under the boxes', true],
    'antigua_body' => ['Text', true],
];

/** Icons for the feature boxes: public/assets/img/icon/<name>.png => [label, width, height]. */
const FEATURE_ICONS = [
    '81-dashboard' => ['Dashboard', 28, 28],
    '123-id-card' => ['ID card', 24, 17],
    '103-map' => ['Map', 26, 21],
    '192-credit-card' => ['Credit card', 28, 18],
    '172-pricetag' => ['Price tag', 28, 23],
    'people' => ['People', 20, 20],
    '4wd' => ['Wheel', 20, 20],
    'transmission' => ['Gear stick', 20, 20],
    'price' => ['Dollar sign', 20, 20],
];

/** One page text ('' when it has never been saved). Rich texts come back cleaned. */
function page_text(string $key): string
{
    $value = (string) (Db::value('SELECT value FROM page_texts WHERE `key` = ?', [$key]) ?? '');
    return (PAGE_TEXTS[$key][1] ?? false) ? rich_text_clean($value) : $value;
}

/** All FAQs in page order, or only the starred ones (the home page). */
function faqs(bool $starredOnly = false): array
{
    return Db::all('SELECT * FROM faqs' . ($starredOnly ? ' WHERE starred = 1' : '') . ' ORDER BY position, id');
}

function feature_boxes(): array
{
    return Db::all('SELECT * FROM feature_boxes ORDER BY position, id');
}

function antigua_links(): array
{
    return Db::all('SELECT * FROM antigua_links ORDER BY position, id');
}

/** <img> attributes for a feature box icon (src, width, height). @return array{0: string, 1: int, 2: int} */
function feature_icon(string $icon): array
{
    [, $w, $h] = FEATURE_ICONS[$icon] ?? FEATURE_ICONS['81-dashboard'];
    return [asset('img/icon/' . (isset(FEATURE_ICONS[$icon]) ? $icon : '81-dashboard') . '.png'), $w, $h];
}
