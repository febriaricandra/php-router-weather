<?php

// Application Constants
define('APP_NAME', env('APP_NAME', 'Campus Air Quality Monitor'));
define('APP_URL', env('APP_URL', 'http://localhost/campus-air-quality/public'));
define('TIMEZONE', env('TIMEZONE', 'Asia/Jakarta'));

// Database Constants
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_NAME', env('DB_NAME', 'campus_air_quality'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));

// API Keys
define('AQICN_API_KEY', env('AQICN_API_KEY', ''));
define('AIRVISUAL_API_KEY', env('AIRVISUAL_API_KEY', ''));
define('NINJAS_API_KEY', env('NINJAS_API_KEY', ''));

// Google OAuth
define('GOOGLE_CLIENT_ID', env('GOOGLE_CLIENT_ID', ''));
define('GOOGLE_CLIENT_SECRET', env('GOOGLE_CLIENT_SECRET', ''));
define('GOOGLE_REDIRECT_URI', env('GOOGLE_REDIRECT_URI', ''));

// VAPID Keys
define('VAPID_PUBLIC_KEY', env('VAPID_PUBLIC_KEY', ''));
define('VAPID_PRIVATE_KEY', env('VAPID_PRIVATE_KEY', ''));
define('VAPID_SUBJECT', env('VAPID_SUBJECT', 'mailto:admin@campus.ac.id'));

// Email Settings
define('SMTP_HOST', env('SMTP_HOST', 'smtp.gmail.com'));
define('SMTP_PORT', env('SMTP_PORT', 587));
define('SMTP_USER', env('SMTP_USER', ''));
define('SMTP_PASS', env('SMTP_PASS', ''));
define('SMTP_FROM', env('SMTP_FROM', 'noreply@campus.ac.id'));
define('SMTP_FROM_NAME', env('SMTP_FROM_NAME', 'Campus Air Quality'));

// Cache Settings
define('CACHE_TTL', env('CACHE_TTL', 3600));

// Paths
define('BASE_PATH', dirname(__DIR__));
define('STORAGE_PATH', BASE_PATH . '/storage');
define('CACHE_PATH', STORAGE_PATH . '/cache');
define('LOGS_PATH', STORAGE_PATH . '/logs');

// Set timezone
date_default_timezone_set(TIMEZONE);

// AQI Thresholds
define('AQI_GOOD', 50);
define('AQI_MODERATE', 100);
define('AQI_UNHEALTHY_SENSITIVE', 150);
define('AQI_UNHEALTHY', 200);
define('AQI_VERY_UNHEALTHY', 300);
