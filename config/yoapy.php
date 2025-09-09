<?php

return [
    'base_url'   => env('YOAPY_BASE_URL', 'https://api.yoapy.com'),
    'key_id'     => env('YOAPY_KEY_ID', ''),
    'secret_hex' => env('YOAPY_SECRET_HEX', ''),
    'timeout'    => env('YOAPY_HTTP_TIMEOUT', 30),
];
