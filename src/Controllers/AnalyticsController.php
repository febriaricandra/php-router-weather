<?php

namespace App\Controllers;

use App\Core\Session;
use App\Services\AnalyticsService;

class AnalyticsController
{
    private $analyticsService;

    public function __construct()
    {
        $this->analyticsService = new AnalyticsService();
    }

    /**
     * Display analytics dashboard
     */
    public function index()
    {
        // Check if user is logged in
        if (!Session::isLoggedIn()) {
            redirect('auth/login');
        }

        $days = isset($_GET['days']) ? (int)$_GET['days'] : 7;

        // Get analytics data
        $data = [
            'pageTitle' => 'Analytics Dashboard',
            'days' => $days,
            'stats' => $this->analyticsService->getOverallStats($days),
            'statusDistribution' => $this->analyticsService->getStatusDistribution($days),
            'locationAnalytics' => $this->analyticsService->getLocationAnalytics($days),
            'trendAnalysis' => $this->analyticsService->getTrendAnalysis($days),
            'peakHours' => $this->analyticsService->getPeakHoursAnalysis($days),
            'pollutantCorrelation' => $this->analyticsService->getPollutantCorrelation($days),
            'recommendations' => $this->analyticsService->generateRecommendations($days),
            'comparison' => $this->analyticsService->getComparison($days, $days)
        ];

        renderView('analytics/index', $data);
    }

    /**
     * Export analytics to CSV
     */
    public function export()
    {
        // Check if user is logged in
        if (!Session::isLoggedIn()) {
            redirect('auth/login');
        }

        $days = isset($_GET['days']) ? (int)$_GET['days'] : 7;

        // Get CSV data
        $csvData = $this->analyticsService->exportToCSV($days);

        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="analytics_report_' . date('Y-m-d_His') . '.csv"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // Output CSV
        $output = fopen('php://output', 'w');
        
        // Add UTF-8 BOM for Excel compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        foreach ($csvData as $row) {
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }

    /**
     * Get analytics data as JSON (for AJAX)
     */
    public function getData()
    {
        // Check if user is logged in
        if (!Session::isLoggedIn()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }

        $days = isset($_GET['days']) ? (int)$_GET['days'] : 7;
        $type = isset($_GET['type']) ? $_GET['type'] : 'all';

        $response = [];

        switch ($type) {
            case 'stats':
                $response = $this->analyticsService->getOverallStats($days);
                break;
            case 'distribution':
                $response = $this->analyticsService->getStatusDistribution($days);
                break;
            case 'locations':
                $response = $this->analyticsService->getLocationAnalytics($days);
                break;
            case 'trends':
                $response = $this->analyticsService->getTrendAnalysis($days);
                break;
            case 'peak_hours':
                $response = $this->analyticsService->getPeakHoursAnalysis($days);
                break;
            case 'pollutants':
                $response = $this->analyticsService->getPollutantCorrelation($days);
                break;
            case 'recommendations':
                $response = $this->analyticsService->generateRecommendations($days);
                break;
            default:
                $response = [
                    'stats' => $this->analyticsService->getOverallStats($days),
                    'distribution' => $this->analyticsService->getStatusDistribution($days),
                    'recommendations' => $this->analyticsService->generateRecommendations($days)
                ];
        }

        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
}
