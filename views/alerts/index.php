<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-bell"></i> Alerts Management</h1>
        <a href="<?= base_url('alerts/create') ?>" class="btn btn-warning">
            <i class="fas fa-plus"></i> Create Alert
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-list"></i> Your Alerts
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Alert Type</th>
                                <th>Threshold</th>
                                <th>Location</th>
                                <th>Notification</th>
                                <th>Status</th>
                                <th width="120">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($alerts)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <i class="fas fa-bell fa-3x mb-3 d-block opacity-25"></i>
                                        No alerts found. Create one to get notified!
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($alerts as $alert): ?>
                                    <tr>
                                        <td>
                                            <strong><?= str_replace('_', ' ', ucwords($alert['alert_type'], '_')) ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark"><?= $alert['threshold_value'] ?></span>
                                        </td>
                                        <td>
                                            <?php if ($alert['location_name']): ?>
                                                <i class="fas fa-map-marker-alt text-primary"></i>
                                                <?= e($alert['location_name']) ?>
                                            <?php else: ?>
                                                <span class="text-muted">
                                                    <i class="fas fa-globe"></i> All Locations
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($alert['notify_email']): ?>
                                                <i class="fas fa-envelope text-info" title="Email"></i>
                                            <?php endif; ?>
                                            <?php if ($alert['notify_push']): ?>
                                                <i class="fas fa-mobile-alt text-success" title="Push"></i>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($alert['is_active']): ?>
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle"></i> Active
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-pause-circle"></i> Inactive
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= base_url("alerts/{$alert['id']}/edit") ?>" 
                                                   class="btn btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form method="POST" 
                                                      action="<?= base_url("alerts/{$alert['id']}/delete") ?>" 
                                                      style="display: inline-block;"
                                                      onsubmit="return confirm('Are you sure you want to delete this alert?')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <i class="fas fa-info-circle"></i> How Alerts Work
            </div>
            <div class="card-body">
                <p><strong>Alert Types:</strong></p>
                <ul class="small">
                    <li><strong>AQI Threshold:</strong> Overall air quality index</li>
                    <li><strong>PM2.5:</strong> Fine particulate matter (µg/m³)</li>
                    <li><strong>PM10:</strong> Coarse particulate matter (µg/m³)</li>
                    <li><strong>NO2:</strong> Nitrogen dioxide (µg/m³)</li>
                    <li><strong>O3:</strong> Ozone (µg/m³)</li>
                    <li><strong>CO:</strong> Carbon monoxide (mg/m³)</li>
                </ul>
                
                <hr>
                
                <p><strong>Notification Methods:</strong></p>
                <ul class="small">
                    <li><i class="fas fa-envelope text-info"></i> Email notifications</li>
                    <li><i class="fas fa-mobile-alt text-success"></i> Web push notifications</li>
                </ul>
                
                <hr>
                
                <p class="small text-muted mb-0">
                    <i class="fas fa-lightbulb"></i> Alerts are checked when new air quality data is fetched from APIs.
                </p>
            </div>
        </div>
    </div>
</div>
