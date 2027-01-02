<?php

return [
    // Laravel database connection to use (MySQL/MariaDB). Null means the default one.
    'connection' => env('MEDCORE_DB_CONNECTION'),
    'upload_dir' => env('MEDCORE_UPLOAD_DIR', storage_path('app/medcore/uploads')),
    'proxy_dir' => env('MEDCORE_PROXY_DIR', storage_path('framework/cache/medcore-proxies')),
    // Laravel cache store for MedCore domain data; null uses cache.default.
    'cache_store' => env('MEDCORE_CACHE_STORE'),
    // PSR-6 cache backend for Doctrine metadata: filesystem, memory or a redis:// DSN.
    'doctrine_cache_dsn' => env('MEDCORE_DOCTRINE_CACHE_DSN', 'filesystem'),
    // Laravel cache store used for distributed locks; null uses cache.default.
    'lock_store' => env('MEDCORE_LOCK_STORE'),
];
