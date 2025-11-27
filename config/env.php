<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Return environment variable helper function
function env($key, $default = null) {
    return $_ENV[$key] ?? $default;
}
