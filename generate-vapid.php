#!/usr/bin/env php
<?php

/**
 * VAPID Keys Generator for Web Push Notifications
 * This script generates a new pair of VAPID keys (public and private)
 * 
 * Usage: php generate-vapid.php
 */

echo "🔐 Generating VAPID Keys for Web Push...\n\n";

// Check if web-push library is installed
$autoloadPath = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    echo "❌ Error: Composer dependencies not installed.\n";
    echo "   Please run: composer install\n\n";
    exit(1);
}

require_once $autoloadPath;

use Minishlink\WebPush\VAPID;

try {
    // Generate VAPID keys
    $keys = VAPID::createVapidKeys();
    
    echo "✅ VAPID Keys generated successfully!\n\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "📋 Copy these keys to your .env file:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "VAPID_PUBLIC_KEY=" . $keys['publicKey'] . "\n";
    echo "VAPID_PRIVATE_KEY=" . $keys['privateKey'] . "\n";
    echo "VAPID_SUBJECT=mailto:admin@campus.ac.id\n\n";
    
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "📝 Next steps:\n";
    echo "   1. Copy the keys above\n";
    echo "   2. Open .env file\n";
    echo "   3. Replace the VAPID_* values\n";
    echo "   4. Restart your web server\n\n";
    
    echo "💡 Note: Keep your private key secret! Never share it or commit it to Git.\n\n";
    
    // Optionally update .env file automatically
    echo "Would you like to automatically update .env file? (y/n): ";
    $handle = fopen("php://stdin", "r");
    $line = fgets($handle);
    
    if (trim($line) === 'y' || trim($line) === 'Y') {
        $envFile = __DIR__ . '/.env';
        
        if (!file_exists($envFile)) {
            echo "❌ .env file not found. Please create it first.\n";
            exit(1);
        }
        
        $envContent = file_get_contents($envFile);
        
        // Update VAPID keys
        $envContent = preg_replace(
            '/VAPID_PUBLIC_KEY=.*/',
            'VAPID_PUBLIC_KEY=' . $keys['publicKey'],
            $envContent
        );
        
        $envContent = preg_replace(
            '/VAPID_PRIVATE_KEY=.*/',
            'VAPID_PRIVATE_KEY=' . $keys['privateKey'],
            $envContent
        );
        
        file_put_contents($envFile, $envContent);
        
        echo "\n✅ .env file updated successfully!\n";
        echo "   Please restart your web server for changes to take effect.\n\n";
    } else {
        echo "\n⏭️  Skipped automatic update. Please update .env manually.\n\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error generating VAPID keys: " . $e->getMessage() . "\n\n";
    exit(1);
}
