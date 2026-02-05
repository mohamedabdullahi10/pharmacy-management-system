<?php
/**
 * Pharmacist Batch Management
 */
require_once '../config/Database.php';
require_once '../config/app.php';

use Classes\Medicine;
use Classes\Supplier;

$medObj = new Medicine();
$supObj = new Supplier();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_batch'])) {
    $data = [
        'medicine_id' => cleanInput($_POST['medicine_id']),
        'supplier_id' => cleanInput($_POST['supplier_id']),
        'batch_number' => cleanInput($_POST['batch_number']),
        'expiry_date' => cleanInput($_POST['expiry_date']),
        'quantity' => cleanInput($_POST['quantity']),
        'cost_price' => cleanInput($_POST['cost_price'])
    ];

    if ($medObj->addBatch($data)) {
        setFlash('success', 'Batch added successfully!');
    } else {
        setFlash('danger', 'Error adding batch.');
    }
    redirect('pharmacist/batches.php');
}

$title = "Batches";
require_once '../includes/header.php';

$medicines = $medObj->getAll();
$suppliers = $supObj->getAll();

// Fetch all batches
$db = Database::getInstance()->getConnection();
$batches = $db->query("SELECT b.*, m.name as medicine_name, s.supplier_name 
                       FROM medicine_batches b 
                       JOIN medicines m ON b.medicine_id = m.id 
                       LEFT JOIN suppliers s ON b.supplier_id = s.id 
                       ORDER BY b.added_date DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Manage Batches & Stock</h4>
    <button class="btn btn-primary shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#addBatchModal">
        <i class="fas fa-plus me-2"></i> Add New Batch
    </button>
</div>

<div class="card table-custom border-0 border-top border-4 border-info">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Batch #</th>
                        <th>Medicine</th>
                        <th>Supplier</th>
                        <th class="text-center">Expiry</th>
                        <th class="text-center">Remaining Qty</th>
                        <th class="text-end pe-4">Cost Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($batches as $batch): 
                        $expiry_class = (strtotime($batch['expiry_date']) < time()) ? 'text-danger fw-bold' : '';
                    ?>
                    <tr>
                        <td class="ps-4 font-monospace"><?php echo $batch['batch_number']; ?></td>
                        <td class="fw-bold"><?php echo $batch['medicine_name']; ?></td>
                        <td class="small"><?php echo $batch['supplier_name'] ?: 'N/A'; ?></td>
                        <td class="text-center small <?php echo $expiry_class; ?>">
                            <?php echo date('M d, Y', strtotime($batch['expiry_date'])); ?>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border rounded-pill px-3"><?php echo $batch['quantity']; ?></span>
                        </td>
                        <td class="text-end pe-4 fw-bold"><?php echo formatCurrency($batch['cost_price']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Batch Modal -->
<div class="modal fade" id="addBatchModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0"><i class="fas fa-barcode me-2 text-info"></i> Add New Stock Batch</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="addBatchForm">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">SELECT MEDICINE</label>
                        <select name="medicine_id" class="form-select" required>
                            <option value="">Choose Medicine...</option>
                            <?php foreach($medicines as $med): 
                                $selected = (isset($_GET['med_id']) && $_GET['med_id'] == $med['id']) ? 'selected' : '';
                            ?>
                                <option value="<?php echo $med['id']; ?>" <?php echo $selected; ?>><?php echo $med['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">SUPPLIER</label>
                        <select name="supplier_id" class="form-select" required>
                            <?php foreach($suppliers as $sup): ?>
                                <option value="<?php echo $sup['id']; ?>"><?php echo $sup['supplier_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">BATCH NUMBER</label>
                            <input type="text" name="batch_number" class="form-control" placeholder="BN123" required pattern="[A-Za-z0-9]+" title="Only alphanumeric characters allowed">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">EXPIRY DATE</label>
                            <input type="date" name="expiry_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-6 mb-0">
                            <label class="form-label small fw-bold">QUANTITY</label>
                            <input type="number" name="quantity" class="form-control" required min="1">
                        </div>
                        <div class="col-6 mb-0">
                            <label class="form-label small fw-bold">COST PRICE (UNIT)</label>
                            <input type="number" step="0.01" name="cost_price" class="form-control" required min="0">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="add_batch" form="addBatchForm" class="btn btn-info text-white px-5 fw-bold">Add Batch</button>
            </div>
        </div>
    </div>
</div>

<script>
window.addEventListener('load', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('med_id')) {
        const modal = new bootstrap.Modal(document.getElementById('addBatchModal'));
        modal.show();
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
