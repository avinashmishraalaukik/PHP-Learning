<?php

return [
    'name'  => $_ENV['APP_NAME'] ?? 'PHP Auth System',
    'env'   => $_ENV['APP_ENV'] ?? 'local',
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN),
    'url'   => $_ENV['APP_URL'] ?? 'http://localhost/php_auth_system/public',
];
