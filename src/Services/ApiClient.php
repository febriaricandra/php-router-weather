<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class ApiClient {
    protected $client;
    protected $cache;
    protected $cacheTtl = 3600; // 1 hour default

    public function __construct() {
        $this->client = new Client([
            'timeout' => 10,
            'verify' => false
        ]);
        $this->cache = new CacheService();
    }

    protected function request($method, $url, $options = [], $useCache = true, $cacheKey = null) {
        // Generate cache key if not provided
        if ($cacheKey === null) {
            $cacheKey = md5($url . json_encode($options));
        }

        // Try to get from cache
        if ($useCache && $this->cache->has($cacheKey)) {
            logMessage("Cache hit for key: $cacheKey", 'INFO');
            return $this->cache->get($cacheKey);
        }

        try {
            logMessage("API Request: $method $url", 'INFO');
            $response = $this->client->request($method, $url, $options);
            $body = $response->getBody()->getContents();
            $data = json_decode($body, true);

            // Save to cache
            if ($useCache && $data !== null) {
                $this->cache->set($cacheKey, $data, $this->cacheTtl);
                logMessage("Cached response for key: $cacheKey", 'INFO');
            }

            return $data;
        } catch (GuzzleException $e) {
            logMessage("API Request failed: " . $e->getMessage(), 'ERROR');
            throw $e;
        }
    }

    protected function get($url, $params = [], $useCache = true, $cacheKey = null) {
        $options = [];
        if (!empty($params)) {
            $options['query'] = $params;
        }

        return $this->request('GET', $url, $options, $useCache, $cacheKey);
    }

    protected function post($url, $data = [], $useCache = false) {
        $options = ['json' => $data];
        return $this->request('POST', $url, $options, $useCache);
    }

    public function setCacheTtl($ttl) {
        $this->cacheTtl = $ttl;
        return $this;
    }
}
