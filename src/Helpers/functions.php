<?php

use App\Core\Session;

/**
 * Escape HTML output
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Get base URL
 */
function base_url($path = '') {
    return APP_URL . '/' . ltrim($path, '/');
}

/**
 * Get asset URL
 */
function asset($path) {
    return base_url('assets/' . ltrim($path, '/'));
}

/**
 * Redirect helper
 */
function redirect($path) {
    header('Location: ' . base_url($path));
    exit;
}

/**
 * Get old input value (for form repopulation)
 */
function old($key, $default = '') {
    return Session::get("old_$key", $default);
}

/**
 * Set old input values
 */
function setOldInput($data) {
    foreach ($data as $key => $value) {
        Session::set("old_$key", $value);
    }
}

/**
 * Clear old input values
 */
function clearOldInput() {
    Session::start();
    foreach ($_SESSION as $key => $value) {
        if (strpos($key, 'old_') === 0) {
            Session::remove($key);
        }
    }
}

/**
 * Get flash message
 */
function flash($key) {
    return Session::flash($key);
}

/**
 * Set flash message
 */
function setFlash($key, $message) {
    Session::flash($key, $message);
}

/**
 * Check if user is authenticated
 */
function auth() {
    return Session::isLoggedIn();
}

/**
 * Get current user ID
 */
function userId() {
    return Session::getUserId();
}

/**
 * Get current user role
 */
function userRole() {
    return Session::getUserRole();
}

/**
 * Check if user has role
 */
function hasRole($role) {
    return userRole() === $role;
}

/**
 * Require authentication
 */
function requireAuth() {
    if (!auth()) {
        setFlash('error', 'Please login to access this page');
        redirect('auth/login');
    }
}

/**
 * Require specific role
 */
function requireRole($role) {
    requireAuth();
    if (!hasRole($role)) {
        setFlash('error', 'You do not have permission to access this page');
        redirect('dashboard');
    }
}

/**
 * Format date
 */
function formatDate($date, $format = 'd M Y H:i') {
    return date($format, strtotime($date));
}

/**
 * Get AQI status from value
 */
function getAqiStatus($aqi) {
    if ($aqi <= AQI_GOOD) return 'good';
    if ($aqi <= AQI_MODERATE) return 'moderate';
    if ($aqi <= AQI_UNHEALTHY_SENSITIVE) return 'unhealthy_sensitive';
    if ($aqi <= AQI_UNHEALTHY) return 'unhealthy';
    if ($aqi <= AQI_VERY_UNHEALTHY) return 'very_unhealthy';
    return 'hazardous';
}

/**
 * Get AQI status label
 */
function getAqiLabel($status) {
    $labels = [
        'good' => 'Good',
        'moderate' => 'Moderate',
        'unhealthy_sensitive' => 'Unhealthy for Sensitive Groups',
        'unhealthy' => 'Unhealthy',
        'very_unhealthy' => 'Very Unhealthy',
        'hazardous' => 'Hazardous'
    ];
    return $labels[$status] ?? 'Unknown';
}

/**
 * Get AQI status color
 */
function getAqiColor($status) {
    $colors = [
        'good' => '#00e400',
        'moderate' => '#ffff00',
        'unhealthy_sensitive' => '#ff7e00',
        'unhealthy' => '#ff0000',
        'very_unhealthy' => '#8f3f97',
        'hazardous' => '#7e0023'
    ];
    return $colors[$status] ?? '#666666';
}

/**
 * Get AQI Bootstrap class
 */
function getAqiClass($status) {
    $classes = [
        'good' => 'success',
        'moderate' => 'warning',
        'unhealthy_sensitive' => 'orange',
        'unhealthy' => 'danger',
        'very_unhealthy' => 'purple',
        'hazardous' => 'dark'
    ];
    return $classes[$status] ?? 'secondary';
}

/**
 * JSON response
 */
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Validate CSRF token
 */
function validateCsrf() {
    $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
    if (!Session::verifyCsrfToken($token)) {
        http_response_code(403);
        die('CSRF token validation failed');
    }
}

/**
 * Get CSRF token
 */
function csrf_token() {
    return Session::generateCsrfToken();
}

/**
 * CSRF field for forms
 */
function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/**
 * Log message to file
 */
function logMessage($message, $level = 'INFO') {
    $logFile = LOGS_PATH . '/app_' . date('Y-m-d') . '.log';
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] [$level] $message" . PHP_EOL;
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

/**
 * Sanitize input
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * View helper
 */
function view($viewPath, $data = []) {
    extract($data);
    $viewFile = BASE_PATH . '/views/' . str_replace('.', '/', $viewPath) . '.php';
    
    if (file_exists($viewFile)) {
        require $viewFile;
    } else {
        die("View not found: $viewPath");
    }
}

/**
 * Render view with layout
 */
function renderView($viewPath, $data = []) {
    extract($data);
    
    // Start output buffering for the view content
    ob_start();
    require __DIR__ . '/../../views/' . str_replace('.', '/', $viewPath) . '.php';
    $content = ob_get_clean();
    
    // Render layout with content
    require __DIR__ . '/../../views/layouts/main.php';
}

/**
 * Render view without layout
 */
function renderViewOnly($viewPath, $data = []) {
    extract($data);
    require __DIR__ . '/../../views/' . str_replace('.', '/', $viewPath) . '.php';
}
