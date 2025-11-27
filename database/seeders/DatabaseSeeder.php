<?php

/**
 * Database Seeder for Campus Air Quality Monitoring System
 * Run this file to populate the database with initial data
 * 
 * Usage: php database/seeders/DatabaseSeeder.php
 */

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/env.php';
require_once __DIR__ . '/../../config/constants.php';
require_once __DIR__ . '/../../src/Helpers/functions.php';

use App\Core\Database;

class DatabaseSeeder {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function run() {
        echo "🌱 Starting database seeding...\n\n";
        
        $this->clearTables();
        $this->seedUsers();
        $this->seedLocations();
        $this->seedAirQualityRecords();
        $this->seedAlerts();
        $this->seedNotifications();
        
        echo "\n✅ Database seeding completed successfully!\n";
    }
    
    private function clearTables() {
        echo "🗑️  Clearing existing data...\n";
        
        $this->db->query("SET FOREIGN_KEY_CHECKS = 0");
        $this->db->query("TRUNCATE TABLE push_subscriptions");
        $this->db->query("TRUNCATE TABLE notifications");
        $this->db->query("TRUNCATE TABLE api_cache");
        $this->db->query("TRUNCATE TABLE alerts");
        $this->db->query("TRUNCATE TABLE air_quality_records");
        $this->db->query("TRUNCATE TABLE locations");
        $this->db->query("TRUNCATE TABLE users");
        $this->db->query("SET FOREIGN_KEY_CHECKS = 1");
        
        echo "   ✓ Tables cleared\n\n";
    }
    
    private function seedUsers() {
        echo "👥 Seeding users...\n";
        
        $users = [
            [
                'username' => 'admin',
                'email' => 'admin@campus.ac.id',
                'password' => 'password123',
                'full_name' => 'Administrator',
                'role' => 'admin'
            ],
            [
                'username' => 'staff1',
                'email' => 'staff1@campus.ac.id',
                'password' => 'password123',
                'full_name' => 'Staff Lingkungan',
                'role' => 'staff'
            ],
            [
                'username' => 'student1',
                'email' => 'student1@campus.ac.id',
                'password' => 'password123',
                'full_name' => 'Budi Santoso',
                'role' => 'student'
            ],
            [
                'username' => 'student2',
                'email' => 'student2@campus.ac.id',
                'password' => 'password123',
                'full_name' => 'Siti Nurhaliza',
                'role' => 'student'
            ],
            [
                'username' => 'student3',
                'email' => 'student3@campus.ac.id',
                'password' => 'password123',
                'full_name' => 'Ahmad Wijaya',
                'role' => 'student'
            ]
        ];
        
        foreach ($users as $user) {
            $hashedPassword = password_hash($user['password'], PASSWORD_DEFAULT);
            
            $this->db->query(
                "INSERT INTO users (username, email, password, full_name, role, is_active) 
                 VALUES (:username, :email, :password, :full_name, :role, TRUE)",
                [
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'password' => $hashedPassword,
                    'full_name' => $user['full_name'],
                    'role' => $user['role']
                ]
            );
            
            echo "   ✓ Created user: {$user['full_name']} ({$user['email']})\n";
        }
        
        echo "\n";
    }
    
    private function seedLocations() {
        echo "📍 Seeding locations...\n";
        
        $locations = [
            [
                'name' => 'Gedung A - Lantai 1',
                'description' => 'Ruang Kuliah Fakultas Teknik',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'building' => 'Gedung A',
                'floor' => 'Lantai 1'
            ],
            [
                'name' => 'Gedung A - Lantai 3',
                'description' => 'Laboratorium Komputer',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'building' => 'Gedung A',
                'floor' => 'Lantai 3'
            ],
            [
                'name' => 'Gedung B - Lantai 2',
                'description' => 'Perpustakaan Pusat',
                'latitude' => -6.2090,
                'longitude' => 106.8460,
                'building' => 'Gedung B',
                'floor' => 'Lantai 2'
            ],
            [
                'name' => 'Gedung C - Lantai 1',
                'description' => 'Kantin dan Food Court',
                'latitude' => -6.2085,
                'longitude' => 106.8450,
                'building' => 'Gedung C',
                'floor' => 'Lantai 1'
            ],
            [
                'name' => 'Gedung D - Lantai 4',
                'description' => 'Ruang Laboratorium Kimia',
                'latitude' => -6.2092,
                'longitude' => 106.8465,
                'building' => 'Gedung D',
                'floor' => 'Lantai 4'
            ],
            [
                'name' => 'Lapangan Olahraga',
                'description' => 'Area Outdoor untuk Olahraga',
                'latitude' => -6.2095,
                'longitude' => 106.8470,
                'building' => 'Outdoor',
                'floor' => 'Ground'
            ]
        ];
        
        foreach ($locations as $location) {
            $this->db->query(
                "INSERT INTO locations (name, description, latitude, longitude, building, floor, is_active, created_by) 
                 VALUES (:name, :description, :latitude, :longitude, :building, :floor, TRUE, 1)",
                $location
            );
            
            echo "   ✓ Created location: {$location['name']}\n";
        }
        
        echo "\n";
    }
    
    private function seedAirQualityRecords() {
        echo "🌬️  Seeding air quality records (last 7 days)...\n";
        
        $apiSources = ['aqicn', 'airvisual', 'ninjas'];
        $statuses = ['good', 'moderate', 'unhealthy_sensitive'];
        
        // Generate data for last 7 days
        for ($day = 0; $day <= 7; $day++) {
            $recordsForDay = 0;
            
            // Generate 4-6 records per day for different locations
            for ($locationId = 1; $locationId <= 6; $locationId++) {
                // Not all locations have data every day
                if ($day > 0 && $locationId > 4) continue;
                
                // Generate realistic AQI values
                $baseAqi = $day == 4 || $day == 5 ? rand(90, 145) : rand(35, 85);
                $aqi = $baseAqi + rand(-10, 10);
                
                // Calculate pollutant levels based on AQI
                $pm25 = $aqi * 0.3 + rand(-5, 5);
                $pm10 = $aqi * 0.5 + rand(-8, 8);
                $o3 = $aqi * 0.7 + rand(-10, 10);
                $no2 = $aqi * 0.25 + rand(-3, 3);
                $so2 = $aqi * 0.1 + rand(-2, 2);
                $co = $aqi * 0.015 + rand(0, 1) * 0.1;
                
                // Determine status based on AQI
                if ($aqi <= 50) {
                    $status = 'good';
                } elseif ($aqi <= 100) {
                    $status = 'moderate';
                } elseif ($aqi <= 150) {
                    $status = 'unhealthy_sensitive';
                } elseif ($aqi <= 200) {
                    $status = 'unhealthy';
                } else {
                    $status = 'very_unhealthy';
                }
                
                // Random temperature and humidity
                $temperature = 26 + rand(0, 8) + (rand(0, 9) / 10);
                $humidity = 55 + rand(0, 15) + (rand(0, 9) / 10);
                
                // Random API source
                $apiSource = $apiSources[array_rand($apiSources)];
                
                // Calculate recorded_at timestamp
                $recordedAt = date('Y-m-d H:i:s', strtotime("-{$day} days"));
                
                $this->db->query(
                    "INSERT INTO air_quality_records 
                     (location_id, aqi, pm25, pm10, o3, no2, so2, co, temperature, humidity, status, api_source, recorded_at) 
                     VALUES (:location_id, :aqi, :pm25, :pm10, :o3, :no2, :so2, :co, :temperature, :humidity, :status, :api_source, :recorded_at)",
                    [
                        'location_id' => $locationId,
                        'aqi' => $aqi,
                        'pm25' => round($pm25, 2),
                        'pm10' => round($pm10, 2),
                        'o3' => round($o3, 2),
                        'no2' => round($no2, 2),
                        'so2' => round($so2, 2),
                        'co' => round($co, 2),
                        'temperature' => round($temperature, 1),
                        'humidity' => round($humidity, 1),
                        'status' => $status,
                        'api_source' => $apiSource,
                        'recorded_at' => $recordedAt
                    ]
                );
                
                $recordsForDay++;
            }
            
            $daysAgo = $day == 0 ? 'Today' : ($day == 1 ? '1 day ago' : "{$day} days ago");
            echo "   ✓ Generated {$recordsForDay} records for {$daysAgo}\n";
        }
        
        echo "\n";
    }
    
    private function seedAlerts() {
        echo "🔔 Seeding alerts...\n";
        
        $alerts = [
            [
                'user_id' => 3,
                'location_id' => 1,
                'alert_type' => 'aqi_threshold',
                'threshold_value' => 100,
                'notify_email' => 1,
                'notify_push' => 1
            ],
            [
                'user_id' => 3,
                'location_id' => 2,
                'alert_type' => 'pm25_threshold',
                'threshold_value' => 35,
                'notify_email' => 0,
                'notify_push' => 1
            ],
            [
                'user_id' => 4,
                'location_id' => 3,
                'alert_type' => 'aqi_threshold',
                'threshold_value' => 80,
                'notify_email' => 1,
                'notify_push' => 1
            ],
            [
                'user_id' => 5,
                'location_id' => null,
                'alert_type' => 'aqi_threshold',
                'threshold_value' => 150,
                'notify_email' => 1,
                'notify_push' => 0
            ]
        ];
        
        foreach ($alerts as $alert) {
            $this->db->query(
                "INSERT INTO alerts (user_id, location_id, alert_type, threshold_value, is_active, notify_email, notify_push) 
                 VALUES (:user_id, :location_id, :alert_type, :threshold_value, TRUE, :notify_email, :notify_push)",
                [
                    'user_id' => $alert['user_id'],
                    'location_id' => $alert['location_id'],
                    'alert_type' => $alert['alert_type'],
                    'threshold_value' => $alert['threshold_value'],
                    'notify_email' => $alert['notify_email'],
                    'notify_push' => $alert['notify_push']
                ]
            );
            
            $location = $alert['location_id'] ? "Location #{$alert['location_id']}" : "All Locations";
            echo "   ✓ Created alert: {$alert['alert_type']} >= {$alert['threshold_value']} for {$location}\n";
        }
        
        echo "\n";
    }
    
    private function seedNotifications() {
        echo "📧 Seeding notifications...\n";
        
        $notifications = [
            [
                'user_id' => 3,
                'title' => 'AQI Tinggi Terdeteksi',
                'message' => 'Kualitas udara di Gedung A - Lantai 1 mencapai AQI 125 (Tidak Sehat untuk Kelompok Sensitif)',
                'type' => 'both',
                'status' => 'sent',
                'air_quality_record_id' => 22,
                'sent_at' => date('Y-m-d H:i:s', strtotime('-4 days'))
            ],
            [
                'user_id' => 4,
                'title' => 'Peringatan PM2.5',
                'message' => 'Kadar PM2.5 di Gedung B - Lantai 2 melebihi batas aman: 38.2 µg/m³',
                'type' => 'push',
                'status' => 'sent',
                'air_quality_record_id' => 23,
                'sent_at' => date('Y-m-d H:i:s', strtotime('-4 days'))
            ],
            [
                'user_id' => 3,
                'title' => 'Kualitas Udara Membaik',
                'message' => 'Kualitas udara di Gedung A - Lantai 1 kembali normal: AQI 55',
                'type' => 'push',
                'status' => 'sent',
                'air_quality_record_id' => 1,
                'sent_at' => date('Y-m-d H:i:s')
            ]
        ];
        
        foreach ($notifications as $notification) {
            $this->db->query(
                "INSERT INTO notifications (user_id, title, message, type, status, air_quality_record_id, created_at, sent_at) 
                 VALUES (:user_id, :title, :message, :type, :status, :air_quality_record_id, :created_at, :sent_at)",
                [
                    'user_id' => $notification['user_id'],
                    'title' => $notification['title'],
                    'message' => $notification['message'],
                    'type' => $notification['type'],
                    'status' => $notification['status'],
                    'air_quality_record_id' => $notification['air_quality_record_id'],
                    'created_at' => $notification['sent_at'],
                    'sent_at' => $notification['sent_at']
                ]
            );
            
            echo "   ✓ Created notification: {$notification['title']}\n";
        }
        
        echo "\n";
    }
}

// Run the seeder
try {
    $seeder = new DatabaseSeeder();
    $seeder->run();
    
    echo "\n📝 Login credentials:\n";
    echo "   Email: admin@campus.ac.id\n";
    echo "   Password: password123\n\n";
    
} catch (Exception $e) {
    echo "\n❌ Error: " . $e->getMessage() . "\n\n";
    exit(1);
}
