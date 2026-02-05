<?php
/**
 * Financial and Profit Reports
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/Report.php';
require_once '../classes/User.php';

use Classes\Report;
use Classes\User;

User::check(['Admin']);

$title = "Reports";
require_once '../includes/header.php';

$reportObj = new Report();

// Date defaults
$start = $_GET['start'] ?? date('Y-m-01');
$end = $_GET['end'] ?? date('Y-m-d');

$profits = $reportObj->getProfitReport($start, $end);
$daily_data = $reportObj->getDailyProfitData($start, $end);
$cat_data = $reportObj->getSalesByCategory($start, $end);
$top_meds = $reportObj->getTopSellingMedicines($start, $end);
$total_expenses = $reportObj->getTotalExpenses($start, $end);

$total_rev = array_sum(array_column($profits, 'revenue'));
$total_cogs = array_sum(array_column($profits, 'cost'));
$gross_profit = $total_rev - $total_cogs;
$net_profit = $gross_profit - $total_expenses;
?>
<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-calendar-alt me-2"></i> Report Period: <?php echo date('M d', strtotime($start)) . ' - ' . date('M d, Y', strtotime($end)); ?></h5>
            <form method="GET" class="row g-3 align-items-end">
                <input type="hidden" name="view" value="profit">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">START DATE</label>
                    <input type="date" name="start" class="form-control bg-light border-0" value="<?php echo $start; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">END DATE</label>
                    <input type="date" name="end" class="form-control bg-light border-0" value="<?php echo $end; ?>">
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4 fw-bold flex-grow-1 shadow-sm">
                            <i class="fas fa-sync me-2"></i> Update Report
                        </button>
                        <button type="button" class="btn btn-light px-3 shadow-sm" onclick="window.print()">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- 1. Revenue -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-white p-4 rounded-4 h-100 border-start border-4 border-primary">
            <h6 class="text-muted small fw-bold mb-2 text-uppercase tracking-wider">Total Sales (Revenue)</h6>
            <h2 class="fw-bold mb-0 text-primary"><?php echo formatCurrency($total_rev); ?></h2>
            <small class="text-muted">Money coming in</small>
        </div>
    </div>
    <!-- 2. COGS -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-white p-4 rounded-4 h-100 border-start border-4 border-info">
            <h6 class="text-muted small fw-bold mb-2 text-uppercase tracking-wider">Stock Cost (COGS)</h6>
            <h2 class="fw-bold mb-0 text-info"><?php echo formatCurrency($total_cogs); ?></h2>
            <small class="text-muted">What you paid for items</small>
        </div>
    </div>
    <!-- 3. Gross Profit -->
    <div class="col-md-2">
        <div class="card border-0 shadow-sm bg-success text-white p-4 rounded-4 h-100">
            <h6 class="opacity-75 small fw-bold mb-2 text-uppercase tracking-wider">Gross Profit</h6>
            <h2 class="fw-bold mb-0"><?php echo formatCurrency($gross_profit); ?></h2>
            <small class="opacity-75">Sales − Stock Cost</small>
        </div>
    </div>
    <!-- 4. Expenses -->
    <div class="col-md-2">
        <div class="card border-0 shadow-sm bg-danger text-white p-4 rounded-4 h-100">
            <h6 class="opacity-75 small fw-bold mb-2 text-uppercase tracking-wider">Expenses</h6>
            <h2 class="fw-bold mb-0"><?php echo formatCurrency($total_expenses); ?></h2>
            <small class="opacity-75">Rent, Salaries, etc.</small>
        </div>
    </div>
    <!-- 5. Net Profit -->
    <div class="col-md-2">
        <div class="card border-0 shadow-sm bg-dark text-white p-4 rounded-4 h-100">
            <h6 class="opacity-75 small fw-bold mb-2 text-uppercase tracking-wider">Net Profit</h6>
            <h2 class="fw-bold mb-1"><?php echo formatCurrency($net_profit); ?></h2>
            <small class="opacity-75">Final Take-home</small>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info border-0 rounded-4 shadow-sm mb-0 py-3">
            <i class="fas fa-info-circle me-2"></i>
            <strong>How it's calculated:</strong> 
            (Total Sales <strong><?php echo formatCurrency($total_rev); ?></strong>) 
            − (Stock Cost <strong><?php echo formatCurrency($total_cogs); ?></strong>) 
            − (Expenses <strong><?php echo formatCurrency($total_expenses); ?></strong>) 
            = <strong>Net Profit: <?php echo formatCurrency($net_profit); ?></strong>
        </div>
    </div>
</div>

<!-- Visualization Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-4">Financial Performance Trend</h5>
            <canvas id="profitTrendChart" height="150"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <h5 class="fw-bold mb-4">Sales by Category</h5>
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-4">Top 5 Selling Medicines (By Quantity)</h5>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <canvas id="topMedsChart" height="200"></canvas>
                </div>
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless">
                            <thead>
                                <tr class="text-muted small">
                                    <th>MEDICINE</th>
                                    <th class="text-end">QTY SOLD</th>
                                    <th class="text-end">REVENUE</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($top_meds as $med): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo $med['name']; ?></td>
                                    <td class="text-end"><?php echo $med['total_sold']; ?></td>
                                    <td class="text-end fw-bold text-primary"><?php echo formatCurrency($med['revenue']); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 border-0">
        <h5 class="fw-bold mb-0">Detailed Transaction Analysis</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4">Date</th>
                        <th>Invoice</th>
                        <th class="text-end">Revenue</th>
                        <th class="text-end">Cost</th>
                        <th class="text-end">Net Profit</th>
                        <th class="text-center">Margin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($profits)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No transactions found for the selected period.</td></tr>
                    <?php else: ?>
                        <?php foreach($profits as $row): 
                            $margin = ($row['revenue'] > 0) ? ($row['profit'] / $row['revenue']) * 100 : 0;
                        ?>
                        <tr>
                            <td class="px-4 small"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            <td class="fw-bold text-primary"><?php echo $row['invoice_number']; ?></td>
                            <td class="text-end fw-bold"><?php echo formatCurrency($row['revenue']); ?></td>
                            <td class="text-end text-muted small"><?php echo formatCurrency($row['cost']); ?></td>
                            <td class="text-end text-success fw-bold"><?php echo formatCurrency($row['profit']); ?></td>
                            <td class="text-center">
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">
                                    <?php echo round($margin, 1); ?>%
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
    // 1. Profit Trend Chart
    const trendCtx = document.getElementById('profitTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_map(fn($d) => date('M d', strtotime($d['date'])), $daily_data)); ?>,
            datasets: [
                {
                    label: 'Revenue',
                    data: <?php echo json_encode(array_column($daily_data, 'revenue')); ?>,
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.05)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Net Profit',
                    data: <?php echo json_encode(array_column($daily_data, 'profit')); ?>,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.05)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Category Chart
    const catCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(catCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_column($cat_data, 'category_name')); ?>,
            datasets: [{
                data: <?php echo json_encode(array_column($cat_data, 'total_revenue')); ?>,
                backgroundColor: [
                    '#0d6efd', '#198754', '#ffc107', '#0dcaf0', '#dc3545', '#6610f2', '#fd7e14'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            }
        }
    });

    // 3. Top Meds Chart
    const medCtx = document.getElementById('topMedsChart').getContext('2d');
    new Chart(medCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_column($top_meds, 'name')); ?>,
            datasets: [{
                label: 'Quantity Sold',
                data: <?php echo json_encode(array_column($top_meds, 'total_sold')); ?>,
                backgroundColor: 'rgba(13, 110, 253, 0.8)',
                borderRadius: 8
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, grid: { display: false } },
                y: { grid: { display: false } }
            }
        }
    });
});
</script>

<style>
@media print {
    #sidebar, .top-navbar, form, .btn-primary, .btn-light { display: none !important; }
    #content { margin-left: 0 !important; padding: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #eee !important; margin-bottom: 20px !important; }
    canvas { max-width: 100% !important; height: auto !important; }
}
</style>

<?php require_once '../includes/footer.php'; ?>

