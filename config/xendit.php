<?php

return [
    'secret_key' => env('XENDIT_SECRET_KEY'),
    'callback_token' => env('XENDIT_CALLBACK_TOKEN'),
    'success_redirect' => env('XENDIT_SUCCESS_REDIRECT', env('APP_URL').'/my-orders'),
    'api_base' => env('XENDIT_API_BASE', 'https://api.xendit.co'),
];
