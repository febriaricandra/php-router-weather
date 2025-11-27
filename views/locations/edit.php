<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-map-marker-alt"></i> Edit Location</h1>
        <a href="<?= base_url('locations') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= base_url('locations/update/' . $location['id']) ?>">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Location Name *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?= old('name', $location['name']) ?>" required
                               placeholder="e.g., Main Library">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"
                                  placeholder="Brief description of this location"><?= old('description', $location['description']) ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="building" class="form-label">Building</label>
                            <input type="text" class="form-control" id="building" name="building" 
                                   value="<?= old('building', $location['building']) ?>"
                                   placeholder="Building name/code">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="floor" class="form-label">Floor</label>
                            <input type="text" class="form-control" id="floor" name="floor" 
                                   value="<?= old('floor', $location['floor']) ?>"
                                   placeholder="e.g., 2nd Floor">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="latitude" class="form-label">Latitude *</label>
                            <input type="number" step="0.000001" class="form-control" id="latitude" name="latitude" 
                                   value="<?= old('latitude', $location['latitude']) ?>" required>
                            <small class="text-muted">Example: -6.2088 (Jakarta)</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="longitude" class="form-label">Longitude *</label>
                            <input type="number" step="0.000001" class="form-control" id="longitude" name="longitude" 
                                   value="<?= old('longitude', $location['longitude']) ?>" required>
                            <small class="text-muted">Example: 106.8456 (Jakarta)</small>
                        </div>
                    </div>
                    
                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                               <?= old('is_active', $location['is_active']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_active">
                            <strong>Active</strong> - Location is enabled for monitoring
                        </label>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('locations') ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Location
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php clearOldInput(); ?>
