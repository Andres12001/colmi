<?php

return [
    'api_key'    => env('DEEPSEEK_API_KEY'),
    'ia_api_key' => env('DEEPSEEK_IA_KEY'),
    'api_url' => env('DEEPSEEK_API_URL', 'https://api.deepseek.com/v1/chat/completions'),
    'model' => env('DEEPSEEK_MODEL', 'deepseek-v4-flash'),
    'max_tokens' => env('DEEPSEEK_MAX_TOKENS', 1024),
];
