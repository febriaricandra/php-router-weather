<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-bell"></i> Edit Alert</h1>
        <a href="<?= base_url('alerts') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= base_url('alerts/update/' . $alert['id']) ?>">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="alert_type" class="form-label">Alert Type *</label>
                        <select class="form-select" id="alert_type" name="alert_type" required>
                            <option value="">-- Select Alert Type --</option>
                            <option value="aqi_threshold" <?= old('alert_type', $alert['alert_type']) == 'aqi_threshold' ? 'selected' : '' ?>>
                                AQI Threshold
                            </option>
                            <option value="pm25_threshold" <?= old('alert_type', $alert['alert_type']) == 'pm25_threshold' ? 'selected' : '' ?>>
                                PM2.5 Threshold
                            </option>
                            <option value="pm10_threshold" <?= old('alert_type', $alert['alert_type']) == 'pm10_threshold' ? 'selected' : '' ?>>
                                PM10 Threshold
                            </option>
                            <option value="no2_threshold" <?= old('alert_type', $alert['alert_type']) == 'no2_threshold' ? 'selected' : '' ?>>
                                NO2 Threshold
                            </option>
                            <option value="o3_threshold" <?= old('alert_type', $alert['alert_type']) == 'o3_threshold' ? 'selected' : '' ?>>
                                O3 Threshold
                            </option>
                            <option value="co_threshold" <?= old('alert_type', $alert['alert_type']) == 'co_threshold' ? 'selected' : '' ?>>
                                CO Threshold
                            </option>
                        </select>
                        <small class="text-muted">Alert will trigger when this pollutant exceeds the threshold</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="threshold_value" class="form-label">Threshold Value *</label>
                        <input type="number" step="0.01" class="form-control" id="threshold_value" name="threshold_value" 
                               value="<?= old('threshold_value', $alert['threshold_value']) ?>" required>
                        <small class="text-muted" id="threshold-hint">
                            Recommended values: AQI: 100 (Unhealthy for Sensitive Groups), PM2.5: 35 µg/m³, PM10: 150 µg/m³
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="location_id" class="form-label">Location</label>
                        <select class="form-select" id="location_id" name="location_id">
                            <option value="">-- All Locations --</option>
                            <?php foreach ($locations as $location): ?>
                                <option value="<?= $location['id'] ?>" 
                                        <?= old('location_id', $alert['location_id']) == $location['id'] ? 'selected' : '' ?>>
                                    <?= e($location['name']) ?> 
                                    <?= $location['building'] ? '(' . e($location['building']) . ')' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Leave blank to monitor all locations</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notification Methods *</label>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="notify_email" name="notify_email" 
                                   <?= old('notify_email', $alert['notify_email']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="notify_email">
                                <i class="fas fa-envelope text-info"></i> <strong>Email Notification</strong>
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="notify_push" name="notify_push" 
                                   <?= old('notify_push', $alert['notify_push']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="notify_push">
                                <i class="fas fa-mobile-alt text-success"></i> <strong>Web Push Notification</strong>
                            </label>
                        </div>
                        <small class="text-muted">Select at least one notification method</small>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                               <?= old('is_active', $alert['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">
                            <strong>Active</strong> - Alert monitoring is enabled
                        </label>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('alerts') ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update Alert
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-body">
                <h6><i class="fas fa-info-circle"></i> Recommended Thresholds</h6>
                <hr>
                <div class="small">
                    <p><strong>AQI (Air Quality Index):</strong></p>
                    <ul>
                        <li>100 - Unhealthy for Sensitive Groups</li>
                        <li>150 - Unhealthy</li>
                        <li>200 - Very Unhealthy</li>
                    </ul>
                    
                    <p><strong>PM2.5 (µg/m³):</strong></p>
                    <ul>
                        <li>35 - 24-hour standard</li>
                        <li>12 - Annual standard</li>
                    </ul>
                    
                    <p><strong>PM10 (µg/m³):</strong></p>
                    <ul>
                        <li>150 - 24-hour standard</li>
                        <li>50 - Annual standard</li>
                    </ul>
                    
                    <p class="mb-0"><strong>Other Pollutants:</strong></p>
                    <ul class="mb-0">
                        <li>NO2: 100 µg/m³ (1-hour)</li>
                        <li>O3: 120 µg/m³ (8-hour)</li>
                        <li>CO: 10 mg/m³ (8-hour)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('alert_type').addEventListener('change', function() {
        const hints = {
            'aqi_threshold': 'Recommended: 100 (Unhealthy for Sensitive Groups), 150 (Unhealthy), 200 (Very Unhealthy)',
            'pm25_threshold': 'Recommended: 35 µg/m³ (24-hour standard), 12 µg/m³ (annual standard)',
            'pm10_threshold': 'Recommended: 150 µg/m³ (24-hour standard), 50 µg/m³ (annual standard)',
            'no2_threshold': 'Recommended: 100 µg/m³ (1-hour standard), 40 µg/m³ (annual standard)',
            'o3_threshold': 'Recommended: 120 µg/m³ (8-hour standard)',
            'co_threshold': 'Recommended: 10 mg/m³ (8-hour standard)'
        };
        const hintElement = document.getElementById('threshold-hint');
        hintElement.textContent = hints[this.value] || 'Enter the threshold value for this pollutant';
    });
    
    document.getElementById('alert_type').dispatchEvent(new Event('change'));
</script>

<?php clearOldInput(); ?>
