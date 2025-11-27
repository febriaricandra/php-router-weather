<?php

namespace App\Models;

use App\Core\Database;

class Location {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        $sql = "INSERT INTO locations (name, description, latitude, longitude, building, floor, is_active, created_by) 
                VALUES (:name, :description, :latitude, :longitude, :building, :floor, :is_active, :created_by)";
        
        $this->db->query($sql, [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'building' => $data['building'] ?? null,
            'floor' => $data['floor'] ?? null,
            'is_active' => $data['is_active'] ?? 1,
            'created_by' => $data['created_by'] ?? null
        ]);

        return $this->db->lastInsertId();
    }

    public function findById($id) {
        $sql = "SELECT l.*, u.full_name as creator_name 
                FROM locations l 
                LEFT JOIN users u ON l.created_by = u.id 
                WHERE l.id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }

    public function getAll($filters = []) {
        $sql = "SELECT l.*, u.full_name as creator_name 
                FROM locations l 
                LEFT JOIN users u ON l.created_by = u.id 
                WHERE 1=1";
        $params = [];

        if (isset($filters['is_active'])) {
            $sql .= " AND l.is_active = :is_active";
            $params['is_active'] = $filters['is_active'];
        }

        if (isset($filters['building'])) {
            $sql .= " AND l.building = :building";
            $params['building'] = $filters['building'];
        }

        $sql .= " ORDER BY l.created_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    public function getActive() {
        return $this->getAll(['is_active' => 1]);
    }

    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];

        $allowedFields = ['name', 'description', 'latitude', 'longitude', 'building', 'floor', 'is_active'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[$field] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE locations SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->execute($sql, $params) > 0;
    }

    public function delete($id) {
        $sql = "DELETE FROM locations WHERE id = :id";
        return $this->db->execute($sql, ['id' => $id]) > 0;
    }

    public function getBuildings() {
        $sql = "SELECT DISTINCT building FROM locations WHERE building IS NOT NULL AND is_active = 1 ORDER BY building";
        $results = $this->db->fetchAll($sql);
        return array_column($results, 'building');
    }

    public function getLocationWithLatestAqi() {
        $sql = "SELECT l.*, 
                    (SELECT aqi FROM air_quality_records 
                     WHERE location_id = l.id 
                     ORDER BY recorded_at DESC LIMIT 1) as latest_aqi,
                    (SELECT status FROM air_quality_records 
                     WHERE location_id = l.id 
                     ORDER BY recorded_at DESC LIMIT 1) as latest_status,
                    (SELECT recorded_at FROM air_quality_records 
                     WHERE location_id = l.id 
                     ORDER BY recorded_at DESC LIMIT 1) as latest_recorded_at
                FROM locations l 
                WHERE l.is_active = 1 
                ORDER BY l.name";
        
        return $this->db->fetchAll($sql);
    }
}
