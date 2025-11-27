<?php

namespace App\Models;

use App\Core\Database;

class AirQuality {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        $sql = "INSERT INTO air_quality_records 
                (location_id, aqi, pm25, pm10, o3, no2, so2, co, temperature, humidity, status, api_source, recorded_at) 
                VALUES (:location_id, :aqi, :pm25, :pm10, :o3, :no2, :so2, :co, :temperature, :humidity, :status, :api_source, NOW())";
        
        $params = [
            'location_id' => $data['location_id'],
            'aqi' => $data['aqi'] ?? 0,
            'pm25' => $data['pm25'] ?? null,
            'pm10' => $data['pm10'] ?? null,
            'o3' => $data['o3'] ?? null,
            'no2' => $data['no2'] ?? null,
            'so2' => $data['so2'] ?? null,
            'co' => $data['co'] ?? null,
            'temperature' => $data['temperature'] ?? null,
            'humidity' => $data['humidity'] ?? null,
            'status' => $data['status'] ?? 'unknown',
            'api_source' => $data['api_source'] ?? 'manual'
        ];
        
        // Debug log
        logMessage("Creating air quality record with params: " . json_encode($params), 'DEBUG');
        
        $this->db->query($sql, $params);

        return $this->db->lastInsertId();
    }

    public function findById($id) {
        $sql = "SELECT aqr.*, l.name as location_name, l.building, l.floor 
                FROM air_quality_records aqr 
                JOIN locations l ON aqr.location_id = l.id 
                WHERE aqr.id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }

    public function getLatestByLocation($locationId) {
        $sql = "SELECT * FROM air_quality_records 
                WHERE location_id = :location_id 
                ORDER BY recorded_at DESC LIMIT 1";
        return $this->db->fetch($sql, ['location_id' => $locationId]);
    }

    public function getAll($filters = []) {
        $sql = "SELECT aqr.*, l.name as location_name, l.building, l.floor 
                FROM air_quality_records aqr 
                JOIN locations l ON aqr.location_id = l.id 
                WHERE 1=1";
        $params = [];

        if (isset($filters['location_id'])) {
            $sql .= " AND aqr.location_id = :location_id";
            $params['location_id'] = $filters['location_id'];
        }

        if (isset($filters['status'])) {
            $sql .= " AND aqr.status = :status";
            $params['status'] = $filters['status'];
        }

        if (isset($filters['date_from'])) {
            $sql .= " AND aqr.recorded_at >= :date_from";
            $params['date_from'] = $filters['date_from'];
        }

        if (isset($filters['date_to'])) {
            $sql .= " AND aqr.recorded_at <= :date_to";
            $params['date_to'] = $filters['date_to'];
        }

        $limit = $filters['limit'] ?? 100;
        $sql .= " ORDER BY aqr.recorded_at DESC LIMIT $limit";

        return $this->db->fetchAll($sql, $params);
    }

    public function getHistory($locationId, $hours = 24) {
        $sql = "SELECT * FROM air_quality_records 
                WHERE location_id = :location_id 
                AND recorded_at >= DATE_SUB(NOW(), INTERVAL :hours HOUR)
                ORDER BY recorded_at ASC";
        
        return $this->db->fetchAll($sql, [
            'location_id' => $locationId,
            'hours' => $hours
        ]);
    }

    public function getTimeSeriesData($locationId, $days = 7) {
        $sql = "SELECT 
                    DATE(recorded_at) as date,
                    AVG(aqi) as avg_aqi,
                    AVG(pm25) as avg_pm25,
                    AVG(pm10) as avg_pm10,
                    MAX(aqi) as max_aqi,
                    MIN(aqi) as min_aqi
                FROM air_quality_records 
                WHERE location_id = :location_id 
                AND recorded_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
                GROUP BY DATE(recorded_at)
                ORDER BY date ASC";
        
        return $this->db->fetchAll($sql, [
            'location_id' => $locationId,
            'days' => $days
        ]);
    }

    public function getStatusDistribution($days = 7) {
        $sql = "SELECT 
                    status,
                    COUNT(*) as count
                FROM air_quality_records 
                WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
                GROUP BY status 
                ORDER BY count DESC";
        
        return $this->db->fetchAll($sql, ['days' => $days]);
    }

    public function getLocationComparison() {
        $sql = "SELECT 
                    l.name as location_name,
                    AVG(aqr.aqi) as avg_aqi,
                    MAX(aqr.aqi) as max_aqi,
                    AVG(aqr.pm25) as avg_pm25
                FROM air_quality_records aqr
                JOIN locations l ON aqr.location_id = l.id
                WHERE aqr.recorded_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                GROUP BY l.id, l.name
                ORDER BY avg_aqi DESC";
        
        return $this->db->fetchAll($sql);
    }

    public function getHeatmapData() {
        $sql = "SELECT 
                    l.building,
                    l.floor,
                    AVG(aqr.pm25) as avg_pm25,
                    AVG(aqr.aqi) as avg_aqi
                FROM air_quality_records aqr
                JOIN locations l ON aqr.location_id = l.id
                WHERE aqr.recorded_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                AND l.building IS NOT NULL
                GROUP BY l.building, l.floor
                ORDER BY l.building, l.floor";
        
        return $this->db->fetchAll($sql);
    }

    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];

        $allowedFields = ['aqi', 'pm25', 'pm10', 'o3', 'no2', 'so2', 'co', 'temperature', 'humidity', 'status'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[$field] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE air_quality_records SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->execute($sql, $params) > 0;
    }

    public function delete($id) {
        $sql = "DELETE FROM air_quality_records WHERE id = :id";
        return $this->db->execute($sql, ['id' => $id]) > 0;
    }
}
