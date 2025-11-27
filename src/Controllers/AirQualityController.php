<?php

namespace App\Controllers;

use App\Models\AirQuality;
use App\Models\Location;
use App\Services\NinjasClient;
use App\Services\NotificationService;
use App\Models\Alert;

class AirQualityController {
    private $airQualityModel;
    private $locationModel;
    private $alertModel;
    private $notificationService;

    public function __construct() {
        $this->airQualityModel = new AirQuality();
        $this->locationModel = new Location();
        $this->alertModel = new Alert();
        $this->notificationService = new NotificationService();
    }

    public function index() {
        requireAuth();
        
        $filters = [];
        if (isset($_GET['location_id'])) {
            $filters['location_id'] = $_GET['location_id'];
        }
        
        $records = $this->airQualityModel->getAll($filters);
        $locations = $this->locationModel->getActive();
        
        renderView('air-quality.index', [
            'title' => 'Air Quality Records',
            'records' => $records,
            'locations' => $locations
        ]);
    }

    public function show($id) {
        requireAuth();
        
        $record = $this->airQualityModel->findById($id);
        
        if (!$record) {
            setFlash('error', 'Record not found');
            redirect('air-quality');
        }
        
        renderView('air-quality.detail', [
            'title' => 'Air Quality Detail',
            'record' => $record
        ]);
    }

    public function byLocation($locationId) {
        requireAuth();
        
        $location = $this->locationModel->findById($locationId);
        
        if (!$location) {
            jsonResponse(['success' => false, 'message' => 'Location not found'], 404);
        }
        
        $records = $this->airQualityModel->getAll(['location_id' => $locationId]);
        
        jsonResponse([
            'success' => true,
            'location' => $location,
            'records' => $records
        ]);
    }

    public function fetchFromApi() {
        requireAuth();
        validateCsrf();

        $locationId = $_POST['location_id'] ?? null;

        if (!$locationId) {
            jsonResponse(['success' => false, 'message' => 'Location ID required'], 400);
        }

        $location = $this->locationModel->findById($locationId);
        
        if (!$location) {
            jsonResponse(['success' => false, 'message' => 'Location not found'], 404);
        }

        try {
            // Fetch from API Ninjas
            $client = new NinjasClient();
            $airQualityData = $client->getAirQualityByCoordinates(
                $location['latitude'],
                $location['longitude']
            );

            if (!$airQualityData) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Failed to fetch data from API Ninjas'
                ], 500);
            }

            // Save to database
            $airQualityData['location_id'] = $locationId;
            
            // Debug: Log data before saving
            logMessage("Data before save: " . json_encode($airQualityData), 'DEBUG');
            
            $recordId = $this->airQualityModel->create($airQualityData);
            
            // Debug: verify saved data
            $savedRecord = $this->airQualityModel->findById($recordId);
            logMessage("Data after save (from DB): " . json_encode($savedRecord), 'DEBUG');

            // Check for triggered alerts
            $triggeredAlerts = $this->alertModel->getTriggeredAlerts($airQualityData);

            // Send notifications for triggered alerts
            foreach ($triggeredAlerts as $alert) {
                $title = "Air Quality Alert!";
                $message = "AQI at {$location['name']} is {$airQualityData['aqi']} - " . 
                          getAqiLabel($airQualityData['status']);

                $notificationType = 'push';
                if ($alert['notify_email'] && $alert['notify_push']) {
                    $notificationType = 'both';
                } elseif ($alert['notify_email']) {
                    $notificationType = 'email';
                }

                $this->notificationService->send(
                    $alert['user_id'],
                    $title,
                    $message,
                    $notificationType,
                    $recordId
                );
            }

            // var_dump($airQualityData);
            jsonResponse([
                'success' => true,
                'message' => 'Air quality data fetched successfully',
                'data' => $airQualityData,
                'alerts_triggered' => count($triggeredAlerts)
            ]);

        } catch (\Exception $e) {
            logMessage("Air quality fetch error: " . $e, 'ERROR');
            jsonResponse([
                'success' => false,
                'message' => 'Error: ' . $e
            ], 500);
        }
    }

    public function history($locationId) {
        requireAuth();
        
        $hours = $_GET['hours'] ?? 24;
        $history = $this->airQualityModel->getHistory($locationId, $hours);
        
        jsonResponse([
            'success' => true,
            'data' => $history
        ]);
    }
}
