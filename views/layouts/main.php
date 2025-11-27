<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Campus Air Quality Monitor' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #667eea;
            --primary-dark: #764ba2;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --sidebar-bg-start: #2c3e50;
            --sidebar-bg-end: #34495e;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--sidebar-bg-start) 0%, var(--sidebar-bg-end) 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar .brand {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar .brand h4 {
            color: white;
            margin: 0;
            font-weight: 600;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 14px 20px;
            margin: 3px 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
            font-weight: 600;
        }
        
        .sidebar .user-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.1);
        }
        
        .main-content {
            margin-left: 250px;
            min-height: 100vh;
        }
        
        .page-header {
            background: white;
            padding: 20px 30px;
            margin: 0 -15px 30px -15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .page-header h1 {
            margin: 0;
            font-size: 1.75rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .stat-card {
            border-radius: 12px;
            padding: 25px;
            color: white;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        
        .stat-card.primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card.success { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
        .stat-card.warning { background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%); }
        .stat-card.danger { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); }
        .stat-card.info { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); }
        
        .stat-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-card .icon {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 3rem;
            opacity: 0.2;
        }
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid #f8f9fa;
            padding: 20px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .aqi-card {
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            background: white;
            margin-bottom: 20px;
        }
        
        .aqi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
        
        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .chart-wrapper {
            position: relative;
            height: 300px;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            color: #495057;
        }
        
        .btn {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 500;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            
            .sidebar .user-info {
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="<?= auth() ? 'd-flex' : '' ?>">
        <?php if (auth()): ?>
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="brand text-center">
                    <h4>
                        <i class="fas fa-wind"></i> Campus Air Quality
                    </h4>
                </div>
                
                <nav class="nav flex-column mt-3">
                    <a class="nav-link <?= ($_SERVER['REQUEST_URI'] == '/dashboard' || $_SERVER['REQUEST_URI'] == '/') ? 'active' : '' ?>" 
                       href="<?= base_url('dashboard') ?>">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/air-quality') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('air-quality') ?>">
                        <i class="fas fa-chart-line"></i> Air Quality
                    </a>
                    
                    <?php if (\App\Core\Session::getUserRole() !== 'student'): ?>
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/locations') !== false ? 'active' : '' ?>" 
                           href="<?= base_url('locations') ?>">
                            <i class="fas fa-map-marker-alt"></i> Locations
                        </a>
                        <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/users') !== false ? 'active' : '' ?>" 
                           href="<?= base_url('users') ?>">
                            <i class="fas fa-users"></i> Users
                        </a>
                    <?php endif; ?>
                    
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/analytics') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('analytics') ?>">
                        <i class="fas fa-chart-bar"></i> Analytics
                    </a>
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/alerts') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('alerts') ?>">
                        <i class="fas fa-bell"></i> Alerts
                    </a>
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/notifications') !== false ? 'active' : '' ?>" 
                       href="<?= base_url('notifications') ?>">
                        <i class="fas fa-envelope"></i> Notifications
                    </a>
                </nav>
                
                <div class="user-info">
                    <p class="text-muted small mb-1">Logged in as:</p>
                    <p class="mb-2"><strong><?= e(\App\Core\Session::get('user_data')['full_name'] ?? 'User') ?></strong></p>
                    <p class="text-muted small mb-3"><?= e(\App\Core\Session::getUserRole()) ?></p>
                    <a href="<?= base_url('auth/logout') ?>" class="btn btn-sm btn-outline-light w-100">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="main-content flex-grow-1">
                <div class="container-fluid p-4">
                    <?php if ($message = flash('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> <?= e($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($message = flash('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?= e($message) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($content)): ?>
                        <?= $content ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <?php if (isset($content)): ?>
                <?= $content ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>
