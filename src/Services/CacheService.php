<?php

namespace App\Services;

use App\Core\Database;

class CacheService {
    private $db;
    private $fileCache = true;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function get($key) {
        // Try file cache first
        if ($this->fileCache) {
            $fileData = $this->getFromFile($key);
            if ($fileData !== null) {
                return $fileData;
            }
        }

        // Try database cache
        return $this->getFromDatabase($key);
    }

    public function set($key, $value, $ttl = null, $apiSource = null) {
        $ttl = $ttl ?? CACHE_TTL;
        $expiresAt = date('Y-m-d H:i:s', time() + $ttl);

        // Save to file cache
        if ($this->fileCache) {
            $this->saveToFile($key, $value, $expiresAt);
        }

        // Save to database cache
        $this->saveToDatabase($key, $value, $expiresAt, $apiSource);

        return true;
    }

    public function has($key) {
        return $this->get($key) !== null;
    }

    public function forget($key) {
        // Remove from file cache
        if ($this->fileCache) {
            $this->removeFromFile($key);
        }

        // Remove from database
        $sql = "DELETE FROM api_cache WHERE cache_key = :key";
        $this->db->execute($sql, ['key' => $key]);

        return true;
    }

    public function flush() {
        // Clear file cache
        if ($this->fileCache) {
            $files = glob(CACHE_PATH . '/*.cache');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
        }

        // Clear database cache
        $sql = "DELETE FROM api_cache";
        $this->db->execute($sql);

        return true;
    }

    public function clearExpired() {
        // Clear expired file cache
        if ($this->fileCache) {
            $files = glob(CACHE_PATH . '/*.cache');
            foreach ($files as $file) {
                if (is_file($file)) {
                    $data = json_decode(file_get_contents($file), true);
                    if (isset($data['expires_at']) && strtotime($data['expires_at']) < time()) {
                        unlink($file);
                    }
                }
            }
        }

        // Clear expired database cache
        $sql = "DELETE FROM api_cache WHERE expires_at < NOW()";
        $this->db->execute($sql);

        return true;
    }

    private function getFromFile($key) {
        $filename = $this->getCacheFilename($key);
        
        if (!file_exists($filename)) {
            return null;
        }

        $data = json_decode(file_get_contents($filename), true);
        
        if (!$data || !isset($data['expires_at'])) {
            return null;
        }

        if (strtotime($data['expires_at']) < time()) {
            unlink($filename);
            return null;
        }

        return $data['value'];
    }

    private function saveToFile($key, $value, $expiresAt) {
        $filename = $this->getCacheFilename($key);
        $data = [
            'key' => $key,
            'value' => $value,
            'expires_at' => $expiresAt
        ];

        if (!is_dir(CACHE_PATH)) {
            mkdir(CACHE_PATH, 0755, true);
        }

        file_put_contents($filename, json_encode($data));
    }

    private function removeFromFile($key) {
        $filename = $this->getCacheFilename($key);
        if (file_exists($filename)) {
            unlink($filename);
        }
    }

    private function getCacheFilename($key) {
        return CACHE_PATH . '/' . md5($key) . '.cache';
    }

    private function getFromDatabase($key) {
        $sql = "SELECT cache_value, expires_at 
                FROM api_cache 
                WHERE cache_key = :key 
                AND expires_at > NOW()";
        
        $result = $this->db->fetch($sql, ['key' => $key]);
        
        if (!$result) {
            return null;
        }

        return json_decode($result['cache_value'], true);
    }

    private function saveToDatabase($key, $value, $expiresAt, $apiSource) {
        $sql = "INSERT INTO api_cache (cache_key, cache_value, api_source, expires_at) 
                VALUES (:key, :value, :api_source, :expires_at)
                ON DUPLICATE KEY UPDATE 
                cache_value = VALUES(cache_value), 
                expires_at = VALUES(expires_at), 
                api_source = VALUES(api_source)";
        
        $this->db->execute($sql, [
            'key' => $key,
            'value' => json_encode($value),
            'api_source' => $apiSource,
            'expires_at' => $expiresAt
        ]);
    }
}
