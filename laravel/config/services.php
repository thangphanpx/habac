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

    // Trợ lý trong trang quản trị: nhà cung cấp nào theo chuẩn Chat Completions của OpenAI cũng được.
    'assistant' => [
        'base_url' => env('ASSISTANT_BASE_URL', 'https://api.zpro.io.vn/v1'),
        'key' => env('ASSISTANT_API_KEY'),
        'model' => env('ASSISTANT_MODEL', 'gpt-6.2-sol'),
        'daily_limit' => (int) env('ASSISTANT_DAILY_LIMIT', 100),
        // Chỉ dùng khi dịch vụ chính ở trên lỗi hoặc quá tải.
        'backup' => [
            'base_url' => env('ASSISTANT_BACKUP_BASE_URL', 'https://platform.beeknoee.com/api/v1'),
            'key' => env('ASSISTANT_BACKUP_API_KEY'),
            'model' => env('ASSISTANT_BACKUP_MODEL', 'openai/gpt-6.2-sol'),
        ],
    ],

];
