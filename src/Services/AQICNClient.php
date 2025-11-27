<?php

namespace App\Services;

class AQICNClient extends ApiClient {
    private $apiKey;
    private $baseUrl = 'https://api.waqi.info';

    public function __construct() {
        parent::__construct();
        $this->apiKey = AQICN_API_KEY;
        $this->cacheTtl = 1800; // 30 minutes
    }

    public function getAirQualityByCoordinates($lat, $lon) {
        if (empty($this->apiKey)) {
            throw new \Exception('AQICN API key not configured');
        }

        $cacheKey = "aqicn_coord_{$lat}_{$lon}";
        $url = "{$this->baseUrl}/feed/geo:{$lat};{$lon}/";
        
        try {
            $data = $this->get($url, ['token' => $this->apiKey], true, $cacheKey);
            
            if (isset($data['status']) && $data['status'] === 'ok') {
                return $this->normalizeData($data['data']);
            }
            
            throw new \Exception('AQICN API returned error: ' . ($data['message'] ?? 'Unknown error'));
        } catch (\Exception $e) {
            logMessage("AQICN API Error: " . $e->getMessage(), 'ERROR');
            return null;
        }
    }

    public function getAirQualityByCity($city) {
        if (empty($this->apiKey)) {
            throw new \Exception('AQICN API key not configured');
        }

        $cacheKey = "aqicn_city_" . md5($city);
        $url = "{$this->baseUrl}/feed/{$city}/";
        
        try {
            $data = $this->get($url, ['token' => $this->apiKey], true, $cacheKey);
            
            if (isset($data['status']) && $data['status'] === 'ok') {
                return $this->normalizeData($data['data']);
            }
            
            throw new \Exception('AQICN API returned error: ' . ($data['message'] ?? 'Unknown error'));
        } catch (\Exception $e) {
            logMessage("AQICN API Error: " . $e->getMessage(), 'ERROR');
            return null;
        }
    }

    private function normalizeData($data) {
        $iaqi = $data['iaqi'] ?? [];
        
        return [
            'aqi' => $data['aqi'] ?? 0,
            'pm25' => $iaqi['pm25']['v'] ?? null,
            'pm10' => $iaqi['pm10']['v'] ?? null,
            'o3' => $iaqi['o3']['v'] ?? null,
            'no2' => $iaqi['no2']['v'] ?? null,
            'so2' => $iaqi['so2']['v'] ?? null,
            'co' => $iaqi['co']['v'] ?? null,
            'temperature' => $iaqi['t']['v'] ?? null,
            'humidity' => $iaqi['h']['v'] ?? null,
            'status' => getAqiStatus($data['aqi'] ?? 0),
            'api_source' => 'aqicn',
            'city' => $data['city']['name'] ?? null,
            'time' => $data['time']['s'] ?? null
        ];
    }
}
