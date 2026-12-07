<?php

// Vercel: filesystem read-only, SQLite harus di /tmp (writable per instance).
$source = __DIR__ . '/../database/database.sqlite';
$target = '/tmp/database.sqlite';

if (! is_file($target) && is_file($source)) {
    copy($source, $target);
}

require __DIR__ . '/../public/index.php';
