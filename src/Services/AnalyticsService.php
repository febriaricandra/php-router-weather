<?php

namespace App\Services;

use App\Core\Database;

class AnalyticsService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Get overall air quality statistics
     */
    public function getOverallStats($days = 7)
    {
        $query = "
            SELECT 
                COUNT(*) as total_records,
                AVG(aqi) as avg_aqi,
                MAX(aqi) as max_aqi,
                MIN(aqi) as min_aqi,
                AVG(pm25) as avg_pm25,
                AVG(pm10) as avg_pm10,
                AVG(o3) as avg_o3,
                AVG(no2) as avg_no2,
                AVG(so2) as avg_so2,
                AVG(co) as avg_co
            FROM air_quality_records
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$days]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get air quality distribution by status
     */
    public function getStatusDistribution($days = 7)
    {
        $query = "
            SELECT 
                status,
                COUNT(*) as count,
                ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM air_quality_records WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY))), 2) as percentage
            FROM air_quality_records
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            GROUP BY status
            ORDER BY 
                FIELD(status, 'good', 'moderate', 'unhealthy_sensitive', 'unhealthy', 'very_unhealthy', 'hazardous')
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$days, $days]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get location-wise analytics
     */
    public function getLocationAnalytics($days = 7)
    {
        $query = "
            SELECT 
                l.id,
                l.name,
                l.building,
                COUNT(aqr.id) as total_records,
                AVG(aqr.aqi) as avg_aqi,
                MAX(aqr.aqi) as max_aqi,
                MIN(aqr.aqi) as min_aqi,
                AVG(aqr.pm25) as avg_pm25,
                SUM(CASE WHEN aqr.status IN ('unhealthy', 'very_unhealthy', 'hazardous') THEN 1 ELSE 0 END) as unhealthy_count
            FROM locations l
            LEFT JOIN air_quality_records aqr ON l.id = aqr.location_id
            WHERE aqr.recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            GROUP BY l.id, l.name, l.building
            ORDER BY avg_aqi DESC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$days]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get trend analysis (daily averages)
     */
    public function getTrendAnalysis($days = 7)
    {
        $query = "
            SELECT 
                DATE(recorded_at) as date,
                AVG(aqi) as avg_aqi,
                AVG(pm25) as avg_pm25,
                AVG(pm10) as avg_pm10,
                COUNT(*) as record_count
            FROM air_quality_records
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            GROUP BY DATE(recorded_at)
            ORDER BY date ASC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$days]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get peak hours analysis
     */
    public function getPeakHoursAnalysis($days = 7)
    {
        $query = "
            SELECT 
                HOUR(recorded_at) as hour,
                AVG(aqi) as avg_aqi,
                AVG(pm25) as avg_pm25,
                COUNT(*) as record_count
            FROM air_quality_records
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            GROUP BY HOUR(recorded_at)
            ORDER BY avg_aqi DESC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$days]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get pollutant correlation analysis
     */
    public function getPollutantCorrelation($days = 7)
    {
        $query = "
            SELECT 
                'PM2.5' as pollutant,
                AVG(pm25) as avg_value,
                MIN(pm25) as min_value,
                MAX(pm25) as max_value,
                STDDEV(pm25) as std_dev
            FROM air_quality_records
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY) AND pm25 IS NOT NULL
            
            UNION ALL
            
            SELECT 
                'PM10' as pollutant,
                AVG(pm10) as avg_value,
                MIN(pm10) as min_value,
                MAX(pm10) as max_value,
                STDDEV(pm10) as std_dev
            FROM air_quality_records
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY) AND pm10 IS NOT NULL
            
            UNION ALL
            
            SELECT 
                'O3' as pollutant,
                AVG(o3) as avg_value,
                MIN(o3) as min_value,
                MAX(o3) as max_value,
                STDDEV(o3) as std_dev
            FROM air_quality_records
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY) AND o3 IS NOT NULL
            
            UNION ALL
            
            SELECT 
                'NO2' as pollutant,
                AVG(no2) as avg_value,
                MIN(no2) as min_value,
                MAX(no2) as max_value,
                STDDEV(no2) as std_dev
            FROM air_quality_records
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY) AND no2 IS NOT NULL
            
            UNION ALL
            
            SELECT 
                'SO2' as pollutant,
                AVG(so2) as avg_value,
                MIN(so2) as min_value,
                MAX(so2) as max_value,
                STDDEV(so2) as std_dev
            FROM air_quality_records
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY) AND so2 IS NOT NULL
            
            UNION ALL
            
            SELECT 
                'CO' as pollutant,
                AVG(co) as avg_value,
                MIN(co) as min_value,
                MAX(co) as max_value,
                STDDEV(co) as std_dev
            FROM air_quality_records
            WHERE recorded_at >= DATE_SUB(NOW(), INTERVAL ? DAY) AND co IS NOT NULL
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute(array_fill(0, 6, $days));
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Generate recommendations based on analytics
     */
    public function generateRecommendations($days = 7)
    {
        $recommendations = [];
        
        // Get overall stats
        $stats = $this->getOverallStats($days);
        $locationAnalytics = $this->getLocationAnalytics($days);
        $peakHours = $this->getPeakHoursAnalysis($days);

        // Recommendation 1: Overall AQI
        if ($stats['avg_aqi'] > 100) {
            $recommendations[] = [
                'level' => 'danger',
                'title' => 'AQI Rata-rata Tinggi',
                'message' => sprintf('AQI rata-rata dalam %d hari terakhir adalah %.1f (Tidak Sehat). Pertimbangkan untuk meningkatkan ventilasi dan mengurangi aktivitas outdoor.', $days, $stats['avg_aqi']),
                'priority' => 1
            ];
        } elseif ($stats['avg_aqi'] > 50) {
            $recommendations[] = [
                'level' => 'warning',
                'title' => 'AQI Sedang',
                'message' => sprintf('AQI rata-rata adalah %.1f. Kondisi udara dapat diterima, namun beberapa kelompok sensitif perlu waspada.', $stats['avg_aqi']),
                'priority' => 2
            ];
        } else {
            $recommendations[] = [
                'level' => 'success',
                'title' => 'Kualitas Udara Baik',
                'message' => sprintf('AQI rata-rata adalah %.1f. Kondisi udara sangat baik untuk aktivitas.', $stats['avg_aqi']),
                'priority' => 3
            ];
        }

        // Recommendation 2: PM2.5
        if ($stats['avg_pm25'] > 35.4) {
            $recommendations[] = [
                'level' => 'danger',
                'title' => 'PM2.5 Tinggi',
                'message' => sprintf('PM2.5 rata-rata %.1f μg/m³ melebihi standar WHO (15 μg/m³). Gunakan air purifier dan batasi aktivitas outdoor.', $stats['avg_pm25']),
                'priority' => 1
            ];
        }

        // Recommendation 3: Worst location
        if (!empty($locationAnalytics)) {
            $worstLocation = $locationAnalytics[0];
            if ($worstLocation['avg_aqi'] > 100) {
                $recommendations[] = [
                    'level' => 'warning',
                    'title' => 'Lokasi Perlu Perhatian Khusus',
                    'message' => sprintf('Lokasi "%s" memiliki AQI rata-rata tertinggi (%.1f) dengan %d kali kondisi tidak sehat. Evaluasi sistem ventilasi di area ini.', 
                        $worstLocation['name'], 
                        $worstLocation['avg_aqi'],
                        $worstLocation['unhealthy_count']
                    ),
                    'priority' => 2
                ];
            }
        }

        // Recommendation 4: Peak hours
        if (!empty($peakHours)) {
            $peakHour = $peakHours[0];
            $recommendations[] = [
                'level' => 'info',
                'title' => 'Jam Puncak Polusi',
                'message' => sprintf('Polusi tertinggi terjadi sekitar pukul %02d:00 dengan AQI rata-rata %.1f. Hindari aktivitas berat pada jam tersebut.', 
                    $peakHour['hour'], 
                    $peakHour['avg_aqi']
                ),
                'priority' => 3
            ];
        }

        // Recommendation 5: Data monitoring
        if ($stats['total_records'] < $days * 5) {
            $recommendations[] = [
                'level' => 'warning',
                'title' => 'Data Monitoring Kurang',
                'message' => sprintf('Hanya ada %d record dalam %d hari terakhir. Tingkatkan frekuensi monitoring untuk analisis lebih akurat.', 
                    $stats['total_records'], 
                    $days
                ),
                'priority' => 2
            ];
        }

        // Sort by priority
        usort($recommendations, function($a, $b) {
            return $a['priority'] - $b['priority'];
        });

        return $recommendations;
    }

    /**
     * Export analytics data to CSV
     */
    public function exportToCSV($days = 7)
    {
        $data = [];
        
        // Header
        $data[] = ['Campus Air Quality Analytics Report'];
        $data[] = ['Generated at: ' . date('Y-m-d H:i:s')];
        $data[] = ['Period: Last ' . $days . ' days'];
        $data[] = [];

        // Overall Stats
        $stats = $this->getOverallStats($days);
        $data[] = ['=== OVERALL STATISTICS ==='];
        $data[] = ['Metric', 'Value'];
        $data[] = ['Total Records', $stats['total_records']];
        $data[] = ['Average AQI', round($stats['avg_aqi'], 2)];
        $data[] = ['Max AQI', round($stats['max_aqi'], 2)];
        $data[] = ['Min AQI', round($stats['min_aqi'], 2)];
        $data[] = ['Average PM2.5', round($stats['avg_pm25'], 2)];
        $data[] = ['Average PM10', round($stats['avg_pm10'], 2)];
        $data[] = ['Average O3', round($stats['avg_o3'], 2)];
        $data[] = ['Average NO2', round($stats['avg_no2'], 2)];
        $data[] = ['Average SO2', round($stats['avg_so2'], 2)];
        $data[] = ['Average CO', round($stats['avg_co'], 2)];
        $data[] = [];

        // Status Distribution
        $distribution = $this->getStatusDistribution($days);
        $data[] = ['=== STATUS DISTRIBUTION ==='];
        $data[] = ['Status', 'Count', 'Percentage'];
        foreach ($distribution as $row) {
            $data[] = [
                ucfirst(str_replace('_', ' ', $row['status'])),
                $row['count'],
                $row['percentage'] . '%'
            ];
        }
        $data[] = [];

        // Location Analytics
        $locations = $this->getLocationAnalytics($days);
        $data[] = ['=== LOCATION ANALYTICS ==='];
        $data[] = ['Location', 'Building', 'Avg AQI', 'Max AQI', 'Min AQI', 'Avg PM2.5', 'Unhealthy Count'];
        foreach ($locations as $loc) {
            $data[] = [
                $loc['name'],
                $loc['building'],
                round($loc['avg_aqi'], 2),
                round($loc['max_aqi'], 2),
                round($loc['min_aqi'], 2),
                round($loc['avg_pm25'], 2),
                $loc['unhealthy_count']
            ];
        }
        $data[] = [];

        // Trend Analysis
        $trends = $this->getTrendAnalysis($days);
        $data[] = ['=== DAILY TREND ==='];
        $data[] = ['Date', 'Avg AQI', 'Avg PM2.5', 'Avg PM10', 'Record Count'];
        foreach ($trends as $trend) {
            $data[] = [
                $trend['date'],
                round($trend['avg_aqi'], 2),
                round($trend['avg_pm25'], 2),
                round($trend['avg_pm10'], 2),
                $trend['record_count']
            ];
        }
        $data[] = [];

        // Recommendations
        $recommendations = $this->generateRecommendations($days);
        $data[] = ['=== RECOMMENDATIONS ==='];
        $data[] = ['Priority', 'Level', 'Title', 'Message'];
        foreach ($recommendations as $rec) {
            $data[] = [
                $rec['priority'],
                strtoupper($rec['level']),
                $rec['title'],
                $rec['message']
            ];
        }

        return $data;
    }

    /**
     * Get comparison between two periods
     */
    public function getComparison($currentDays = 7, $previousDays = 7)
    {
        // Current period
        $currentStats = $this->getOverallStats($currentDays);
        
        // Previous period
        $query = "
            SELECT 
                AVG(aqi) as avg_aqi,
                AVG(pm25) as avg_pm25,
                AVG(pm10) as avg_pm10
            FROM air_quality_records
            WHERE recorded_at BETWEEN DATE_SUB(NOW(), INTERVAL ? DAY) AND DATE_SUB(NOW(), INTERVAL ? DAY)
        ";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([$currentDays + $previousDays, $currentDays]);
        $previousStats = $stmt->fetch(\PDO::FETCH_ASSOC);

        $comparison = [];
        
        if ($previousStats && $previousStats['avg_aqi']) {
            $comparison['aqi_change'] = (($currentStats['avg_aqi'] - $previousStats['avg_aqi']) / $previousStats['avg_aqi']) * 100;
            $comparison['pm25_change'] = (($currentStats['avg_pm25'] - $previousStats['avg_pm25']) / $previousStats['avg_pm25']) * 100;
            $comparison['pm10_change'] = (($currentStats['avg_pm10'] - $previousStats['avg_pm10']) / $previousStats['avg_pm10']) * 100;
        } else {
            $comparison['aqi_change'] = 0;
            $comparison['pm25_change'] = 0;
            $comparison['pm10_change'] = 0;
        }

        return $comparison;
    }
}
