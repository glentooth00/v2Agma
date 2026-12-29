<?php

header('Content-Type: application/json');

$status = opcache_get_status(false);

echo json_encode([
    'opcache_enabled' => $status['opcache_enabled'] ?? false,
    'cached_scripts' => $status['opcache_statistics']['num_cached_scripts'] ?? 0,
    'used_memory_mb' => round(($status['memory_usage']['used_memory'] ?? 0) / 1048576, 2),
    'free_memory_mb' => round(($status['memory_usage']['free_memory'] ?? 0) / 1048576, 2),
], JSON_PRETTY_PRINT);
