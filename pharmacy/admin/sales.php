<?php
/**
 * Sales History
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/Sale.php';
require_once '../classes/AuditLog.php';

use Classes\Sale;

$title = "Sales History";
require_once '../includes/header.php';

$saleObj = new Sale();
$sales = $saleObj->getRecentSales(100);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Sales Transaction History</h4>
    <div>
        <button class="btn btn-light shadow-sm px-4 rounded-pill" onclick="window.print()">
            <i class="fas fa-print me-2"></i> Print History
        </button>
    </div>
</div>

<div class="card table-custom border-0 border-top border-4 border-success">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Date & Time</th>
                        <th>Invoice #</th>
                        <th>Cashier</th>
                        <th>Customer</th>
                        <th class="text-end">Discount</th>
                        <th class="text-end">Total Amount</th>
                        <th class="text-center">Method</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($sales)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No sales recordings found.</td></tr>
                    <?php else: ?>
                        <?php foreach($sales as $sale): ?>
                        <tr>
                            <td class="ps-4 small text-muted"><?php echo date('M d, Y - H:i', strtotime($sale['created_at'])); ?></td>
                            <td class="fw-bold text-primary"><?php echo $sale['invoice_number']; ?></td>
                            <td><span class="small fw-bold"><?php echo $sale['cashier']; ?></span></td>
                            <td class="small"><?php echo $sale['customer_name']; ?></td>
                            <td class="text-end text-muted small"><?php echo $sale['discount_percentage']; ?>%</td>
                            <td class="text-end fw-bold text-success"><?php echo formatCurrency($sale['final_amount']); ?></td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-3 rounded-pill small">
                                    <?php echo strtoupper($sale['payment_method']); ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="returns.php?sale_id=<?php echo $sale['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                    <i class="fas fa-rotate-left"></i> Return
                                </a>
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
