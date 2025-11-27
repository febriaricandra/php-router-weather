<?php

namespace App\Models;

use App\Core\Database;

class Notification {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        $sql = "INSERT INTO notifications 
                (user_id, title, message, type, status, air_quality_record_id, sent_at, error_message) 
                VALUES (:user_id, :title, :message, :type, :status, :air_quality_record_id, :sent_at, :error_message)";
        
        $this->db->query($sql, [
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'message' => $data['message'],
            'type' => $data['type'] ?? 'push',
            'status' => $data['status'] ?? 'pending',
            'air_quality_record_id' => $data['air_quality_record_id'] ?? null,
            'sent_at' => $data['sent_at'] ?? null,
            'error_message' => $data['error_message'] ?? null
        ]);

        return $this->db->lastInsertId();
    }

    public function findById($id) {
        $sql = "SELECT n.*, u.email, u.full_name 
                FROM notifications n 
                JOIN users u ON n.user_id = u.id 
                WHERE n.id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }

    public function getByUser($userId, $limit = 50) {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = :user_id 
                ORDER BY created_at DESC 
                LIMIT $limit";
        return $this->db->fetchAll($sql, ['user_id' => $userId]);
    }

    public function getAll($filters = []) {
        $sql = "SELECT n.*, u.email, u.full_name 
                FROM notifications n 
                JOIN users u ON n.user_id = u.id 
                WHERE 1=1";
        $params = [];

        if (isset($filters['status'])) {
            $sql .= " AND n.status = :status";
            $params['status'] = $filters['status'];
        }

        if (isset($filters['type'])) {
            $sql .= " AND n.type = :type";
            $params['type'] = $filters['type'];
        }

        $limit = $filters['limit'] ?? 100;
        $sql .= " ORDER BY n.created_at DESC LIMIT $limit";

        return $this->db->fetchAll($sql, $params);
    }

    public function markAsSent($id) {
        $sql = "UPDATE notifications 
                SET status = 'sent', sent_at = NOW() 
                WHERE id = :id";
        return $this->db->execute($sql, ['id' => $id]) > 0;
    }

    public function markAsFailed($id, $errorMessage = null) {
        $sql = "UPDATE notifications 
                SET status = 'failed', error_message = :error_message 
                WHERE id = :id";
        return $this->db->execute($sql, [
            'id' => $id,
            'error_message' => $errorMessage
        ]) > 0;
    }

    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];

        $allowedFields = ['status', 'sent_at', 'error_message'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[$field] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE notifications SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->execute($sql, $params) > 0;
    }

    public function delete($id) {
        $sql = "DELETE FROM notifications WHERE id = :id";
        return $this->db->execute($sql, ['id' => $id]) > 0;
    }

    public function getUnreadCount($userId) {
        $sql = "SELECT COUNT(*) as count 
                FROM notifications 
                WHERE user_id = :user_id 
                AND status = 'sent' 
                AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        $result = $this->db->fetch($sql, ['user_id' => $userId]);
        return $result['count'] ?? 0;
    }
}
