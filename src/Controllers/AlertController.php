<?php

namespace App\Controllers;

use App\Models\Alert;
use App\Models\Location;

class AlertController {
    private $alertModel;
    private $locationModel;

    public function __construct() {
        $this->alertModel = new Alert();
        $this->locationModel = new Location();
    }

    public function index() {
        requireAuth();
        
        $alerts = $this->alertModel->getByUser(userId());
        
        renderView('alerts.index', [
            'title' => 'My Alerts',
            'alerts' => $alerts
        ]);
    }

    public function create() {
        requireAuth();
        
        $locations = $this->locationModel->getActive();
        
        renderView('alerts.create', [
            'title' => 'Create Alert',
            'locations' => $locations
        ]);
    }

    public function store() {
        requireAuth();
        validateCsrf();

        $data = [
            'user_id' => userId(),
            'location_id' => $_POST['location_id'] ?? null,
            'alert_type' => sanitize($_POST['alert_type'] ?? ''),
            'threshold_value' => $_POST['threshold_value'] ?? 0,
            'notify_email' => isset($_POST['notify_email']) ? 1 : 0,
            'notify_push' => isset($_POST['notify_push']) ? 1 : 0,
            'is_active' => isset($_POST['is_active']) ? 1 : 1
        ];

        // Validation
        if (empty($data['alert_type'])) {
            setFlash('error', 'Alert type is required');
            setOldInput($_POST);
            redirect('alerts/create');
        }

        if ($data['alert_type'] === 'location_specific' && empty($data['location_id'])) {
            setFlash('error', 'Location is required for location-specific alerts');
            setOldInput($_POST);
            redirect('alerts/create');
        }

        // Set location_id to null for non-location-specific alerts
        if ($data['alert_type'] !== 'location_specific') {
            $data['location_id'] = null;
        }

        $alertId = $this->alertModel->create($data);

        if ($alertId) {
            setFlash('success', 'Alert created successfully');
            redirect('alerts');
        }

        setFlash('error', 'Failed to create alert');
        redirect('alerts/create');
    }

    public function edit($id) {
        requireAuth();
        
        $alert = $this->alertModel->findById($id);
        
        if (!$alert || $alert['user_id'] != userId()) {
            setFlash('error', 'Alert not found or unauthorized');
            redirect('alerts');
        }
        
        $locations = $this->locationModel->getActive();
        
        renderView('alerts.edit', [
            'title' => 'Edit Alert',
            'alert' => $alert,
            'locations' => $locations
        ]);
    }

    public function update($id) {
        requireAuth();
        validateCsrf();

        $alert = $this->alertModel->findById($id);
        
        if (!$alert || $alert['user_id'] != userId()) {
            setFlash('error', 'Alert not found or unauthorized');
            redirect('alerts');
        }

        $data = [
            'location_id' => $_POST['location_id'] ?? null,
            'alert_type' => sanitize($_POST['alert_type'] ?? ''),
            'threshold_value' => $_POST['threshold_value'] ?? 0,
            'notify_email' => isset($_POST['notify_email']) ? 1 : 0,
            'notify_push' => isset($_POST['notify_push']) ? 1 : 0,
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        if ($this->alertModel->update($id, $data)) {
            setFlash('success', 'Alert updated successfully');
        } else {
            setFlash('error', 'Failed to update alert');
        }

        redirect('alerts');
    }

    public function delete($id) {
        requireAuth();
        validateCsrf();

        $alert = $this->alertModel->findById($id);
        
        if (!$alert || $alert['user_id'] != userId()) {
            setFlash('error', 'Alert not found or unauthorized');
            redirect('alerts');
        }

        if ($this->alertModel->delete($id)) {
            setFlash('success', 'Alert deleted successfully');
        } else {
            setFlash('error', 'Failed to delete alert');
        }

        redirect('alerts');
    }
}
