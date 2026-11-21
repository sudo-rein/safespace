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

    // Chatbot AI provider (any OpenAI-compatible API: Gemini, Groq, OpenRouter, OpenAI...)
    'ai' => [
        'key' => env('AI_API_KEY'),
        'base_url' => env('AI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta/openai'),
        'model' => env('AI_MODEL', 'gemini-3.5-flash-lite'),
        'timeout' => (int) env('AI_TIMEOUT', 12),
        // Optional path to a CA bundle (cacert.pem) if PHP has no certificates configured (common on XAMPP)
        'ca_bundle' => env('AI_CA_BUNDLE'),
        // Comma-separated backup models, tried in order if the main model is busy or fails
        'fallback_models' => env('AI_FALLBACK_MODELS'),
        // Optional: low / medium / high. Lower = faster replies on "thinking" models.
        'reasoning' => env('AI_REASONING'),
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

];
