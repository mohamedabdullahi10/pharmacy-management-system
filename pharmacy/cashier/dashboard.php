<?php
/**
 * Cashier Dashboard
 */
require_once '../config/Database.php';
require_once '../classes/Sale.php';

use Classes\Sale;



$title = "Dashboard";
require_once '../includes/header.php';

$saleObj = new Sale();
$daily_stats = $saleObj->getSalesSummary('today', $_SESSION['user_id']);
$recent_sales = $saleObj->getRecentSales(5, $_SESSION['user_id']);
?>

<div class="row mb-5">
    <div class="col-12 text-center py-4">
        <h2 class="fw-bold text-dark">Welcome back, <?php echo explode(' ', $_SESSION['full_name'])[0]; ?>!</h2>
        <p class="text-muted">You are currently logged into the Billing Terminal</p>
        <div class="mt-4">
            <a href="pos.php" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow fw-bold">
                <i class="fas fa-plus-circle me-2"></i> START NEW SALE
            </a>
        </div>
    </div>
</div>

<div class="row g-4 justify-content-center mb-4">
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <div class="stat-icon bg-success text-white mx-auto mb-3">
                <i class="fas fa-sack-dollar"></i>
            </div>
            <h6 class="text-muted small fw-bold mb-1">YOUR SALES TODAY</h6>
            <h2 class="fw-bold mb-0 text-success"><?php echo formatCurrency($daily_stats['total'] ?? 0); ?></h2>
        </div>
    </div>
    
    <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <div class="stat-icon bg-primary text-white mx-auto mb-3">
                <i class="fas fa-receipt"></i>
            </div>
            <h6 class="text-muted small fw-bold mb-1">TRANSACTIONS COMPLETED</h6>
            <h2 class="fw-bold mb-0 text-primary"><?php echo $daily_stats['count'] ?? 0; ?></h2>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="fw-bold mb-0 ps-2">Your Recent Transactions</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Invoice</th>
                                <th>Timestamp</th>
                                <th>Customer</th>
                                <th class="text-end pe-4">Final Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_sales as $sale): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-primary"><?php echo $sale['invoice_number']; ?></td>
                                <td class="small text-muted"><?php echo date('H:i', strtotime($sale['created_at'])); ?></td>
                                <td><?php echo $sale['customer_name']; ?></td>
                                <td class="text-end pe-4 fw-bold"><?php echo formatCurrency($sale['final_amount']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($recent_sales)): ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">No sales completed during this session.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
