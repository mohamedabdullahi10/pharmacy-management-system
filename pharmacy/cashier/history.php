<?php

require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/Sale.php';
require_once '../classes/AuditLog.php';

use Classes\Sale;

$title = "History";
require_once '../includes/header.php';

$saleObj = new Sale();
// Fetch only this cashier's sales directly from DB
$cashier_sales = $saleObj->getRecentSales(100, $_SESSION['user_id']);

// Prepare chart data for cashier (last 7 days of their own sales)
$cashier_id = $_SESSION['user_id'];
$query = "SELECT DATE_FORMAT(created_at, '%M %d') as date, SUM(final_amount) as total, COUNT(*) as txn_count
          FROM sales 
          WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
          AND user_id = :id
          GROUP BY DATE(created_at) 
          ORDER BY created_at ASC";
$stmt = Database::getInstance()->getConnection()->prepare($query);
$stmt->execute([':id' => $cashier_id]);
$chart_raw = $stmt->fetchAll();

$total_revenue = array_sum(array_column($cashier_sales, 'final_amount'));
$total_txns = count($cashier_sales);
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Your Sales History</h4>
    <div>
        <button class="btn btn-primary shadow-sm px-4 rounded-pill" onclick="window.print()">
            <i class="fas fa-print me-2"></i> Print History
        </button>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
            <h6 class="text-muted small fw-bold mb-3 text-uppercase">Performance Summary</h6>
            <div class="mb-3">
                <div class="small text-muted">Total Revenue (Last 100)</div>
                <h3 class="fw-bold text-primary mb-0"><?php echo formatCurrency($total_revenue); ?></h3>
            </div>
            <div>
                <div class="small text-muted">Total Transactions</div>
                <h4 class="fw-bold mb-0"><?php echo $total_txns; ?></h4>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
            <h6 class="text-muted small fw-bold mb-3 text-uppercase">Sales Trend (Last 7 Days)</h6>
            <canvas id="cashierTrendChart" height="100"></canvas>
        </div>
    </div>
</div>


<div class="card table-custom border-0 border-top border-4 border-primary">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Date & Time</th>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">Total Amount</th>
                        <th class="text-center">Method</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($cashier_sales)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">You haven't processed any sales yet.</td></tr>
                    <?php else: ?>
                        <?php foreach($cashier_sales as $sale): ?>
                        <tr>
                            <td class="ps-4 small text-muted"><?php echo date('M d, Y - H:i', strtotime($sale['created_at'])); ?></td>
                            <td class="fw-bold text-primary"><?php echo $sale['invoice_number']; ?></td>
                            <td class="small"><?php echo $sale['customer_name']; ?></td>
                            <td class="text-end text-muted small"><?php echo $sale['discount_percentage']; ?>%</td>
                            <td class="text-end fw-bold text-success"><?php echo formatCurrency($sale['final_amount']); ?></td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-3 rounded-pill small">
                                    <?php echo strtoupper($sale['payment_method']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('cashierTrendChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_column($chart_raw, 'date')); ?>,
            datasets: [{
                label: 'Revenue',
                data: <?php echo json_encode(array_column($chart_raw, 'total')); ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.05)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f8f9fa' } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>

