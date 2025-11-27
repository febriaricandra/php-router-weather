<?php

namespace App\Core;

class Session {
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_secure' => isset($_SERVER['HTTPS']),
                'cookie_samesite' => 'Strict'
            ]);
        }
    }

    public static function set($key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null) {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function has($key) {
        self::start();
        return isset($_SESSION[$key]);
    }

    public static function remove($key) {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function destroy() {
        self::start();
        session_destroy();
        $_SESSION = [];
    }

    public static function flash($key, $value = null) {
        self::start();
        if ($value === null) {
            $message = self::get($key);
            self::remove($key);
            return $message;
        }
        self::set($key, $value);
    }

    public static function generateCsrfToken() {
        self::start();
        if (!self::has('csrf_token')) {
            self::set('csrf_token', bin2hex(random_bytes(32)));
        }
        return self::get('csrf_token');
    }

    public static function verifyCsrfToken($token) {
        return self::has('csrf_token') && hash_equals(self::get('csrf_token'), $token);
    }

    public static function isLoggedIn() {
        return self::has('user_id');
    }

    public static function getUserId() {
        return self::get('user_id');
    }

    public static function getUserRole() {
        return self::get('user_role');
    }

    public static function setUser($userId, $userRole, $userData = []) {
        self::set('user_id', $userId);
        self::set('user_role', $userRole);
        self::set('user_data', $userData);
    }

    public static function logout() {
        self::destroy();
    }
}
