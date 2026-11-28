<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'whatsapp' => [
        'provider'    => env('WHATSAPP_PROVIDER', 'fonnte'),
        'token'       => env('WHATSAPP_TOKEN'),
        'phone_id'    => env('WHATSAPP_PHONE_ID'),
        'admin_phone' => preg_replace('/^08/', '628', preg_replace('/[^0-9]/', '', env('WHATSAPP_ADMIN_PHONE', '6288269026186'))),
    ],

    'bank' => [
        'name'           => env('BANK_NAME', 'Bank Jatim'),
        'account_number' => env('BANK_ACCOUNT_NUMBER', '0112837299'),
        'account_holder' => env('BANK_ACCOUNT_HOLDER', 'CV HARI DUA PUTRA'),
    ],

];
