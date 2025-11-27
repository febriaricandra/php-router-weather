<?php

namespace App\Controllers;

use App\Models\User;

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function index() {
        requireAuth();
        
        // Only admin and staff can access user management
        if (userRole() === 'student') {
            setFlash('error', 'You do not have permission to access this page');
            redirect('dashboard');
        }
        
        $users = $this->userModel->getAll();
        
        renderView('users.index', [
            'title' => 'User Management',
            'users' => $users
        ]);
    }

    public function create() {
        requireAuth();
        
        // Only admin can create users
        if (userRole() !== 'admin') {
            setFlash('error', 'You do not have permission to access this page');
            redirect('users');
        }
        
        renderView('users.create', ['title' => 'Add New User']);
    }

    public function store() {
        requireAuth();
        
        // Only admin can create users
        if (userRole() !== 'admin') {
            setFlash('error', 'Permission denied');
            redirect('dashboard');
        }
        
        validateCsrf();

        $data = [
            'username' => sanitize($_POST['username'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'full_name' => sanitize($_POST['full_name'] ?? ''),
            'role' => sanitize($_POST['role'] ?? 'student'),
            'is_active' => isset($_POST['is_active']) ? 1 : 1
        ];

        // Validation
        if (empty($data['username']) || empty($data['email']) || empty($_POST['password'])) {
            setFlash('error', 'Username, email, and password are required');
            setOldInput($_POST);
            redirect('users/create');
        }

        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Invalid email format');
            setOldInput($_POST);
            redirect('users/create');
        }

        // Check if username or email already exists
        if ($this->userModel->findByUsername($data['username'])) {
            setFlash('error', 'Username already exists');
            setOldInput($_POST);
            redirect('users/create');
        }

        if ($this->userModel->findByEmail($data['email'])) {
            setFlash('error', 'Email already exists');
            setOldInput($_POST);
            redirect('users/create');
        }

        // Hash password
        $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $userId = $this->userModel->create($data);

        if ($userId) {
            setFlash('success', 'User created successfully');
            redirect('users');
        }

        setFlash('error', 'Failed to create user');
        redirect('users/create');
    }

    public function edit($id) {
        requireAuth();
        
        // Only admin can edit users
        if (userRole() !== 'admin') {
            setFlash('error', 'You do not have permission to access this page');
            redirect('users');
        }
        
        $user = $this->userModel->findById($id);
        
        if (!$user) {
            setFlash('error', 'User not found');
            redirect('users');
        }
        
        renderView('users.edit', [
            'title' => 'Edit User',
            'user' => $user
        ]);
    }

    public function update($id) {
        requireAuth();
        
        // Only admin can update users
        if (userRole() !== 'admin') {
            setFlash('error', 'Permission denied');
            redirect('dashboard');
        }
        
        validateCsrf();

        $user = $this->userModel->findById($id);
        
        if (!$user) {
            setFlash('error', 'User not found');
            redirect('users');
        }

        $data = [
            'username' => sanitize($_POST['username'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'full_name' => sanitize($_POST['full_name'] ?? ''),
            'role' => sanitize($_POST['role'] ?? 'student'),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        // Update password if provided
        if (!empty($_POST['password'])) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($id, $data)) {
            setFlash('success', 'User updated successfully');
        } else {
            setFlash('error', 'Failed to update user');
        }

        redirect('users');
    }

    public function delete($id) {
        requireAuth();
        requireRole('admin'); // Only admin can delete
        validateCsrf();

        // Prevent deleting own account
        if ($id == userId()) {
            setFlash('error', 'You cannot delete your own account');
            redirect('users');
        }

        if ($this->userModel->delete($id)) {
            setFlash('success', 'User deleted successfully');
        } else {
            setFlash('error', 'Failed to delete user');
        }

        redirect('users');
    }

    public function toggleStatus($id) {
        requireAuth();
        requireRole('admin');
        validateCsrf();

        $user = $this->userModel->findById($id);
        
        if (!$user) {
            jsonResponse(['success' => false, 'message' => 'User not found'], 404);
        }

        $newStatus = $user['is_active'] ? 0 : 1;
        
        if ($this->userModel->update($id, ['is_active' => $newStatus])) {
            $statusText = $newStatus ? 'activated' : 'deactivated';
            setFlash('success', "User {$statusText} successfully");
        } else {
            setFlash('error', 'Failed to update user status');
        }

        redirect('users');
    }
}
