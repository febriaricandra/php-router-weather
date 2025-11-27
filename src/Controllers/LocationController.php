<?php

namespace App\Controllers;

use App\Models\Location;

class LocationController {
    private $locationModel;

    public function __construct() {
        $this->locationModel = new Location();
    }

    public function index() {
        requireAuth();
        
        // Only admin and staff can access locations management
        if (userRole() === 'student') {
            setFlash('error', 'You do not have permission to access this page');
            redirect('dashboard');
        }
        
        $locations = $this->locationModel->getAll();
        
        renderView('locations.index', [
            'title' => 'Locations Management',
            'locations' => $locations
        ]);
    }

    public function create() {
        requireAuth();
        
        // Only admin and staff can create locations
        if (userRole() === 'student') {
            setFlash('error', 'You do not have permission to access this page');
            redirect('dashboard');
        }
        
        renderView('locations.create', ['title' => 'Add New Location']);
    }

    public function store() {
        requireAuth();
        
        // Only admin and staff can create locations
        if (userRole() === 'student') {
            jsonResponse(['success' => false, 'message' => 'Permission denied'], 403);
        }
        
        validateCsrf();

        $data = [
            'name' => sanitize($_POST['name'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'latitude' => $_POST['latitude'] ?? '',
            'longitude' => $_POST['longitude'] ?? '',
            'building' => sanitize($_POST['building'] ?? ''),
            'floor' => sanitize($_POST['floor'] ?? ''),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'created_by' => userId()
        ];

        // Validation
        if (empty($data['name']) || empty($data['latitude']) || empty($data['longitude'])) {
            setFlash('error', 'Name, latitude, and longitude are required');
            setOldInput($_POST);
            redirect('locations/create');
        }

        // Validate coordinates
        if (!is_numeric($data['latitude']) || !is_numeric($data['longitude'])) {
            setFlash('error', 'Invalid coordinates format');
            setOldInput($_POST);
            redirect('locations/create');
        }

        $locationId = $this->locationModel->create($data);

        if ($locationId) {
            setFlash('success', 'Location added successfully');
            redirect('locations');
        }

        setFlash('error', 'Failed to add location');
        redirect('locations/create');
    }

    public function edit($id) {
        requireAuth();
        
        // Only admin and staff can edit locations
        if (userRole() === 'student') {
            setFlash('error', 'You do not have permission to access this page');
            redirect('dashboard');
        }
        
        $location = $this->locationModel->findById($id);
        
        if (!$location) {
            setFlash('error', 'Location not found');
            redirect('locations');
        }
        
        renderView('locations.edit', [
            'title' => 'Edit Location',
            'location' => $location
        ]);
    }

    public function update($id) {
        requireAuth();
        
        // Only admin and staff can update locations
        if (userRole() === 'student') {
            setFlash('error', 'Permission denied');
            redirect('dashboard');
        }
        
        validateCsrf();

        $location = $this->locationModel->findById($id);
        
        if (!$location) {
            setFlash('error', 'Location not found');
            redirect('locations');
        }

        $data = [
            'name' => sanitize($_POST['name'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'latitude' => $_POST['latitude'] ?? '',
            'longitude' => $_POST['longitude'] ?? '',
            'building' => sanitize($_POST['building'] ?? ''),
            'floor' => sanitize($_POST['floor'] ?? ''),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        if ($this->locationModel->update($id, $data)) {
            setFlash('success', 'Location updated successfully');
        } else {
            setFlash('error', 'Failed to update location');
        }

        redirect('locations');
    }

    public function delete($id) {
        requireAuth();
        requireRole('admin'); // Only admin can delete
        validateCsrf();

        if ($this->locationModel->delete($id)) {
            setFlash('success', 'Location deleted successfully');
        } else {
            setFlash('error', 'Failed to delete location');
        }

        redirect('locations');
    }
}
