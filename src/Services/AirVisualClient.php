<?php

namespace App\Services;

class AirVisualClient extends ApiClient {
    private $apiKey;
    private $baseUrl = 'https://api.airvisual.com/v2';

    public function __construct() {
        parent::__construct();
        $this->apiKey = AIRVISUAL_API_KEY;
        $this->cacheTtl = 1800; // 30 minutes
    }

    public function getAirQualityByCoordinates($lat, $lon) {
        if (empty($this->apiKey)) {
            throw new \Exception('AirVisual API key not configured');
        }

        $cacheKey = "airvisual_coord_{$lat}_{$lon}";
        $url = "{$this->baseUrl}/nearest_city";
        
        $params = [
            'lat' => $lat,
            'lon' => $lon,
            'key' => $this->apiKey
        ];
        
        try {
            $data = $this->get($url, $params, true, $cacheKey);
            
            if (isset($data['status']) && $data['status'] === 'success') {
                return $this->normalizeData($data['data']);
            }
            
            throw new \Exception('AirVisual API returned error: ' . ($data['message'] ?? 'Unknown error'));
        } catch (\Exception $e) {
            logMessage("AirVisual API Error: " . $e->getMessage(), 'ERROR');
            return null;
        }
    }

    public function getAirQualityByCity($city, $state, $country) {
        if (empty($this->apiKey)) {
            throw new \Exception('AirVisual API key not configured');
        }

        $cacheKey = "airvisual_city_" . md5("$city-$state-$country");
        $url = "{$this->baseUrl}/city";
        
        $params = [
            'city' => $city,
            'state' => $state,
            'country' => $country,
            'key' => $this->apiKey
        ];
        
        try {
            $data = $this->get($url, $params, true, $cacheKey);
            
            if (isset($data['status']) && $data['status'] === 'success') {
                return $this->normalizeData($data['data']);
            }
            
            throw new \Exception('AirVisual API returned error: ' . ($data['message'] ?? 'Unknown error'));
        } catch (\Exception $e) {
            logMessage("AirVisual API Error: " . $e->getMessage(), 'ERROR');
            return null;
        }
    }

    private function normalizeData($data) {
        // Debug: Log raw API response structure
        logMessage("AirVisual raw data: " . json_encode($data), 'DEBUG');
        
        $current = $data['current'] ?? [];
        $pollution = $current['pollution'] ?? [];
        $weather = $current['weather'] ?? [];
        
        // Debug: Log pollution and weather data
        logMessage("Pollution data: " . json_encode($pollution), 'DEBUG');
        logMessage("Weather data: " . json_encode($weather), 'DEBUG');
        
        // AirVisual free tier doesn't provide individual pollutant concentrations
        // We need to estimate PM2.5 from AQI using EPA conversion formula
        $aqi = $pollution['aqius'] ?? 0;
        $pm25 = $this->estimatePM25FromAQI($aqi);
        $pm10 = $this->estimatePM10FromPM25($pm25);
        
        $normalized = [
            'aqi' => $aqi,
            'pm25' => $pm25,
            'pm10' => $pm10,
            'o3' => null, // Not available in free tier
            'no2' => null, // Not available in free tier
            'so2' => null, // Not available in free tier
            'co' => null, // Not available in free tier
            'temperature' => $weather['tp'] ?? null,
            'humidity' => $weather['hu'] ?? null,
            'status' => getAqiStatus($aqi),
            'api_source' => 'airvisual',
            'city' => $data['city'] ?? null,
            'time' => $pollution['ts'] ?? null
        ];
        
        logMessage("Normalized data: " . json_encode($normalized), 'DEBUG');
        
        return $normalized;
    }
    
    /**
     * Estimate PM2.5 concentration from AQI using EPA formula (reverse calculation)
     * AQI formula: I = [(I_high - I_low) / (C_high - C_low)] * (C - C_low) + I_low
     */
    private function estimatePM25FromAQI($aqi) {
        if ($aqi <= 50) {
            // Good (0-50 AQI = 0.0-12.0 µg/m³)
            return round(($aqi / 50) * 12.0, 2);
        } elseif ($aqi <= 100) {
            // Moderate (51-100 AQI = 12.1-35.4 µg/m³)
            return round(12.1 + (($aqi - 51) / 49) * (35.4 - 12.1), 2);
        } elseif ($aqi <= 150) {
            // Unhealthy for Sensitive Groups (101-150 AQI = 35.5-55.4 µg/m³)
            return round(35.5 + (($aqi - 101) / 49) * (55.4 - 35.5), 2);
        } elseif ($aqi <= 200) {
            // Unhealthy (151-200 AQI = 55.5-150.4 µg/m³)
            return round(55.5 + (($aqi - 151) / 49) * (150.4 - 55.5), 2);
        } elseif ($aqi <= 300) {
            // Very Unhealthy (201-300 AQI = 150.5-250.4 µg/m³)
            return round(150.5 + (($aqi - 201) / 99) * (250.4 - 150.5), 2);
        } else {
            // Hazardous (301+ AQI = 250.5+ µg/m³)
            return round(250.5 + (($aqi - 301) / 99) * (350.4 - 250.5), 2);
        }
    }
    
    /**
     * Estimate PM10 from PM2.5 (typically PM10 = PM2.5 * 1.5 to 2.0)
     */
    private function estimatePM10FromPM25($pm25) {
        if ($pm25 === null) return null;
        return round($pm25 * 1.7, 2); // Average ratio
    }
}
