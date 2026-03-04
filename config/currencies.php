<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supported Currencies
    |--------------------------------------------------------------------------
    |
    | List of supported currencies with their codes and names.
    |
    */

    'currencies' => [
        [
            'code' => 'USD',
            'name' => 'US Dollar',
            'symbol' => '$',
        ],
        [
            'code' => 'GBP',
            'name' => 'British Pound',
            'symbol' => '£',
        ],
        [
            'code' => 'EUR',
            'name' => 'Euro',
            'symbol' => '€',
        ],
        [
            'code' => 'AED',
            'name' => 'UAE Dirham',
            'symbol' => 'د.إ',
        ],
        [
            'code' => 'SAR',
            'name' => 'Saudi Riyal',
            'symbol' => 'ر.س',
        ],
        [
            'code' => 'PKR',
            'name' => 'Pakistani Rupee',
            'symbol' => '₨',
        ],
        [
            'code' => 'INR',
            'name' => 'Indian Rupee',
            'symbol' => '₹',
        ],
        [
            'code' => 'CAD',
            'name' => 'Canadian Dollar',
            'symbol' => 'C$',
        ],
        [
            'code' => 'AUD',
            'name' => 'Australian Dollar',
            'symbol' => 'A$',
        ],
        [
            'code' => 'JPY',
            'name' => 'Japanese Yen',
            'symbol' => '¥',
        ],
        [
            'code' => 'CNY',
            'name' => 'Chinese Yuan',
            'symbol' => '¥',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Currency
    |--------------------------------------------------------------------------
    |
    | The default currency code to use when no currency is specified.
    |
    */

    'default' => 'PKR',

    /*
    |--------------------------------------------------------------------------
    | Exchange Rates (to PKR - 1 unit = X PKR)
    |--------------------------------------------------------------------------
    |
    | Used to convert package prices to default currency for display.
    | Admin default currency from settings is used; these rates are relative to PKR.
    | To support other bases, convert via PKR: rate_to_default = rate_pkr / rate_default_pkr.
    |
    */

    'exchange_rates_to_pkr' => [
        'USD' => 278,
        'GBP' => 355,
        'EUR' => 302,
        'AED' => 76,
        'SAR' => 74,
        'PKR' => 1,
        'INR' => 3.35,
        'CAD' => 205,
        'AUD' => 182,
        'JPY' => 1.85,
        'CNY' => 38.5,
    ],
];

