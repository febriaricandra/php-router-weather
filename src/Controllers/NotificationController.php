<?php

namespace App\Controllers;

use App\Models\Notification;
use App\Services\WebPushService;

class NotificationController {
    private $notificationModel;
    private $webPushService;

    public function __construct() {
        $this->notificationModel = new Notification();
        $this->webPushService = new WebPushService();
    }

    public function index() {
        requireAuth();
        
        $notifications = $this->notificationModel->getByUser(userId(), 50);
        
        renderView('notifications.index', [
            'title' => 'Notifications',
            'notifications' => $notifications
        ]);
    }

    public function subscribe() {
        requireAuth();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['subscription'])) {
            jsonResponse(['success' => false, 'message' => 'Subscription data required'], 400);
        }

        try {
            $this->webPushService->subscribe(userId(), $input['subscription']);
            
            jsonResponse([
                'success' => true,
                'message' => 'Push notification subscription saved'
            ]);
        } catch (\Exception $e) {
            logMessage("Push subscription error: " . $e->getMessage(), 'ERROR');
            jsonResponse([
                'success' => false,
                'message' => 'Failed to save subscription'
            ], 500);
        }
    }

    public function unsubscribe() {
        requireAuth();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($input['endpoint'])) {
            jsonResponse(['success' => false, 'message' => 'Endpoint required'], 400);
        }

        try {
            $this->webPushService->unsubscribe(userId(), $input['endpoint']);
            
            jsonResponse([
                'success' => true,
                'message' => 'Unsubscribed successfully'
            ]);
        } catch (\Exception $e) {
            jsonResponse([
                'success' => false,
                'message' => 'Failed to unsubscribe'
            ], 500);
        }
    }
}
