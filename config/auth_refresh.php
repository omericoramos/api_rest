<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Refresh Token Expiration Days
    |--------------------------------------------------------------------------
    |
    | This value determines the number of days a refresh token remains valid
    | before it is considered expired and eligible for pruning. You can adjust
    | this value based on your application's security requirements.
    |
    */

    'refresh_token_days' => env('REFRESH_TOKEN_DAYS', 14),
];
