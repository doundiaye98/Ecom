<?php
/**
 * Configuration application — Native Vita
 */
return [
    'name' => 'Silhouette Vita',
    'url' => '', // ex: http://localhost/Ecom
    'timezone' => 'Africa/Dakar',
    'currency' => 'XOF',
    'currencies' => [
        'XOF' => ['label' => 'FCFA', 'symbol' => 'FCFA', 'rate' => 1, 'decimals' => 0, 'locale' => 'fr-FR'],
        'EUR' => ['label' => 'EUR', 'symbol' => '€', 'rate' => 655.957, 'decimals' => 2, 'locale' => 'fr-FR'],
        'USD' => ['label' => 'USD', 'symbol' => '$', 'rate' => 600, 'decimals' => 2, 'locale' => 'en-US'],
    ],
    'session_name' => 'PEV_SESSION',
    'session_lifetime' => 86400,
    'shipping_fee' => 2000,
    'free_shipping_from' => 50000,
    'default_admin' => [
        'username' => 'admin',
        'password' => 'NativeVita2026!',
    ],
];
