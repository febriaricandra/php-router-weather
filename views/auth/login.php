<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Campus Air Quality Monitor</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }
        
        .login-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .login-right {
            padding: 60px 40px;
        }
        
        .btn-google {
            background-color: #4285f4;
            color: white;
            border: none;
        }
        
        .btn-google:hover {
            background-color: #357ae8;
            color: white;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="row g-0">
            <!-- Left side -->
            <div class="col-md-5 login-left">
                <div>
                    <h1 class="mb-4">
                        <i class="fas fa-wind"></i><br>
                        Campus Air Quality
                    </h1>
                    <p class="lead">Monitor air quality across campus locations in real-time</p>
                    <ul class="list-unstyled mt-4">
                        <li class="mb-3"><i class="fas fa-check-circle"></i> Real-time AQI monitoring</li>
                        <li class="mb-3"><i class="fas fa-check-circle"></i> Smart alerts & notifications</li>
                        <li class="mb-3"><i class="fas fa-check-circle"></i> Historical data analysis</li>
                        <li class="mb-3"><i class="fas fa-check-circle"></i> Interactive visualizations</li>
                    </ul>
                </div>
            </div>
            
            <!-- Right side -->
            <div class="col-md-7 login-right">
                <h2 class="mb-4">Welcome Back!</h2>
                
                <?php if ($message = flash('error')): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?= $message ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($message = flash('success')): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle"></i> <?= e($message) ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?= base_url('auth/login') ?>">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email or Username</label>
                        <input type="text" class="form-control form-control-lg" id="email" name="email" 
                               value="<?= old('email') ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control form-control-lg" id="password" name="password" required>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
                
                <div class="text-center mb-3">
                    <span class="text-muted">or</span>
                </div>
                
                <?php if (GOOGLE_CLIENT_ID): ?>
                <a href="<?= base_url('auth/google') ?>" class="btn btn-google btn-lg w-100 mb-3">
                    <i class="fab fa-google"></i> Sign in with Google
                </a>
                <?php endif; ?>
                
                <div class="text-center mt-4">
                    <p>Don't have an account? <a href="<?= base_url('auth/register') ?>">Register here</a></p>
                </div>
                
                <div class="alert alert-info mt-4">
                    <strong>Demo Credentials:</strong><br>
                    Admin: <code>admin@campus.ac.id</code> / <code>password123</code><br>
                    Staff: <code>staff1@campus.ac.id</code> / <code>password123</code><br>
                    Student: <code>student1@campus.ac.id</code> / <code>password123</code>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php clearOldInput(); ?>
