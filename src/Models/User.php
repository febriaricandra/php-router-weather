<?php

namespace App\Models;

use App\Core\Database;

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($data) {
        $sql = "INSERT INTO users (username, email, password, full_name, role, google_id, avatar) 
                VALUES (:username, :email, :password, :full_name, :role, :google_id, :avatar)";
        
        $this->db->query($sql, [
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => isset($data['password']) ? password_hash($data['password'], PASSWORD_DEFAULT) : null,
            'full_name' => $data['full_name'] ?? null,
            'role' => $data['role'] ?? 'student',
            'google_id' => $data['google_id'] ?? null,
            'avatar' => $data['avatar'] ?? null
        ]);

        return $this->db->lastInsertId();
    }

    public function findById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        return $this->db->fetch($sql, ['id' => $id]);
    }

    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email";
        return $this->db->fetch($sql, ['email' => $email]);
    }

    public function findByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = :username";
        return $this->db->fetch($sql, ['username' => $username]);
    }

    public function findByGoogleId($googleId) {
        $sql = "SELECT * FROM users WHERE google_id = :google_id";
        return $this->db->fetch($sql, ['google_id' => $googleId]);
    }

    public function getAll($filters = []) {
        $sql = "SELECT * FROM users WHERE 1=1";
        $params = [];

        if (isset($filters['role'])) {
            $sql .= " AND role = :role";
            $params['role'] = $filters['role'];
        }

        if (isset($filters['is_active'])) {
            $sql .= " AND is_active = :is_active";
            $params['is_active'] = $filters['is_active'];
        }

        $sql .= " ORDER BY created_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    public function update($id, $data) {
        $fields = [];
        $params = ['id' => $id];

        if (isset($data['username'])) {
            $fields[] = "username = :username";
            $params['username'] = $data['username'];
        }

        if (isset($data['email'])) {
            $fields[] = "email = :email";
            $params['email'] = $data['email'];
        }

        if (isset($data['password'])) {
            $fields[] = "password = :password";
            $params['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        if (isset($data['full_name'])) {
            $fields[] = "full_name = :full_name";
            $params['full_name'] = $data['full_name'];
        }

        if (isset($data['role'])) {
            $fields[] = "role = :role";
            $params['role'] = $data['role'];
        }

        if (isset($data['avatar'])) {
            $fields[] = "avatar = :avatar";
            $params['avatar'] = $data['avatar'];
        }

        if (isset($data['is_active'])) {
            $fields[] = "is_active = :is_active";
            $params['is_active'] = $data['is_active'];
        }

        if (empty($fields)) {
            return false;
        }

        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
        return $this->db->execute($sql, $params) > 0;
    }

    public function delete($id) {
        $sql = "DELETE FROM users WHERE id = :id";
        return $this->db->execute($sql, ['id' => $id]) > 0;
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    public function authenticate($emailOrUsername, $password) {
        $user = $this->findByEmail($emailOrUsername);
        if (!$user) {
            $user = $this->findByUsername($emailOrUsername);
        }

        if ($user && $this->verifyPassword($password, $user['password'])) {
            return $user;
        }

        return false;
    }
}
