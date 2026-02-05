<?php
/**
 * Manual Stock Adjustments (Damage, Loss, Initial Count)
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/Medicine.php';
require_once '../classes/User.php';

use Classes\Medicine;
use Classes\User;

User::check(['Admin', 'Pharmacist']);

$medObj = new Medicine();
$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['adjust_stock'])) {
    $med_id = $_POST['medicine_id'];
    $type = $_POST['type']; // addition or subtraction
    $qty = (int)$_POST['quantity'];
    $reason = cleanInput($_POST['reason']);

    $db->beginTransaction();
    try {
        // 1. Log adjustment
        $stmt = $db->prepare("INSERT INTO stock_adjustments (medicine_id, type, quantity, reason) VALUES (?, ?, ?, ?)");
        $stmt->execute([$med_id, $type, $qty, $reason]);

        // 2. Update totals
        $op = ($type === 'addition') ? '+' : '-';
        $db->prepare("UPDATE medicines SET total_quantity = total_quantity $op ? WHERE id = ?")
           ->execute([$qty, $med_id]);

        $db->commit();
        setFlash('success', 'Stock adjusted successfully!');
    } catch (Exception $e) {
        $db->rollBack();
        setFlash('danger', 'Error: ' . $e->getMessage());
    }
    redirect('admin/adjustments.php');
}

$title = "Stock Adjustments";
require_once '../includes/header.php';

$adjustments = $db->query("SELECT sa.*, m.name FROM stock_adjustments sa JOIN medicines m ON sa.medicine_id = m.id ORDER BY sa.created_at DESC LIMIT 50")->fetchAll();
$medicines = $medObj->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Stock Adjustments</h4>
        <p class="text-muted small mb-0">Manually correct stock levels due to damage or loss</p>
    </div>
    <button class="btn btn-dark shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#adjustModal">
        <i class="fas fa-sliders me-2"></i> New Adjustment
    </button>
</div>

<div class="card table-custom border-0 border-top border-4 border-dark">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Medicine</th>
                        <th class="text-center">Effect</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($adjustments)): ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted">No adjustments recorded.</td></tr>
                    <?php else: ?>
                        <?php foreach($adjustments as $adj): ?>
                        <tr>
                            <td class="ps-4 small text-muted"><?php echo date('M d, H:i', strtotime($adj['created_at'])); ?></td>
                            <td class="fw-bold"><?php echo $adj['name']; ?></td>
                            <td class="text-center">
                                <?php if($adj['type'] === 'addition'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success">+<?php echo $adj['quantity']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger">-<?php echo $adj['quantity']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?php echo $adj['reason']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Adjustment Modal -->
<div class="modal fade" id="adjustModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0">Manual Stock Adjustment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">SELECT MEDICINE</label>
                        <select name="medicine_id" class="form-select select2" required style="width: 100%;">
                            <option value="">Search Medicine...</option>
                            <?php foreach($medicines as $m): ?>
                                <option value="<?php echo $m['id']; ?>"><?php echo $m['name']; ?> (Current: <?php echo $m['total_quantity']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">ADJUSTMENT TYPE</label>
                            <select name="type" class="form-select" required>
                                <option value="subtraction">Subtract (Loss/Damage)</option>
                                <option value="addition">Add (Found Stock)</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">QUANTITY</label>
                            <input type="number" name="quantity" class="form-control" required min="1">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">REASON FOR ADJUSTMENT</label>
                        <textarea name="reason" class="form-control" rows="2" required placeholder="e.g. Expired after audit"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="adjust_stock" class="btn btn-dark px-5 fw-bold">Process Adjustment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
