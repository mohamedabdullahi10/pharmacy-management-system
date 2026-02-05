<?php
/**
 * Login Page
 */
require_once '../config/app.php';
require_once '../config/Database.php';
require_once '../classes/AuditLog.php';
require_once '../classes/User.php';

use Classes\User;



$userObj = new User();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    $dashboard = strtolower($_SESSION['role_name']);
    header("Location: " . BASE_URL . $dashboard . "/dashboard.php");
    exit();
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = cleanInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $result = $userObj->login($email, $password);
        if ($result === true) {
            $dashboard = strtolower($_SESSION['role_name']);
            header("Location: " . BASE_URL . $dashboard . "/dashboard.php");
            exit();
        } else if ($result === 'locked') {
            $seconds = $_SESSION['lockout_time'] ?? LOGIN_LOCKOUT_TIME;
            $error = "System Locked! Too many failed attempts. Please try again in $seconds seconds.";
        } else {
            $error = "Invalid email or password / Account inactive.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | <?php echo APP_NAME; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('../assets/img/login_bg.png') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            position: relative;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }
        .container {
            position: relative;
            z-index: 2;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
        }
        .login-header {
            background: #f8f9fa;
            padding: 40px 40px 20px;
            text-align: center;
        }
        .login-header i {
            font-size: 50px;
            color: #0d6efd;
            margin-bottom: 20px;
        }
        .login-body {
            padding: 20px 40px 40px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            background: #f1f3f5;
            border: none;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
            background: #fff;
            border: 1px solid #0d6efd;
        }
        .btn-primary {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            background: #0d6efd;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f1f3f5;
            border: none;
            color: #adb5bd;
        }
        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="login-card animate__animated animate__fadeIn">
        <div class="login-header">
            <i class="fas fa-prescription-bottle-medical"></i>
            <h3 class="fw-bold text-dark"><?php echo APP_NAME; ?></h3>
        </div>
        <div class="login-body">
            <?php if($error): ?>
                <div class="alert alert-danger border-0 small py-2 mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">EMAIL ADDRESS</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required value="admin@pharmacy.com">
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">PASSWORD</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required value="password123">
                    </div>
                </div>
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary">
                        Sign In <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
            <div class="text-center mt-4">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
