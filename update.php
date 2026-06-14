<?php

if (!function_exists('safe_query')) {
    die('Access denied');
}

global $_database, $plugin;

require __DIR__ . '/install.php';
