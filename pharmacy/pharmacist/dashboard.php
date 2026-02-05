<?php
/**
 * Pharmacist Dashboard
 */
require_once '../config/Database.php';
require_once '../classes/Medicine.php';

use Classes\Medicine;



$title = "Dashboard";
require_once '../includes/header.php';

$medObj = new Medicine();

$low_stock = $medObj->getLowStock();
$expired = $medObj->getExpiredBatches();
$near_expiry = $medObj->getNearExpiryBatches(30);
$all_meds_count = count($medObj->getAll());
?>

<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card dashboard-card bg-white p-3">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-info text-white">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <div class="ms-3">
                    <div class="card-title-sm">Total Items</div>
                    <h3 class="mb-0 fw-bold"><?php echo $all_meds_count; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card dashboard-card bg-white p-3">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-warning text-dark">
                    <i class="fas fa-triangle-exclamation"></i>
                </div>
                <div class="ms-3">
                    <div class="card-title-sm">Reorder Now</div>
                    <h3 class="mb-0 fw-bold text-danger"><?php echo count($low_stock); ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card dashboard-card bg-white p-3">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-danger text-white">
                    <i class="fas fa-calendar-xmark"></i>
                </div>
                <div class="ms-3">
                    <div class="card-title-sm">Expired Drugs</div>
                    <h3 class="mb-0 fw-bold text-danger"><?php echo count($expired); ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-lg-3">
        <div class="card dashboard-card bg-white p-3">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-primary text-white">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="ms-3">
                    <div class="card-title-sm">Near Expiry</div>
                    <h3 class="mb-0 fw-bold"><?php echo count($near_expiry); ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Low Stock Alert</h5>
                <span class="badge bg-danger">Critical</span>
            </div>
            <div class="card-body px-4">
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr class="text-muted small"><th>DRUG NAME</th><th class="text-center">QTY</th><th>ACTION</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach(array_slice($low_stock, 0, 10) as $row): ?>
                            <tr>
                                <td class="fw-bold"><?php echo $row['name']; ?></td>
                                <td class="text-center"><span class="badge bg-danger bg-opacity-10 text-danger rounded-pill"><?php echo $row['total_quantity']; ?></span></td>
                                <td><a href="#" class="btn btn-sm btn-link text-primary text-decoration-none p-0">Restock</a></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($low_stock)): ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted small">No low stock items. Everything looks good!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Immediate Expiry Alerts</h5>
                <span class="badge bg-warning text-dark">30 Days</span>
            </div>
            <div class="card-body px-4">
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr class="text-muted small"><th>DRUG / BATCH</th><th class="text-center">EXPIRY</th><th>DAYS</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach(array_slice($near_expiry, 0, 10) as $row): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?php echo $row['name']; ?></div>
                                    <small class="text-muted">#<?php echo $row['batch_number']; ?></small>
                                </td>
                                <td class="text-center small"><?php echo date('M d, Y', strtotime($row['expiry_date'])); ?></td>
                                <td class="text-center"><span class="badge bg-warning text-dark rounded-pill"><?php echo $row['days_left']; ?>d</span></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($near_expiry)): ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted small">No medicine records near expiry.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
