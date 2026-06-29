<?php

return [
    'bsVersion' => '5.x',
    'bsDependencyEnabled' => false,
    'adminEmail' => 'admin@rentflow.ug',
    'senderEmail' => 'noreply@rentflow.ug',
    'senderName' => 'RentFlow',
    'supportPhone' => '+256700000000',
    'supportWhatsApp' => 'https://wa.me/256700000000',
    'currency' => 'UGX',
    'countryCode' => '256',
    'africasTalking' => [
        'username' => getenv('AT_USERNAME') ?: 'sandbox',
        'apiKey' => getenv('AT_API_KEY') ?: '',
        'senderId' => 'RENTFLOW',
    ],
    'mtnMomo' => [
        'baseUrl' => 'https://proxy.momoapi.mtn.com',
        'apiKey' => getenv('MTN_API_KEY') ?: '',
        'userId' => getenv('MTN_USER_ID') ?: '',
        'subscriptionKey' => getenv('MTN_SUBSCRIPTION_KEY') ?: '',
        'callbackUrl' => getenv('MTN_CALLBACK_URL') ?: '',
    ],
    'airtelMoney' => [
        'baseUrl' => 'https://openapi.airtel.africa',
        'clientId' => getenv('AIRTEL_CLIENT_ID') ?: '',
        'clientSecret' => getenv('AIRTEL_CLIENT_SECRET') ?: '',
        'callbackUrl' => getenv('AIRTEL_CALLBACK_URL') ?: '',
    ],
    'subscriptionPlans' => [
        'basic' => ['max_units' => 5, 'price_ugx' => 50000, 'label' => 'Basic'],
        'standard' => ['max_units' => 20, 'price_ugx' => 120000, 'label' => 'Standard'],
        'pro' => ['max_units' => 50, 'price_ugx' => 250000, 'label' => 'Pro'],
        'agency' => ['max_units' => 9999, 'price_ugx' => 500000, 'label' => 'Agency'],
    ],
];
