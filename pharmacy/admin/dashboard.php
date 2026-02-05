<?php
/**
 * Admin Dashboard
 */
require_once '../config/Database.php';
require_once '../classes/Medicine.php';
require_once '../classes/Sale.php';
require_once '../classes/Report.php';

use Classes\Medicine;
use Classes\Sale;
use Classes\Report;



$title = "Dashboard";
require_once '../includes/header.php';

$medObj = new Medicine();
$saleObj = new Sale();
$reportObj = new Report();

// Fetch summary stats
$total_meds = count($medObj->getAll());
$daily_stats = $saleObj->getSalesSummary('today');
$monthly_stats = $saleObj->getSalesSummary('month');
$low_stock_count = count($medObj->getLowStock());
$expired_count = count($medObj->getExpiredBatches());
$recent_sales = $saleObj->getRecentSales(5);

// Chart data
$chart_data = $reportObj->getSalesChartData();
?>

<div class="row g-4 mb-4">
    <!-- Total Medicines -->
    <div class="col-md-6 col-lg-3">
        <a href="medicines.php" class="text-decoration-none border-0">
            <div class="card dashboard-card p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary text-white">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="ms-3">
                        <div class="card-title-sm text-secondary">Total Medicines</div>
                        <h3 class="mb-0 fw-bold text-dark"><?php echo $total_meds; ?></h3>
                    </div>
                </div>
            </div>
        </a>
    </div>
    
    <!-- Today's Sales -->
    <div class="col-md-6 col-lg-3">
        <a href="sales.php" class="text-decoration-none border-0">
            <div class="card dashboard-card p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success text-white">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <div class="ms-3">
                        <div class="card-title-sm text-secondary">Today's Sales</div>
                        <h3 class="mb-0 fw-bold text-dark"><?php echo formatCurrency($daily_stats['total'] ?? 0); ?></h3>
                    </div>
                </div>
            </div>
        </a>
    </div>
    
    <!-- Low Stock -->
    <div class="col-md-6 col-lg-3">
        <a href="medicines.php?filter=low" class="text-decoration-none border-0">
            <div class="card dashboard-card p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-warning text-dark">
                        <i class="fas fa-triangle-exclamation"></i>
                    </div>
                    <div class="ms-3">
                        <div class="card-title-sm text-secondary">Low Stock Items</div>
                        <h3 class="mb-0 fw-bold <?php echo ($low_stock_count > 0) ? 'text-danger' : 'text-dark'; ?>">
                            <?php echo $low_stock_count; ?>
                        </h3>
                    </div>
                </div>
            </div>
        </a>
    </div>

    
    <!-- Expired -->
    <div class="col-md-6 col-lg-3">
        <a href="expired.php" class="text-decoration-none border-0">
            <div class="card dashboard-card p-3 h-100">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-danger text-white">
                        <i class="fas fa-calendar-xmark"></i>
                    </div>
                    <div class="ms-3">
                        <div class="card-title-sm">Expired Batches</div>
                        <h3 class="mb-0 fw-bold <?php echo ($expired_count > 0) ? 'text-danger' : ''; ?>">
                            <?php echo $expired_count; ?>
                        </h3>
                    </div>
                </div>
            </div>
        </a>
    </div>

</div>

<div class="row g-4">
    <!-- Sales Chart -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-4">Revenue Trend (Last 7 Days)</h5>
            <canvas id="salesChart" height="120"></canvas>
        </div>
    </div>
    
    <!-- Monthly Target Card -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-primary text-white h-100">
            <h5 class="fw-bold mb-2">Monthly Overview</h5>
            <p class="small opacity-75">Transactions: <?php echo $monthly_stats['count'] ?? 0; ?></p>
            <div class="my-4">
                <div class="card-title-sm text-white opacity-75">Total Revenue</div>
                <h2 class="fw-bold"><?php echo formatCurrency($monthly_stats['total'] ?? 0); ?></h2>
            </div>
            <div class="mt-auto">
                <a href="reports.php" class="btn btn-light w-100 fw-bold">Detailed Reports</a>
            </div>
        </div>
    </div>
    
    <!-- Recent Sales Table -->
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Recent Transactions</h5>
                <a href="sales.php" class="btn btn-sm btn-outline-primary px-3">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Invoice</th>
                                <th>Date</th>
                                <th>Customer</th>
                                <th>Cashier</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_sales as $sale): ?>
                            <tr>
                                <td class="fw-bold text-primary"><?php echo $sale['invoice_number']; ?></td>
                                <td class="small text-muted"><?php echo date('M d, Y H:i', strtotime($sale['created_at'])); ?></td>
                                <td><?php echo $sale['customer_name']; ?></td>
                                <td><?php echo $sale['cashier']; ?></td>
                                <td class="text-end fw-bold"><?php echo formatCurrency($sale['final_amount']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($recent_sales)): ?>
                            <tr><td colspan="5" class="text-center py-4 text-muted">No transactions recorded yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        const labels = <?php echo json_encode(array_column($chart_data, 'date')); ?>;
        const totals = <?php echo json_encode(array_column($chart_data, 'total')); ?>;
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels.length ? labels : ['No Data'],
                datasets: [{
                    label: 'Daily Revenue',
                    data: totals.length ? totals : [0],
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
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
                    y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>

<?php require_once '../includes/footer.php'; ?>
