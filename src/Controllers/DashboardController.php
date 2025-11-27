<?php

namespace App\Controllers;

use App\Models\Location;
use App\Models\AirQuality;
use App\Models\Alert;
use App\Models\Notification;

class DashboardController {
    private $locationModel;
    private $airQualityModel;
    private $alertModel;
    private $notificationModel;

    public function __construct() {
        $this->locationModel = new Location();
        $this->airQualityModel = new AirQuality();
        $this->alertModel = new Alert();
        $this->notificationModel = new Notification();
    }

    public function index() {
        requireAuth();

        // Get locations with latest AQI
        $locations = $this->locationModel->getLocationWithLatestAqi();

        // Get recent alerts
        $recentNotifications = $this->notificationModel->getByUser(userId(), 10);

        // Get statistics
        $stats = [
            'total_locations' => count($locations),
            'good_quality' => 0,
            'moderate_quality' => 0,
            'unhealthy_quality' => 0,
            'avg_aqi' => 0
        ];

        $totalAqi = 0;
        foreach ($locations as $location) {
            if ($location['latest_aqi']) {
                $totalAqi += $location['latest_aqi'];
                if ($location['latest_status'] == 'good') {
                    $stats['good_quality']++;
                } elseif ($location['latest_status'] == 'moderate') {
                    $stats['moderate_quality']++;
                } else {
                    $stats['unhealthy_quality']++;
                }
            }
        }

        if ($stats['total_locations'] > 0) {
            $stats['avg_aqi'] = round($totalAqi / $stats['total_locations']);
        }

        renderView('dashboard.index', [
            'title' => 'Dashboard - Campus Air Quality',
            'locations' => $locations,
            'stats' => $stats,
            'notifications' => $recentNotifications
        ]);
    }

    public function getTimeseriesData($locationId) {
        requireAuth();

        $days = $_GET['days'] ?? 7;
        $data = $this->airQualityModel->getTimeSeriesData($locationId, $days);

        jsonResponse([
            'success' => true,
            'data' => $data
        ]);
    }

    public function getComparisonData() {
        requireAuth();

        $data = $this->airQualityModel->getLocationComparison();

        jsonResponse([
            'success' => true,
            'data' => $data
        ]);
    }

    public function getDistributionData() {
        requireAuth();

        $days = $_GET['days'] ?? 7;
        $data = $this->airQualityModel->getStatusDistribution($days);

        jsonResponse([
            'success' => true,
            'data' => $data
        ]);
    }

    public function getHeatmapData() {
        requireAuth();

        $data = $this->airQualityModel->getHeatmapData();

        jsonResponse([
            'success' => true,
            'data' => $data
        ]);
    }
}
