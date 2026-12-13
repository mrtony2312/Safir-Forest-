<?php

/**
 * Single source of truth for Google Merchant / Shopping market data.
 * Product identifiers (brand, GTIN, MPN, energy) live on the products table.
 * Never invent GTINs, MPNs, brands, prices, or promotions here.
 */
return [

    'market' => [
        'language' => 'ro',
        'country' => 'RO',
        'currency' => 'RON',
        'timezone' => 'Europe/Bucharest',
    ],

    /**
     * Never use the shop / reseller name as g:brand.
     */
    'forbidden_brands' => [
        'Boutique',
        'Rizzo',
        'Rizzo Christian',
        'Safir Forest',
        'SAFIR FOREST TRANS SRL',
        'Safir Forest Trans',
        'Generic',
        'heizbrikett.de',
        'PelletCasa',
        'Pellet Casa',
    ],

    /**
     * GTIN values known to belong to a DIFFERENT SKU / packaging.
     * Do not publish these on the catalogue offers currently sold.
     */
    'blocked_gtins' => [
        '8018459172355', // MCZ Stream Comfort Air 12 R (rear outlet), not UP!
        '5430000813013', // Ecopower 15 kg bag, not 65×15 kg pallet
    ],

    /**
     * GTINs confirmed on the exact sold packaging (carton / supplier invoice).
     * Empty until confirmed by a human — never invent entries.
     */
    'confirmed_gtins' => [
        // 'PRODUCT_SLUG' => 'GTIN',
    ],

    /**
     * Manufacturer MPNs confirmed for the exact sold SKU.
     * Empty until confirmed — e.g. MCZ Cute Air 8 UP! article 7122002 is NOT confirmed here yet.
     */
    'confirmed_mpns' => [
        // 'mcz-cute-air-8-up-stufa-a-pellet-compatta-uscita-superiore' => '7122002',
    ],

    /**
     * EU EPREL registration numbers confirmed for the exact stove model sold.
     * Used as g:certification for Romania (EU). Never invent codes.
     */
    'confirmed_eprel' => [
        'mcz-stream-comfort-air-12-up-soba-pe-peleti-otel-sau-piatra-naturala' => '1613144', // STREAM COMFORT AIR 12 UP! M2
        'mcz-cute-air-8-up-soba-pe-peleti-compacta-iesire-superioara' => '200782', // CUTE AIR 8 M1 (= UP)
        'mcz-doc-comfort-air-9-r-soba-pe-peleti-subtire-canalizabila-88-kw' => '1613148', // DOC COMFORT AIR 9 M2
        'mcz-ego-comfort-air-10-m3-soba-pe-peleti-otel-canalizabila' => '1613113', // EGO COMFORT AIR 10 M3 (eprel.ec.europa.eu/qr/1613113)
    ],

    /**
     * Primary image filenames containing these tokens usually carry shipping/promo overlays.
     * Prefer a clean gallery image when available.
     */
    'image_overlay_tokens' => [
        'mit-versand',
        'mit_versand',
        'kombo-mit-versand',
        'kombo_mit_versand',
        'deutschlandweit',
        'aktion',
        'angebot',
        'promo',
        'gratis',
        'free-shipping',
        'free_shipping',
    ],

    'feed' => [
        'title' => 'Safir Forest',
        'path' => 'feed/google-merchant.xml',
    ],

    /**
     * Categories published in their own feed (feed/{slug}.xml).
     * Their products are excluded from the main google-merchant.xml feed.
     */
    'category_feeds' => [
        'carbune-fara-fum' => [
            'title' => 'Safir Forest – Cărbune fără fum',
        ],
    ],

    /**
     * Source data: database/data/smokeless-coal.json (prices in GBP).
     * Rate = ECB reference EUR/RON ÷ EUR/GBP of 2026-12-11 (5.3491 ÷ 0.83505).
     */
    'smokeless_coal_import' => [
        'data_file' => 'smokeless-coal.json',
        'gbp_to_ron_rate' => 6.4057,
    ],

    'shipping' => [
        'country' => 'RO',
        'service' => 'Livrare gratuită în România',
        'price' => '0.00',
        'min_handling_time' => 1,
        'max_handling_time' => 3,
        'min_transit_time' => 2,
        'max_transit_time' => 3,
        'min_total_days' => 3,
        'max_total_days' => 6,
        'free' => true,
    ],

    'returns' => [
        'days' => 14,
        'refunds_only_defective' => false,
        'exchanges' => false,
        'customer_pays_return_shipping' => true,
        'applicable_country' => 'RO',
        'return_policy_category' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
        'return_method' => 'https://schema.org/ReturnByMail',
        'return_fees' => 'https://schema.org/ReturnFeesCustomerResponsibility',
    ],

    'google_product_category' => [
        // Home & Garden > Household Appliances > Climate Control > Heaters
        'stufe-a-pellet' => '2639',
        'sobe-pe-peleti' => '2639',
        // Home & Garden > Fireplace & Wood Stove Accessories > Firewood & Fuel
        'pellet-di-legno' => '625',
        'peleti-din-lemn' => '625',
        'legna-da-ardere' => '625',
        'lemn-de-foc' => '625',
        'bricchetti-di-legno' => '625',
        'brichete-din-lemn' => '625',
        'carbune-fara-fum' => '625',
        'default' => '625',
    ],

    /**
     * Manufacturer names matched from the product title (literal occurrence).
     * Longer names first. Not inventing — matching existing text only.
     */
    'known_brands' => [
        'La Nordica',
        'FIREFLIES',
        'Fireflies',
        'Ecopower',
        'Extraflame',
        'Edilkamin',
        'Palazzetti',
        'Pollmeier',
        'PiniKay',
        'SunFire',
        'Pfeifer',
        'Primex',
        'REKORD',
        'Rekord',
        'VERBA',
        'Verba',
        'Biber',
        'MCZ',
        'RUF',
        'EPH',
    ],

    'availability' => [
        'in_stock' => 'in_stock',
        'out_of_stock' => 'out_of_stock',
        'limited_availability' => 'limited_availability',
        'backorder' => 'backorder',
        'preorder' => 'preorder',
        'schema_in_stock' => 'https://schema.org/InStock',
        'schema_out_of_stock' => 'https://schema.org/OutOfStock',
        'schema_backorder' => 'https://schema.org/BackOrder',
        'schema_preorder' => 'https://schema.org/PreOrder',

        /**
         * Valid values for availability_override on the products table.
         * null = automatic (derived from the in_stock boolean).
         */
        'override_values' => [
            'limited_availability',
            'backorder',
            'preorder',
        ],
    ],

];
