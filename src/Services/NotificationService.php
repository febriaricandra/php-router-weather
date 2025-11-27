<?php

namespace App\Services;

use App\Models\Notification;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class NotificationService {
    private $notificationModel;
    private $webPushService;

    public function __construct() {
        $this->notificationModel = new Notification();
        
        // WebPushService will handle its own initialization
        try {
            $this->webPushService = new WebPushService();
        } catch (\Exception $e) {
            logMessage("WebPushService initialization failed: " . $e->getMessage(), 'WARNING');
            $this->webPushService = null;
        }
    }

    public function send($userId, $title, $message, $type = 'both', $airQualityRecordId = null) {
        // Create notification record
        $notificationId = $this->notificationModel->create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'status' => 'pending',
            'air_quality_record_id' => $airQualityRecordId
        ]);

        $success = false;

        try {
            switch ($type) {
                case 'email':
                    $success = $this->sendEmail($userId, $title, $message);
                    break;

                case 'push':
                    if ($this->webPushService) {
                        $success = $this->webPushService->sendToUser($userId, $title, $message);
                    } else {
                        logMessage("WebPush service not available", 'WARNING');
                        $success = false;
                    }
                    break;

                case 'both':
                    $emailSuccess = $this->sendEmail($userId, $title, $message);
                    $pushSuccess = false;
                    if ($this->webPushService) {
                        $pushSuccess = $this->webPushService->sendToUser($userId, $title, $message);
                    }
                    $success = $emailSuccess || $pushSuccess;
                    break;
            }

            if ($success) {
                $this->notificationModel->markAsSent($notificationId);
                logMessage("Notification sent successfully to user $userId", 'INFO');
            } else {
                $this->notificationModel->markAsFailed($notificationId, 'Failed to send notification');
                logMessage("Failed to send notification to user $userId", 'ERROR');
            }
        } catch (\Exception $e) {
            $this->notificationModel->markAsFailed($notificationId, $e->getMessage());
            logMessage("Notification error: " . $e->getMessage(), 'ERROR');
        }

        return $success;
    }

    private function sendEmail($userId, $title, $message) {
        if (empty(SMTP_USER) || empty(SMTP_PASS)) {
            logMessage("Email not configured, skipping email notification", 'WARNING');
            return false;
        }

        // Get user email
        $userModel = new \App\Models\User();
        $user = $userModel->findById($userId);
        
        if (!$user || empty($user['email'])) {
            return false;
        }

        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT;

            // Recipients
            $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
            $mail->addAddress($user['email'], $user['full_name']);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $title;
            $mail->Body = $this->getEmailTemplate($user, $title, $message);
            $mail->AltBody = strip_tags($message);

            $mail->send();
            return true;
        } catch (Exception $e) {
            logMessage("Email send failed: {$mail->ErrorInfo}", 'ERROR');
            return false;
        }
    }

    private function getEmailTemplate($user, $title, $message) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #007bff; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f8f9fa; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
                .button { background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>" . APP_NAME . "</h1>
                </div>
                <div class='content'>
                    <p>Hello " . htmlspecialchars($user['full_name']) . ",</p>
                    <h2>" . htmlspecialchars($title) . "</h2>
                    <p>" . nl2br(htmlspecialchars($message)) . "</p>
                    <a href='" . base_url('dashboard') . "' class='button'>View Dashboard</a>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . APP_NAME . ". All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>";
    }

    public function sendBulk($userIds, $title, $message, $type = 'push') {
        $results = [];
        
        foreach ($userIds as $userId) {
            $results[$userId] = $this->send($userId, $title, $message, $type);
        }
        
        return $results;
    }
}
