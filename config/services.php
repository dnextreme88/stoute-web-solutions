<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    #A
    'asana' => [    
        'client_id' => env('ASANA_CLIENT_ID'),  
        'client_secret' => env('ASANA_CLIENT_SECRET'),  
        'redirect' => env('ASANA_REDIRECT_URI') 
    ],
    #B
    #C
    'clickup' => [
        'client_id' => env('CLICKUP_CLIENT_ID'),
        'client_secret' => env('CLICKUP_SECRET'),
        'redirect' => env('CLICKUP_REDIRECT_URI')
    ],
    'cloudflare' => [
        'email' => env('CLOUDFLARE_EMAIL'),
        'key' => env('CLOUDFLARE_API_KEY'),
        'url' => env('CLOUDFLARE_BASE_URL', 'https://api.cloudflare.com/client/v4'),
    ],
    #D
    #E
    #F
    'facebook' => [    
        'client_id' => env('FACEBOOK_CLIENT_ID'),  
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),  
        'redirect' => env('FACEBOOK_REDIRECT_URI') 
    ],
    #G
    'google' => [    
        'client_id' => env('GOOGLE_CLIENT_ID'),  
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),  
        'redirect' => env('GOOGLE_REDIRECT_URI') 
    ],
    'gridpane' => [
        'key' => env('GRIDPANE_API_KEY'),
        'url' => env('GRIDPANE_BASE_URL', 'https://my.gridpane.com/oauth/api/v1'),
    ],
    #H
    'holidayApi' => [
        'key' => env('HOLIDAY_API_KEY'),
    ],
    #I
    #J
    #K
    #L
    #M
    'monday' => [    
        'client_id' => env('MONDAY_CLIENT_ID'),  
        'client_secret' => env('MONDAY_CLIENT_SECRET'),  
        'redirect' => env('MONDAY_REDIRECT_URI') 
    ],
    #N
    #O
    #P
    'perplexity' => [
        'key' => env('PERPLEXITY_API_KEY'),
        'url' => env('PERPLEXITY_BASE_URL', 'https://api.perplexity.ai'),
    ],
    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],
    #Q
    #R
    'resend' => [
        'key' => env('RESEND_KEY'),
    ],
    #S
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
    #T
    'todoist' => [    
        'client_id' => env('TODOIST_CLIENT_ID'),  
        'client_secret' => env('TODOIST_CLIENT_SECRET'),  
        'redirect' => env('TODOIST_REDIRECT_URI') 
    ],
    'trello' => [    
        'client_id' => env('TRELLO_CLIENT_ID'),  
        'client_secret' => env('TRELLO_CLIENT_SECRET'),  
        'redirect' => env('TRELLO_REDIRECT_URI') 
    ],
    #U
    #V
    #W
    'wpumbrella' => [
        'key' => env('WP_UMBRELLA_API_KEY'),
        'url' => env('WP_UMBRELLA_BASE_URL', 'https://public-api.wp-umbrella.com'),
    ],
    #X
    #Y
    #Z
];
