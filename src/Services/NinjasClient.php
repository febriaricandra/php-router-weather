<?php

namespace App\Services;

class NinjasClient extends ApiClient {
    private $apiKey;
    private $baseUrl = 'https://api.api-ninjas.com/v1';

    public function __construct() {
        parent::__construct();
        $this->apiKey = NINJAS_API_KEY;
        $this->cacheTtl = 1800; // 30 minutes
    }

    public function getAirQualityByCoordinates($lat, $lon) {
        if (empty($this->apiKey)) {
            throw new \Exception('API Ninjas API key not configured');
        }

        $cacheKey = "ninjas_coord_{$lat}_{$lon}";
        $url = "{$this->baseUrl}/airquality";
        
        $params = [
            'lat' => $lat,
            'lon' => $lon
        ];

        $options = [
            'query' => $params,
            'headers' => [
                'X-Api-Key' => $this->apiKey
            ]
        ];
        
        try {
            $response = $this->client->request('GET', $url, $options);
            $body = $response->getBody()->getContents();
            $data = json_decode($body, true);

            if ($data !== null) {
                // Save to cache
                $this->cache->set($cacheKey, $data, $this->cacheTtl, 'ninjas');
                return $this->normalizeData($data);
            }
            
            throw new \Exception('API Ninjas returned invalid response');
        } catch (\Exception $e) {
            logMessage("API Ninjas Error: " . $e->getMessage(), 'ERROR');
            
            // Try to get from cache even if expired
            $cachedData = $this->cache->get($cacheKey);
            if ($cachedData) {
                logMessage("Using expired cache for Ninjas API", 'WARNING');
                return $this->normalizeData($cachedData);
            }
            
            return null;
        }
    }

    public function getAirQualityByCity($city) {
        if (empty($this->apiKey)) {
            throw new \Exception('API Ninjas API key not configured');
        }

        $cacheKey = "ninjas_city_" . md5($city);
        $url = "{$this->baseUrl}/airquality";
        
        $params = ['city' => $city];

        $options = [
            'query' => $params,
            'headers' => [
                'X-Api-Key' => $this->apiKey
            ]
        ];
        
        try {
            $response = $this->client->request('GET', $url, $options);
            $body = $response->getBody()->getContents();
            $data = json_decode($body, true);

            if ($data !== null) {
                // Save to cache
                $this->cache->set($cacheKey, $data, $this->cacheTtl, 'ninjas');
                return $this->normalizeData($data);
            }
            
            throw new \Exception('API Ninjas returned invalid response');
        } catch (\Exception $e) {
            logMessage("API Ninjas Error: " . $e->getMessage(), 'ERROR');
            return null;
        }
    }

    private function normalizeData($data) {
        // API Ninjas returns different structure
        // Calculate AQI from pollutants if not provided
        $aqi = $this->calculateAqi($data);
        
        return [
            'aqi' => $aqi,
            'pm25' => $data['PM2.5']['concentration'] ?? null,
            'pm10' => $data['PM10']['concentration'] ?? null,
            'o3' => $data['O3']['concentration'] ?? null,
            'no2' => $data['NO2']['concentration'] ?? null,
            'so2' => $data['SO2']['concentration'] ?? null,
            'co' => $data['CO']['concentration'] ?? null,
            'temperature' => null,
            'humidity' => null,
            'status' => getAqiStatus($aqi),
            'api_source' => 'ninjas'
        ];
    }

    private function calculateAqi($data) {
        // Simple AQI calculation based on PM2.5 if available
        if (isset($data['PM2.5']['concentration'])) {
            $pm25 = $data['PM2.5']['concentration'];
            
            // EPA AQI breakpoints for PM2.5
            if ($pm25 <= 12.0) return round(($pm25 / 12.0) * 50);
            if ($pm25 <= 35.4) return round(50 + (($pm25 - 12.1) / 23.3) * 50);
            if ($pm25 <= 55.4) return round(100 + (($pm25 - 35.5) / 19.9) * 50);
            if ($pm25 <= 150.4) return round(150 + (($pm25 - 55.5) / 94.9) * 50);
            if ($pm25 <= 250.4) return round(200 + (($pm25 - 150.5) / 99.9) * 100);
            return round(300 + (($pm25 - 250.5) / 99.9) * 100);
        }
        
        // Use overall AQI if available
        if (isset($data['overall_aqi'])) {
            return $data['overall_aqi'];
        }
        
        // Default to moderate
        return 75;
    }
}
