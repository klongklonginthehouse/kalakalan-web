<?php

return [

    // Material categories: key => [label, accent hex used in the UI]
    'categories' => [
        'paper' => ['label' => 'Paper & Cardboard',      'accent' => '#3F6B4F'],
        'plastic' => ['label' => 'Plastic',                'accent' => '#DE9A2E'],
        'metal' => ['label' => 'Metal',                  'accent' => '#B34B2A'],
        'glass' => ['label' => 'Glass',                  'accent' => '#3F6B4F'],
        'textile' => ['label' => 'Textiles & Clothing',    'accent' => '#DE9A2E'],
        'furniture' => ['label' => 'Furniture & Wood',       'accent' => '#B34B2A'],
        'electronics' => ['label' => 'Electronics',            'accent' => '#3F6B4F'],
        'books' => ['label' => 'Books & Stationery',     'accent' => '#DE9A2E'],
        'other' => ['label' => 'Other',                  'accent' => '#5B5346'],
    ],

    'conditions' => [
        'Like new',
        'Good',
        'Fair / worn',
        'For parts / scrap',
    ],

    'units' => [
        'kg' => 'kg',
        'pcs' => 'pcs',
        'sack' => 'sack(s)',
        'box' => 'box(es)',
    ],

    // How a listing is offered: a free donation or something with a price.
    'listing_types' => [
        'donation' => 'Donation (free)',
        'sale' => 'For sale',
    ],

    // Public registration only offers these; 'admin' is assigned manually (seeder/tinker).
    'roles' => [
        'resident' => 'Resident',
        'junk_shop' => 'Junk Shop',
        'school_ngo' => 'School / NGO',
    ],

];
