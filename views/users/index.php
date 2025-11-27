<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-users"></i> User Management</h1>
        <?php if (userRole() === 'admin'): ?>
            <a href="<?= base_url('users/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New User
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th width="100">Role</th>
                        <th width="100">Status</th>
                        <th width="150">Created At</th>
                        <?php if (userRole() === 'admin'): ?>
                            <th width="150" class="text-end">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="<?= userRole() === 'admin' ? '8' : '7' ?>" class="text-center text-muted py-5">
                                <i class="fas fa-users fa-3x mb-3 d-block opacity-25"></i>
                                No users found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><strong><?= e($user['username']) ?></strong></td>
                                <td><?= e($user['full_name'] ?? '-') ?></td>
                                <td><?= e($user['email']) ?></td>
                                <td>
                                    <?php
                                    $roleColors = [
                                        'admin' => 'danger',
                                        'staff' => 'primary',
                                        'student' => 'info'
                                    ];
                                    $roleColor = $roleColors[$user['role']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $roleColor ?>">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($user['is_active']): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-times"></i> Inactive
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= date('d M Y', strtotime($user['created_at'])) ?>
                                    </small>
                                </td>
                                <?php if (userRole() === 'admin'): ?>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('users/' . $user['id'] . '/edit') ?>" 
                                               class="btn btn-outline-primary"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($user['id'] != userId()): ?>
                                                <form method="POST" action="<?= base_url('users/' . $user['id'] . '/delete') ?>" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this user?')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- User Statistics -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user-shield"></i> Admins</h5>
                <h3><?= count(array_filter($users, fn($u) => $u['role'] === 'admin')) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user-tie"></i> Staff</h5>
                <h3><?= count(array_filter($users, fn($u) => $u['role'] === 'staff')) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user-graduate"></i> Students</h5>
                <h3><?= count(array_filter($users, fn($u) => $u['role'] === 'student')) ?></h3>
            </div>
        </div>
    </div>
</div>
