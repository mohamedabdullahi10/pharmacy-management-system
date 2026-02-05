<?php
/**
 * Pharmacist Stock & Expiry Alerts
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/Medicine.php';

use Classes\Medicine;

$title = "Alerts";
require_once '../includes/header.php';

$medObj = new Medicine();
$low_stock = $medObj->getLowStock();
$expired = $medObj->getExpiredBatches();
$near_expiry = $medObj->getNearExpiryBatches(30);
?>

<div class="row g-4 mb-4">
    <div class="col-12">
        <h4 class="fw-bold mb-0">Critical Alerts & Notifications</h4>
        <p class="text-muted small">Monitor products that need immediate attention</p>
    </div>
</div>

<div class="row g-4">
    <!-- Low Stock Section -->
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="card-header bg-danger text-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-triangle-exclamation me-2"></i> Low Stock Alert</h5>
                <span class="badge bg-white text-danger fw-bold"><?php echo count($low_stock); ?> Items</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="bg-light">
                                <th class="ps-4">Medicine Name</th>
                                <th class="text-center">Current Qty</th>
                                <th class="text-center">Min Level</th>
                                <th class="text-end pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($low_stock as $row): ?>
                            <tr>
                                <td class="ps-4 fw-bold"><?php echo $row['name']; ?></td>
                                <td class="text-center"><span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3"><?php echo $row['total_quantity']; ?></span></td>
                                <td class="text-center text-muted small"><?php echo $row['min_stock_level']; ?></td>
                                <td class="text-end pe-4">
                                    <span class="small fw-bold text-danger">Reorder Required</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($low_stock)): ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted">All products have sufficient stock.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Expired Section -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-dark text-white py-3 border-0">
                <h5 class="fw-bold mb-0"><i class="fas fa-calendar-xmark me-2"></i> Expired Batches</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="bg-light small font-weight-bold">
                                <th class="ps-4">Batch / Drug</th>
                                <th class="text-center">Expiry</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($expired as $row): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo $row['name']; ?></div>
                                    <div class="small text-muted">#<?php echo $row['batch_number']; ?></div>
                                </td>
                                <td class="text-center text-danger fw-bold small"><?php echo date('M d, Y', strtotime($row['expiry_date'])); ?></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($expired)): ?>
                                <tr><td colspan="3" class="text-center py-5 text-muted small">No expired products found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Near Expiry Section -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-warning text-dark py-3 border-0">
                <h5 class="fw-bold mb-0"><i class="fas fa-hourglass-half me-2"></i> Expiring Soon (30 Days)</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="bg-light small font-weight-bold">
                                <th class="ps-4">Batch / Drug</th>
                                <th class="text-center">Days Left</th>
                                <th class="text-end pe-4">Expiry</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($near_expiry as $row): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo $row['name']; ?></div>
                                    <div class="small text-muted">#<?php echo $row['batch_number']; ?></div>
                                </td>
                                <td class="text-center"><span class="badge bg-warning text-dark px-3 rounded-pill"><?php echo $row['days_left']; ?>d</span></td>
                                <td class="text-end pe-4 small"><?php echo date('M d, Y', strtotime($row['expiry_date'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($near_expiry)): ?>
                                <tr><td colspan="3" class="text-center py-5 text-muted small">No immediate expiries.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
