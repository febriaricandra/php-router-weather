<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="fas fa-envelope"></i> Notifications</h1>
        <?php if (!empty($notifications)): ?>
            <div>
                <span class="badge bg-primary"><?= count($notifications) ?> Total</span>
                <span class="badge bg-success"><?= count(array_filter($notifications, fn($n) => $n['status'] == 'sent')) ?> Sent</span>
                <span class="badge bg-danger"><?= count(array_filter($notifications, fn($n) => $n['status'] == 'failed')) ?> Failed</span>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <?php if (empty($notifications)): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-envelope-open fa-4x mb-4 opacity-25"></i>
                    <h5 class="text-muted">No notifications yet</h5>
                    <p class="text-muted">Notifications will appear here when alerts are triggered</p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($notifications as $notification): ?>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="mb-1">
                                    <?php if ($notification['type'] == 'email'): ?>
                                        <i class="fas fa-envelope text-info"></i> Email
                                    <?php elseif ($notification['type'] == 'push'): ?>
                                        <i class="fas fa-mobile-alt text-success"></i> Push
                                    <?php else: ?>
                                        <i class="fas fa-paper-plane text-primary"></i> Notification
                                    <?php endif; ?>
                                </h6>
                                <small class="text-muted">
                                    <i class="fas fa-clock"></i>
                                    <?= formatDate($notification['created_at'], 'd M Y H:i:s') ?>
                                </small>
                            </div>
                            <div>
                                <?php if ($notification['status'] == 'sent'): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle"></i> Sent
                                    </span>
                                <?php elseif ($notification['status'] == 'failed'): ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle"></i> Failed
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="mb-2">
                            <strong><?= e($notification['title']) ?></strong>
                        </div>
                        
                        <p class="mb-2 small"><?= e($notification['message']) ?></p>
                        
                        <?php if ($notification['status'] == 'failed' && $notification['error_message']): ?>
                            <div class="alert alert-danger alert-sm mb-0 small">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Error:</strong> <?= e($notification['error_message']) ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($notification['sent_at']): ?>
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="fas fa-paper-plane"></i>
                                    Delivered at <?= formatDate($notification['sent_at'], 'd M Y H:i:s') ?>
                                </small>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
