<?php

return [
    'access_token'  => env('MERCADOPAGO_ACCESS_TOKEN', ''),
    'public_key'    => env('MERCADOPAGO_PUBLIC_KEY', ''),
    'client_id'     => env('MERCADOPAGO_CLIENT_ID', ''),
    'client_secret' => env('MERCADOPAGO_CLIENT_SECRET', ''),
    'currency'      => env('MERCADOPAGO_CURRENCY', 'CLP'),
    'sandbox'       => env('MERCADOPAGO_SANDBOX', false),
];
