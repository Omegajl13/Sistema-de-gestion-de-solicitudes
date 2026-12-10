<?php

return [
    'paths' => ['api/*'],                      
    'allowed_methods' => ['GET', 'POST'],
    'allowed_origins' => [env('APP_URL', 'http://127.0.0.1:8000')], 
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['Content-Type', 'X-Requested-With'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];