<?php

declare(strict_types=1);

/*
 * Structured data for search engines (schema.org JSON-LD, printed in <head> by app/partials/header.php on every page
 * except the 404). It describes the business so Google can show its name, phone numbers and place. Only facts the
 * site itself states belong here: keep it in step with the Contact page and the footer.
 *
 * A page can add to it by setting $schema before including the header:
 *   $schema = ['business' => [...more properties of the business], 'nodes' => [...more schema.org items]];
 * The home page adds its rental fleet (fleet_catalog_schema) and /faq its questions (faq_page_schema). Both come
 * from the database, so they follow every edit in the admin.
 *
 * Search engines only read it on production; staging and local pages say noindex.
 */

/** The business, with any extra properties from the page. @return array<string, mixed> */
function structured_data_business(array $extra = []): array
{
    $home = url('/');
    return [
        '@type' => 'AutoRental',
        '@id' => $home . '#business',
        'name' => 'Bigs Car Rental & Taxi Service',
        'alternateName' => 'Bigs Car Rental',
        'url' => $home,
        'logo' => url('/assets/img/bigs-logo.png'),
        'image' => url('/assets/img/bgs/AntiguaShirleyHeightsView-TSstock-iSP5064704Large.jpg'),
        'description' => 'Car rentals, taxis and VIP transfers in Antigua.',
        'email' => 'info@bigscarrental.com',
        'telephone' => '+1-268-562-4901',
        'foundingDate' => '2001',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'English Harbour',
            'addressCountry' => 'AG',
        ],
        'areaServed' => ['@type' => 'Country', 'name' => 'Antigua and Barbuda'],
        'contactPoint' => [
            ['@type' => 'ContactPoint', 'telephone' => '+1-268-562-4901', 'contactType' => 'customer service'],
            ['@type' => 'ContactPoint', 'telephone' => '+1-268-772-9900', 'contactType' => 'reservations'],
        ],
    ] + $extra;
}

/**
 * The rental fleet as the business's offer catalogue: each car with its seats, drive, transmission, photo and the
 * prices the home page shows (per day for two days or more, and for a single day).
 * @param list<array> $vehicles fleet_vehicles('rental') @return array<string, mixed> property for the business
 */
function fleet_catalog_schema(array $vehicles): array
{
    $offers = [];
    foreach ($vehicles as $vehicle) {
        $prices = [];
        foreach (['price_twoday' => 'Per day, 2 days or more', 'price_day' => 'Single day'] as $column => $name) {
            if ((float) $vehicle[$column] > 0) {
                $prices[] = [
                    '@type' => 'UnitPriceSpecification',
                    'name' => $name,
                    'price' => vehicle_price($vehicle[$column]),
                    'priceCurrency' => 'USD',
                    'unitCode' => 'DAY',
                ];
            }
        }
        $car = [
            '@type' => 'Car',
            'name' => (string) $vehicle['vehicle'],
            'image' => url(vehicle_image_url($vehicle)),
            'vehicleSeatingCapacity' => (int) $vehicle['people'],
            'vehicleTransmission' => $vehicle['manual'] ? 'Automatic or manual' : 'Automatic',
        ];
        if ($vehicle['4wd']) {   // two-wheel drive is not said: the site does not say which wheels
            $car['driveWheelConfiguration'] = 'https://schema.org/FourWheelDriveConfiguration';
        }
        if (isset(VEHICLE_CATEGORIES[$vehicle['type']])) {
            $car['category'] = VEHICLE_CATEGORIES[$vehicle['type']][0];
        }
        $offer = ['@type' => 'Offer', 'itemOffered' => $car, 'businessFunction' => 'http://purl.org/goodrelations/v1#LeaseOut'];
        if ($prices !== []) {
            $offer['priceSpecification'] = count($prices) === 1 ? $prices[0] : $prices;
        }
        $offers[] = $offer;
    }
    return ['hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'Rental fleet', 'itemListElement' => $offers]];
}

/** The FAQ page: every question with its answer (the cleaned text, as the page shows it). @param list<array> $faqs */
function faq_page_schema(array $faqs): array
{
    return [
        '@type' => 'FAQPage',
        '@id' => url('/faq') . '#faq',
        'mainEntity' => array_map(static fn (array $faq): array => [
            '@type' => 'Question',
            'name' => (string) $faq['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => rich_text_clean((string) $faq['answer'])],
        ], $faqs),
    ];
}

/**
 * The JSON-LD <script> block: the business, plus the page's additions. A data block, not a script: the browser never
 * runs it, so the CSP does not apply.
 * @param array{business?: array<string, mixed>, nodes?: list<array<string, mixed>>} $schema
 */
function structured_data_tag(array $schema = []): string
{
    $graph = [structured_data_business($schema['business'] ?? []), ...($schema['nodes'] ?? [])];
    $data = count($graph) === 1 ? ['@context' => 'https://schema.org'] + $graph[0] : ['@context' => 'https://schema.org', '@graph' => $graph];
    $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT);
    return '<script type="application/ld+json">' . "\n" . $json . "\n" . '</script>';
}
