<?php
/**
 * Shared Dashboard Header
 */
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/AuditLog.php';
require_once __DIR__ . '/../classes/User.php';

use Classes\User;


User::check(); // Ensure user is logged in

$current_role = strtolower($_SESSION['role_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Dashboard'; ?> | <?php echo APP_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --success-color: #198754;
            --info-color: #0dcaf0;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --sidebar-width: 260px;
            --top-nav-height: 70px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fa;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #ffffff;
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
            z-index: 1001;
            overflow-y: auto;
        }

        #sidebar::-webkit-scrollbar {
            width: 5px;
        }
        #sidebar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        #sidebar::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }
        #sidebar::-webkit-scrollbar-thumb:hover {
            background: #aaa;
        }

        .sidebar-header {
            height: var(--top-nav-height);
            display: flex;
            align-items: center;
            padding: 0 25px;
            border-bottom: 1px solid #f0f0f0;
        }

        .sidebar-header h4 {
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
            letter-spacing: -0.5px;
        }

        .nav-link {
            padding: 12px 25px;
            color: #555;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }

        .nav-link:hover {
            color: var(--primary-color);
            background: rgba(13, 110, 253, 0.05);
        }

        .nav-link.active {
            color: var(--primary-color);
            background: rgba(13, 110, 253, 0.1);
            border-left: 4px solid var(--primary-color);
        }

        .nav-link i {
            width: 25px;
            font-size: 1.1rem;
            margin-right: 12px;
        }

        /* Content Area */
        #content {
            margin-left: var(--sidebar-width);
            transition: all 0.3s;
            min-height: 100vh;
            padding-top: var(--top-nav-height);
        }

        /* Top Navbar */
        .top-navbar {
            height: var(--top-nav-height);
            background: #ffffff;
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dashboard-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.04);
            transition: transform 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .card-title-sm {
            font-size: 0.85rem;
            text-transform: uppercase;
            font-weight: 600;
            color: #888;
            margin-bottom: 5px;
        }

        .table-custom {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.04);
        }

        .table-custom thead {
            background: #f8f9fa;
        }

        .table-custom th {
            font-weight: 600;
            color: #555;
            padding: 15px 20px;
        }

        .table-custom td {
            padding: 15px 20px;
            vertical-align: middle;
        }

        .badge-pill {
            border-radius: 50px;
            padding: 5px 15px;
            font-weight: 500;
        }

        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        @media (max-width: 992px) {
            #sidebar { left: -260px; }
            #content { margin-left: 0; }
            .top-navbar { left: 0; }
            #sidebar.active { left: 0; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div id="sidebar">
    <div class="sidebar-header">
        <h4><i class="fas fa-pills me-2"></i> Kulan Pharmacy</h4>
    </div>
    <div class="sidebar-body py-4">
        <div class="px-4 py-2 small fw-bold text-muted text-uppercase mb-2">Main Menu</div>
        
        <?php if($current_role === 'admin'): ?>
            <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="nav-link <?php echo ($title === 'Dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>admin/pos.php" class="nav-link <?php echo ($title === 'New Sale') ? 'active' : ''; ?>">
                <i class="fas fa-cart-plus"></i> New Sale
            </a>
            <a href="<?php echo BASE_URL; ?>admin/medicines.php" class="nav-link <?php echo ($title === 'Medicines') ? 'active' : ''; ?>">
                <i class="fas fa-prescription-bottle-medical"></i> Medicines
            </a>
            <a href="<?php echo BASE_URL; ?>admin/categories.php" class="nav-link <?php echo ($title === 'Categories') ? 'active' : ''; ?>">
                <i class="fas fa-tags"></i> Categories
            </a>
            <a href="<?php echo BASE_URL; ?>admin/suppliers.php" class="nav-link <?php echo ($title === 'Suppliers') ? 'active' : ''; ?>">
                <i class="fas fa-truck-field"></i> Suppliers
            </a>
            <a href="<?php echo BASE_URL; ?>admin/purchases.php" class="nav-link <?php echo ($title === 'Purchases') ? 'active' : ''; ?>">
                <i class="fas fa-box-open"></i> Stock Purchases
            </a>
            <a href="<?php echo BASE_URL; ?>admin/adjustments.php" class="nav-link <?php echo ($title === 'Stock Adjustments') ? 'active' : ''; ?>">
                <i class="fas fa-sliders"></i> Stock Adjustments
            </a>
            <a href="<?php echo BASE_URL; ?>admin/debts.php" class="nav-link <?php echo ($title === 'Customer Debts') ? 'active' : ''; ?>">
                <i class="fas fa-hand-holding-dollar"></i> Customer Debts
            </a>
            <a href="<?php echo BASE_URL; ?>admin/expenses.php" class="nav-link <?php echo ($title === 'Expenses') ? 'active' : ''; ?>">
                <i class="fas fa-wallet"></i> Expenses
            </a>
            <a href="<?php echo BASE_URL; ?>admin/sales.php" class="nav-link <?php echo ($title === 'Sales History') ? 'active' : ''; ?>">
                <i class="fas fa-file-invoice-dollar"></i> Sales History
            </a>
            <a href="<?php echo BASE_URL; ?>admin/users.php" class="nav-link <?php echo ($title === 'Users') ? 'active' : ''; ?>">
                <i class="fas fa-users-gear"></i> User Accounts
            </a>
            <a href="<?php echo BASE_URL; ?>admin/reports.php" class="nav-link <?php echo ($title === 'Reports') ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i> Financial Reports
            </a>
            <a href="<?php echo BASE_URL; ?>admin/logs.php" class="nav-link <?php echo ($title === 'Logs') ? 'active' : ''; ?>">
                <i class="fas fa-list-check"></i> Audit Logs
            </a>
            
            <div class="px-4 py-2 small fw-bold text-muted text-uppercase mb-2 mt-3">Account</div>
            <a href="<?php echo BASE_URL; ?>admin/profile.php" class="nav-link <?php echo ($title === 'My Profile') ? 'active' : ''; ?>">
                <i class="fas fa-user-circle"></i> My Profile
            </a>

        <?php elseif($current_role === 'pharmacist'): ?>
            <a href="<?php echo BASE_URL; ?>pharmacist/dashboard.php" class="nav-link <?php echo ($title === 'Dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>pharmacist/inventory.php" class="nav-link <?php echo ($title === 'Inventory') ? 'active' : ''; ?>">
                <i class="fas fa-boxes-stacked"></i> Inventory
            </a>
            <a href="<?php echo BASE_URL; ?>admin/purchases.php" class="nav-link <?php echo ($title === 'Purchases') ? 'active' : ''; ?>">
                <i class="fas fa-box-open"></i> Stock Purchases
            </a>
            <a href="<?php echo BASE_URL; ?>admin/adjustments.php" class="nav-link <?php echo ($title === 'Stock Adjustments') ? 'active' : ''; ?>">
                <i class="fas fa-sliders"></i> Stock Adjustments
            </a>
            <a href="<?php echo BASE_URL; ?>pharmacist/alerts.php" class="nav-link <?php echo ($title === 'Alerts') ? 'active' : ''; ?>">
                <i class="fas fa-bell"></i> Stock Alerts
            </a>
            
            <div class="px-4 py-2 small fw-bold text-muted text-uppercase mb-2 mt-3">Account</div>
            <a href="<?php echo BASE_URL; ?>pharmacist/profile.php" class="nav-link <?php echo ($title === 'My Profile') ? 'active' : ''; ?>">
                <i class="fas fa-user-circle"></i> My Profile
            </a>

        <?php elseif($current_role === 'cashier'): ?>
            <a href="<?php echo BASE_URL; ?>cashier/dashboard.php" class="nav-link <?php echo ($title === 'Dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>cashier/pos.php" class="nav-link <?php echo ($title === 'POS') ? 'active' : ''; ?>">
                <i class="fas fa-cash-register"></i> New Sale
            </a>
            <a href="<?php echo BASE_URL; ?>cashier/history.php" class="nav-link <?php echo ($title === 'History') ? 'active' : ''; ?>">
                <i class="fas fa-receipt"></i> Sales History
            </a>
            <a href="<?php echo BASE_URL; ?>admin/debts.php" class="nav-link <?php echo ($title === 'Customer Debts') ? 'active' : ''; ?>">
                <i class="fas fa-hand-holding-dollar"></i> Customer Debts
            </a>
            
            <div class="px-4 py-2 small fw-bold text-muted text-uppercase mb-2 mt-3">Account</div>
            <a href="<?php echo BASE_URL; ?>cashier/profile.php" class="nav-link <?php echo ($title === 'My Profile') ? 'active' : ''; ?>">
                <i class="fas fa-user-circle"></i> My Profile
            </a>
        <?php endif; ?>

        <hr class="mx-4 my-4 opacity-10">
        
        <a href="<?php echo BASE_URL; ?>auth/logout.php" class="nav-link text-danger">
            <i class="fas fa-right-from-bracket"></i> Logout
        </a>
    </div>
</div>

<!-- Main Content Area -->
<div id="content">
    <!-- Top Navbar -->
    <div class="top-navbar">
        <div class="d-flex align-items-center">
            <button class="btn btn-light d-lg-none me-3" id="sidebarCollapse">
                <i class="fas fa-bars"></i>
            </button>
            <h5 class="m-0 fw-bold d-none d-md-block"><?php echo $title ?? 'Control Panel'; ?></h5>
        </div>
        
        <div class="d-flex align-items-center">
            <div class="me-3 text-end d-none d-sm-block">
                <div class="small fw-bold lh-1"><?php echo $_SESSION['full_name']; ?></div>
                <div class="small text-muted" style="font-size: 0.75rem;"><?php echo $_SESSION['role_name']; ?></div>
            </div>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="profileDropdown" data-bs-toggle="dropdown">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name']); ?>&background=0d6efd&color=fff" class="profile-img border border-2 border-white shadow-sm" alt="Profile">
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item py-2" href="<?php echo BASE_URL . $current_role; ?>/profile.php"><i class="fas fa-user-circle me-2"></i> My Profile</a></li>
                    <li><a class="dropdown-item py-2" href="<?php echo BASE_URL . $current_role; ?>/profile.php"><i class="fas fa-cog me-2"></i> Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 text-danger" href="<?php echo BASE_URL; ?>auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="container-fluid p-4">
        <?php displayFlash(); ?>
