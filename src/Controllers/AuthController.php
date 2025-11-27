<?php

namespace App\Controllers;

use App\Models\User;
use App\Core\Session;

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin() {
        if (Session::isLoggedIn()) {
            redirect('dashboard');
        }
        renderView('auth.login');
    }

    public function login() {
        validateCsrf();

        $emailOrUsername = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($emailOrUsername) || empty($password)) {
            setFlash('error', 'Please fill in all fields');
            setOldInput($_POST);
            redirect('auth/login');
        }

        $user = $this->userModel->authenticate($emailOrUsername, $password);

        if ($user) {
            if (!$user['is_active']) {
                setFlash('error', 'Your account is inactive');
                redirect('auth/login');
            }

            Session::setUser($user['id'], $user['role'], [
                'username' => $user['username'],
                'email' => $user['email'],
                'full_name' => $user['full_name'],
                'avatar' => $user['avatar']
            ]);

            setFlash('success', 'Welcome back, ' . $user['full_name']);
            redirect('dashboard');
        }

        setFlash('error', 'Invalid credentials');
        setOldInput($_POST);
        redirect('auth/login');
    }

    public function showRegister() {
        if (Session::isLoggedIn()) {
            redirect('dashboard');
        }
        renderView('auth.register');
    }

    public function register() {
        validateCsrf();

        $data = [
            'username' => sanitize($_POST['username'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'password_confirm' => $_POST['password_confirm'] ?? '',
            'full_name' => sanitize($_POST['full_name'] ?? '')
        ];

        // Validation
        $errors = [];

        if (empty($data['username'])) {
            $errors[] = 'Username is required';
        } elseif (strlen($data['username']) < 3) {
            $errors[] = 'Username must be at least 3 characters';
        } elseif ($this->userModel->findByUsername($data['username'])) {
            $errors[] = 'Username already exists';
        }

        if (empty($data['email'])) {
            $errors[] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format';
        } elseif ($this->userModel->findByEmail($data['email'])) {
            $errors[] = 'Email already registered';
        }

        if (empty($data['password'])) {
            $errors[] = 'Password is required';
        } elseif (strlen($data['password']) < 6) {
            $errors[] = 'Password must be at least 6 characters';
        }

        if ($data['password'] !== $data['password_confirm']) {
            $errors[] = 'Passwords do not match';
        }

        if (!empty($errors)) {
            setFlash('error', implode('<br>', $errors));
            setOldInput($_POST);
            redirect('auth/register');
        }

        // Create user
        $userId = $this->userModel->create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'full_name' => $data['full_name'],
            'role' => 'student'
        ]);

        if ($userId) {
            setFlash('success', 'Registration successful! Please login');
            redirect('auth/login');
        }

        setFlash('error', 'Registration failed. Please try again');
        redirect('auth/register');
    }

    public function logout() {
        Session::logout();
        setFlash('success', 'You have been logged out');
        redirect('auth/login');
    }

    public function googleRedirect() {
        if (empty(GOOGLE_CLIENT_ID)) {
            setFlash('error', 'Google OAuth is not configured');
            redirect('auth/login');
        }

        $params = [
            'client_id' => GOOGLE_CLIENT_ID,
            'redirect_uri' => GOOGLE_REDIRECT_URI,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'access_type' => 'online'
        ];

        $authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
        header('Location: ' . $authUrl);
        exit;
    }

    public function googleCallback() {
        if (!isset($_GET['code'])) {
            setFlash('error', 'Google authentication failed');
            redirect('auth/login');
        }

        $code = $_GET['code'];

        // Exchange code for access token
        $tokenUrl = 'https://oauth2.googleapis.com/token';
        $tokenData = [
            'code' => $code,
            'client_id' => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'redirect_uri' => GOOGLE_REDIRECT_URI,
            'grant_type' => 'authorization_code'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $tokenUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($tokenData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        $tokenResponse = json_decode($response, true);

        if (!isset($tokenResponse['access_token'])) {
            setFlash('error', 'Failed to get access token');
            redirect('auth/login');
        }

        // Get user info
        $userInfoUrl = 'https://www.googleapis.com/oauth2/v2/userinfo';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $userInfoUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $tokenResponse['access_token']
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $userInfoResponse = curl_exec($ch);
        curl_close($ch);

        $userInfo = json_decode($userInfoResponse, true);

        if (!isset($userInfo['id'])) {
            setFlash('error', 'Failed to get user information');
            redirect('auth/login');
        }

        // Check if user exists
        $user = $this->userModel->findByGoogleId($userInfo['id']);

        if (!$user) {
            // Create new user
            $userId = $this->userModel->create([
                'username' => $userInfo['email'],
                'email' => $userInfo['email'],
                'full_name' => $userInfo['name'],
                'google_id' => $userInfo['id'],
                'avatar' => $userInfo['picture'] ?? null,
                'role' => 'student'
            ]);

            $user = $this->userModel->findById($userId);
        }

        if ($user && $user['is_active']) {
            Session::setUser($user['id'], $user['role'], [
                'username' => $user['username'],
                'email' => $user['email'],
                'full_name' => $user['full_name'],
                'avatar' => $user['avatar']
            ]);

            setFlash('success', 'Welcome, ' . $user['full_name']);
            redirect('dashboard');
        }

        setFlash('error', 'Account is inactive or login failed');
        redirect('auth/login');
    }
}
