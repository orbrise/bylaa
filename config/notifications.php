<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Notification Channels
    |--------------------------------------------------------------------------
    |
    | Configure which notification channels are active. Only active channels
    | can be used when sending notifications.
    |
    */

    'channels' => [
        'email' => env('NOTIFICATION_CHANNEL_EMAIL_ACTIVE', true),
        'sms' => env('NOTIFICATION_CHANNEL_SMS_ACTIVE', false),
        'app' => env('NOTIFICATION_CHANNEL_APP_ACTIVE', false),
    ],

];
