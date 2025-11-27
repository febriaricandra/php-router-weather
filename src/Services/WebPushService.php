<?php

namespace App\Services;

use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;
use App\Core\Database;

class WebPushService {
    private $webPush;
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        
        // Only initialize WebPush if VAPID keys are configured
        if (!empty(VAPID_PUBLIC_KEY) && !empty(VAPID_PRIVATE_KEY) && 
            VAPID_PUBLIC_KEY !== 'your_vapid_public_key' && 
            VAPID_PRIVATE_KEY !== 'your_vapid_private_key') {
            
            $auth = [
                'VAPID' => [
                    'subject' => VAPID_SUBJECT,
                    'publicKey' => VAPID_PUBLIC_KEY,
                    'privateKey' => VAPID_PRIVATE_KEY,
                ]
            ];

            try {
                $this->webPush = new WebPush($auth);
            } catch (\Exception $e) {
                logMessage("WebPush initialization failed: " . $e->getMessage(), 'WARNING');
                $this->webPush = null;
            }
        } else {
            logMessage("VAPID keys not configured, web push disabled", 'INFO');
            $this->webPush = null;
        }
    }

    public function subscribe($userId, $subscription) {
        // Check if subscription exists
        $sql = "SELECT id FROM push_subscriptions 
                WHERE user_id = :user_id AND endpoint = :endpoint";
        $existing = $this->db->fetch($sql, [
            'user_id' => $userId,
            'endpoint' => $subscription['endpoint']
        ]);

        if ($existing) {
            // Update existing subscription
            $sql = "UPDATE push_subscriptions 
                    SET p256dh_key = :p256dh, auth_token = :auth 
                    WHERE id = :id";
            $this->db->execute($sql, [
                'id' => $existing['id'],
                'p256dh' => $subscription['keys']['p256dh'],
                'auth' => $subscription['keys']['auth']
            ]);
        } else {
            // Create new subscription
            $sql = "INSERT INTO push_subscriptions (user_id, endpoint, p256dh_key, auth_token) 
                    VALUES (:user_id, :endpoint, :p256dh, :auth)";
            $this->db->execute($sql, [
                'user_id' => $userId,
                'endpoint' => $subscription['endpoint'],
                'p256dh' => $subscription['keys']['p256dh'],
                'auth' => $subscription['keys']['auth']
            ]);
        }

        return true;
    }

    public function unsubscribe($userId, $endpoint) {
        $sql = "DELETE FROM push_subscriptions 
                WHERE user_id = :user_id AND endpoint = :endpoint";
        return $this->db->execute($sql, [
            'user_id' => $userId,
            'endpoint' => $endpoint
        ]) > 0;
    }

    public function sendToUser($userId, $title, $message) {
        // Check if WebPush is available
        if ($this->webPush === null) {
            logMessage("WebPush not configured, skipping push notification", 'WARNING');
            return false;
        }

        // Get user subscriptions
        $sql = "SELECT * FROM push_subscriptions WHERE user_id = :user_id";
        $subscriptions = $this->db->fetchAll($sql, ['user_id' => $userId]);

        if (empty($subscriptions)) {
            logMessage("No push subscriptions found for user $userId", 'WARNING');
            return false;
        }

        $payload = json_encode([
            'title' => $title,
            'body' => $message,
            'icon' => base_url('assets/images/icon.png'),
            'badge' => base_url('assets/images/badge.png'),
            'url' => base_url('dashboard')
        ]);

        $success = false;

        foreach ($subscriptions as $sub) {
            try {
                $subscription = Subscription::create([
                    'endpoint' => $sub['endpoint'],
                    'keys' => [
                        'p256dh' => $sub['p256dh_key'],
                        'auth' => $sub['auth_token']
                    ]
                ]);

                $report = $this->webPush->sendOneNotification($subscription, $payload);

                if ($report->isSuccess()) {
                    $success = true;
                    logMessage("Push notification sent successfully to user $userId", 'INFO');
                } else {
                    logMessage("Push notification failed: " . $report->getReason(), 'ERROR');
                    
                    // If subscription is expired, remove it
                    if ($report->isSubscriptionExpired()) {
                        $this->unsubscribe($userId, $sub['endpoint']);
                    }
                }
            } catch (\Exception $e) {
                logMessage("Web push error: " . $e->getMessage(), 'ERROR');
            }
        }

        return $success;
    }

    public function sendToAll($title, $message) {
        $sql = "SELECT DISTINCT user_id FROM push_subscriptions";
        $users = $this->db->fetchAll($sql);

        $results = [];
        foreach ($users as $user) {
            $results[$user['user_id']] = $this->sendToUser($user['user_id'], $title, $message);
        }

        return $results;
    }

    public function getUserSubscriptions($userId) {
        $sql = "SELECT * FROM push_subscriptions WHERE user_id = :user_id";
        return $this->db->fetchAll($sql, ['user_id' => $userId]);
    }
}
