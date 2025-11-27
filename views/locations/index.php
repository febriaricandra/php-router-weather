<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-map-marker-alt"></i> Locations Management</h1>
        <a href="<?= base_url('locations/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Location
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Building</th>
                        <th>Floor</th>
                        <th>Coordinates</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($locations)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-map-marker-alt fa-3x mb-3 d-block opacity-25"></i>
                                No locations found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($locations as $location): ?>
                            <tr>
                                <td>
                                    <strong><?= e($location['name']) ?></strong>
                                    <?php if ($location['description']): ?>
                                        <br><small class="text-muted"><?= e($location['description']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($location['building'] ?? '-') ?></td>
                                <td><?= e($location['floor'] ?? '-') ?></td>
                                <td>
                                    <small class="text-muted">
                                        <i class="fas fa-map-pin"></i>
                                        <?= e($location['latitude']) ?>, <?= e($location['longitude']) ?>
                                    </small>
                                </td>
                                <td>
                                    <?php if ($location['is_active']): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle"></i> Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-times-circle"></i> Inactive
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?= e($location['creator_name'] ?? '-') ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url("locations/{$location['id']}/edit") ?>" 
                                           class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if (hasRole('admin')): ?>
                                            <form method="POST" 
                                                  action="<?= base_url("locations/{$location['id']}/delete") ?>" 
                                                  style="display: inline-block;"
                                                  onsubmit="return confirm('Are you sure you want to delete this location?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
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
