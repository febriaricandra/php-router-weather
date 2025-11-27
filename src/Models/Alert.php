<?php

namespace App\Models;

use App\Core\Database;

class Alert {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        $sql = "INSERT INTO alerts 
                (user_id, location_id, alert_type, threshold_value, is_active, notify_email, notify_push) 
                VALUES (:user_id, :location_id, :alert_type, :threshold_value, :is_active, :notify_email, :notify_push)";
        
        $this->db->query($sql, [
            'user_id' => $data['user_id'],
            'location_id' => $data['location_id'] ?? null,
            'alert_type' => $data['alert_type'],
            'threshold_value' => $data['threshold_value'] ?? null,
            'is_active' => $data['is_active'] ?? 1,
            'notify_email' => $data['notify_email'] ?? 1,
            'notify_push' => $data['notify_push'] ?? 1
        ]);

        return $this->db->lastInsertId();
    }

    public function findById($id) {
        $sql = "SELECT a.*, u.email, u.full_name, l.name as location_name 
                FROM alerts a 
                JOIN users u ON a.user_id = u.id 
                LEFT JOIN locations l ON a.location_id = l.id 
                WHERE a.id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }

    public function getByUser($userId) {
        $sql = "SELECT a.*, l.name as location_name 
                FROM alerts a 
                LEFT JOIN locations l ON a.location_id = l.id 
                WHERE a.user_id = :user_id 
                ORDER BY a.created_at DESC";
        return $this->db->fetchAll($sql, ['user_id' => $userId]);
    }

    public function getActiveAlerts() {
        $sql = "SELECT a.*, u.email, u.full_name, l.name as location_name 
                FROM alerts a 
                JOIN users u ON a.user_id = u.id 
                LEFT JOIN locations l ON a.location_id = l.id 
                WHERE a.is_active = 1";
        return $this->db->fetchAll($sql);
    }

    public function getTriggeredAlerts($airQualityData) {
        $triggeredAlerts = [];
        $activeAlerts = $this->getActiveAlerts();

        foreach ($activeAlerts as $alert) {
            $shouldTrigger = false;

            switch ($alert['alert_type']) {
                case 'aqi_threshold':
                    if ($airQualityData['aqi'] >= $alert['threshold_value']) {
                        $shouldTrigger = true;
                    }
                    break;

                case 'pm25_threshold':
                    if (isset($airQualityData['pm25']) && $airQualityData['pm25'] >= $alert['threshold_value']) {
                        $shouldTrigger = true;
                    }
                    break;

                case 'location_specific':
                    if ($alert['location_id'] == $airQualityData['location_id'] && 
                        $airQualityData['aqi'] >= $alert['threshold_value']) {
                        $shouldTrigger = true;
                    }
                    break;
            }

            if ($shouldTrigger) {
                $triggeredAlerts[] = $alert;
            }
        }

        return $triggeredAlerts;
    }

    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];

        $allowedFields = ['location_id', 'alert_type', 'threshold_value', 'is_active', 'notify_email', 'notify_push'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[$field] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE alerts SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->execute($sql, $params) > 0;
    }

    public function delete($id) {
        $sql = "DELETE FROM alerts WHERE id = :id";
        return $this->db->execute($sql, ['id' => $id]) > 0;
    }
}
