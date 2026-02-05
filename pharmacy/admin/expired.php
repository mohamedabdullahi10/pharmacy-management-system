<?php
/**
 * View Expired Batches
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/Medicine.php';

use Classes\Medicine;

$title = "Expired Medicines";
require_once '../includes/header.php';

$medObj = new Medicine();
$expired_batches = $medObj->getExpiredBatches();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Expired Medicines</h4>
        <p class="text-muted small mb-0">Batches that have passed their expiration date</p>
    </div>
    <a href="dashboard.php" class="btn btn-light shadow-sm px-4 rounded-pill">
        <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
    </a>
</div>

<div class="card table-custom border-0 border-top border-4 border-danger">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Batch #</th>
                        <th>Medicine</th>
                        <th class="text-center">Expiry Date</th>
                        <th class="text-center">Days Overdue</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-end pe-4">Loss Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($expired_batches)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No expired medicines found. Great job!</td></tr>
                    <?php else: ?>
                        <?php foreach($expired_batches as $batch): 
                            $expiry_date = new DateTime($batch['expiry_date']);
                            $today = new DateTime();
                            $diff = $today->diff($expiry_date)->format("%a");
                            $loss = $batch['quantity'] * $batch['cost_price'];
                        ?>
                        <tr>
                            <td class="ps-4 font-monospace"><?php echo $batch['batch_number']; ?></td>
                            <td class="fw-bold text-danger"><?php echo $batch['name']; ?></td>
                            <td class="text-center">
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 rounded-pill">
                                    <?php echo date('M d, Y', strtotime($batch['expiry_date'])); ?>
                                </span>
                            </td>
                            <td class="text-center text-muted small">
                                <?php echo $diff; ?> days ago
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-3 rounded-pill">
                                    <?php echo $batch['quantity']; ?>
                                </span>
                            </td>
                            <td class="text-end pe-4 fw-bold text-dark">
                                <?php echo formatCurrency($loss); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
