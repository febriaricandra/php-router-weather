<div class="page-header">
    <h1><i class="fas fa-user-edit"></i> Edit User</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?= base_url('users/' . $user['id'] . '/update') ?>">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" class="form-control" 
                               value="<?= e($user['username']) ?>" required>
                        <small class="text-muted">Unique username for login</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?= e($user['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" 
                               value="<?= e($user['full_name'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control">
                        <small class="text-muted">Leave blank to keep current password</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-select" required>
                            <option value="student" <?= $user['role'] === 'student' ? 'selected' : '' ?>>Student</option>
                            <option value="staff" <?= $user['role'] === 'staff' ? 'selected' : '' ?>>Staff</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" 
                                   <?= $user['is_active'] ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update User
                        </button>
                        <a href="<?= base_url('users') ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> User Information
            </div>
            <div class="card-body">
                <p class="small">
                    <strong>User ID:</strong> <?= $user['id'] ?><br>
                    <strong>Created:</strong> <?= date('d M Y H:i', strtotime($user['created_at'])) ?><br>
                    <strong>Last Updated:</strong> <?= date('d M Y H:i', strtotime($user['updated_at'])) ?>
                </p>

                <?php if ($user['id'] == userId()): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <small>You are editing your own account. Be careful when changing role or status.</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <i class="fas fa-info-circle"></i> Role Information
            </div>
            <div class="card-body">
                <h6 class="text-danger"><i class="fas fa-user-shield"></i> Admin</h6>
                <p class="small text-muted">
                    Full access to all features including user management.
                </p>

                <h6 class="text-primary mt-3"><i class="fas fa-user-tie"></i> Staff</h6>
                <p class="small text-muted">
                    Can manage locations and monitor air quality data.
                </p>

                <h6 class="text-info mt-3"><i class="fas fa-user-graduate"></i> Student</h6>
                <p class="small text-muted">
                    Can view data and set personal alerts.
                </p>
            </div>
        </div>
    </div>
</div>
