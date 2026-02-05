<?php
/**
 * Stock Purchases / Batch Management
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/Medicine.php';
require_once '../classes/Supplier.php';

use Classes\Medicine;
use Classes\Supplier;
use Classes\User;

User::check(['Admin', 'Pharmacist']);

$medObj = new Medicine();
$supObj = new Supplier();

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_purchase'])) {
    $data = [
        'medicine_id'  => cleanInput($_POST['medicine_id']),
        'supplier_id'  => cleanInput($_POST['supplier_id']),
        'batch_number' => cleanInput($_POST['batch_number']),
        'expiry_date'  => cleanInput($_POST['expiry_date']),
        'quantity'     => cleanInput($_POST['quantity']),
        'cost_price'   => cleanInput($_POST['cost_price']),
        'added_date'   => cleanInput($_POST['purchase_date'])
    ];

    if ($medObj->addBatch($data)) {
        setFlash('success', 'Purchase recorded and stock updated!');
    } else {
        setFlash('danger', 'Failed to record purchase. Please check your data.');
    }
    redirect('admin/purchases.php');
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_purchase'])) {
    try {
        $id = cleanInput($_POST['batch_id']);
        $data = [
            'medicine_id'  => cleanInput($_POST['medicine_id']),
            'supplier_id'  => cleanInput($_POST['supplier_id']),
            'batch_number' => cleanInput($_POST['batch_number']),
            'expiry_date'  => cleanInput($_POST['expiry_date']),
            'quantity'     => cleanInput($_POST['quantity']),
            'cost_price'   => cleanInput($_POST['cost_price']),
            'added_date'   => cleanInput($_POST['purchase_date'])
        ];

        if ($medObj->updateBatch($id, $data)) {
            setFlash('success', 'Purchase record updated successfully!');
        } else {
            setFlash('danger', 'Failed to update purchase record.');
        }
    } catch (Exception $e) {
        setFlash('danger', $e->getMessage());
    }
    redirect('admin/purchases.php');
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_purchase'])) {
    try {
        $id = cleanInput($_POST['batch_id']);
        if ($medObj->deleteBatch($id)) {
            setFlash('success', 'Purchase record deleted successfully!');
        } else {
            setFlash('danger', 'Failed to delete purchase record.');
        }
    } catch (Exception $e) {
        setFlash('danger', $e->getMessage());
    }
    redirect('admin/purchases.php');
}

$title = "Purchases";
require_once '../includes/header.php';

$batches = $medObj->getBatches();
$medicines = $medObj->getAll();
$suppliers = $supObj->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Stock Purchases</h4>
        <p class="text-muted small mb-0">Manage incoming inventory and batch tracking</p>
    </div>
    <button class="btn btn-primary shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#addPurchaseModal">
        <i class="fas fa-plus me-2"></i> Record New Purchase
    </button>
</div>

<div class="card table-custom border-0 border-top border-4 border-primary">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Date Added</th>
                        <th>Medicine</th>
                        <th>Batch #</th>
                        <th>Supplier</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Cost Price</th>
                        <th class="text-center">Expiry</th>
                        <th class="text-center">Status</th>
                        <?php if($_SESSION['role_name'] === 'Admin'): ?>
                        <th class="text-end pe-4">Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($batches)): ?>
                        <tr><td colspan="<?php echo $_SESSION['role_name'] === 'Admin' ? '9' : '8'; ?>" class="text-center py-5 text-muted">No purchase history found.</td></tr>
                    <?php else: ?>
                        <?php foreach($batches as $batch): 
                            $expiry_date = strtotime($batch['expiry_date']);
                            $today = strtotime(date('Y-m-d'));
                            $status_class = 'bg-success';
                            $status_text = 'Active';
                            
                            if ($expiry_date < $today) {
                                $status_class = 'bg-danger';
                                $status_text = 'Expired';
                            } elseif ($expiry_date < strtotime('+3 months')) {
                                $status_class = 'bg-warning text-dark';
                                $status_text = 'Near Expiry';
                            }
                        ?>
                        <tr>
                            <td class="ps-4 small text-muted"><?php echo date('M d, Y', strtotime($batch['created_at'])); ?></td>
                            <td>
                                <span class="fw-bold text-dark"><?php echo $batch['medicine_name']; ?></span>
                            </td>
                            <td><code class="text-primary fw-bold"><?php echo $batch['batch_number']; ?></code></td>
                            <td><span class="small"><?php echo $batch['supplier_name'] ?? 'N/A'; ?></span></td>
                            <td class="text-center">
                                <span class="fw-bold"><?php echo $batch['quantity']; ?></span>
                                <small class="text-muted d-block" style="font-size: 0.7rem;">of <?php echo $batch['initial_quantity']; ?></small>
                            </td>
                            <td class="text-end fw-bold text-success"><?php echo formatCurrency($batch['cost_price']); ?></td>
                            <td class="text-center small">
                                <?php echo date('M Y', $expiry_date); ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?php echo $status_class; ?> rounded-pill px-3 small">
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                            <?php if($_SESSION['role_name'] === 'Admin'): ?>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-light border-0 me-1" 
                                        onclick="editBatch(<?php echo htmlspecialchars(json_encode($batch)); ?>)"
                                        title="Edit Purchase">
                                    <i class="fas fa-edit text-primary"></i>
                                </button>
                                <button class="btn btn-sm btn-light border-0" 
                                        onclick="confirmDelete(<?php echo $batch['id']; ?>, '<?php echo htmlspecialchars($batch['batch_number']); ?>')"
                                        title="Delete Purchase">
                                    <i class="fas fa-trash text-danger"></i>
                                </button>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Purchase Modal -->
<div class="modal fade" id="addPurchaseModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0"><i class="fas fa-cart-flatbed me-2 text-primary"></i> New Stock Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="addPurchaseForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">SELECT MEDICINE</label>
                            <select name="medicine_id" class="form-select select2" required>
                                <option value="">Choose drug...</option>
                                <?php foreach($medicines as $med): ?>
                                    <option value="<?php echo $med['id']; ?>"><?php echo $med['name']; ?> (<?php echo $med['generic_name']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">SUPPLIER</label>
                            <select name="supplier_id" class="form-select">
                                <option value="">Select Supplier (Optional)</option>
                                <?php foreach($suppliers as $sup): ?>
                                    <option value="<?php echo $sup['id']; ?>"><?php echo $sup['supplier_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">BATCH NUMBER</label>
                            <input type="text" name="batch_number" class="form-control" required placeholder="e.g. BNT-908">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">EXPIRY DATE</label>
                            <input type="date" name="expiry_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">QUANTITY RECEIVED</label>
                            <input type="number" name="quantity" class="form-control" required min="1">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">PURCHASE DATE</label>
                            <input type="date" name="purchase_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">UNIT COST PRICE</label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo CURRENCY; ?></span>
                                <input type="number" step="0.01" name="cost_price" class="form-control" required>
                            </div>
                            <small class="text-muted">Price paid per single unit</small>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="addPurchaseForm" name="add_purchase" class="btn btn-primary px-5 fw-bold">Confirm & Add Stock</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Purchase Modal -->
<div class="modal fade" id="editPurchaseModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0"><i class="fas fa-edit me-2 text-primary"></i> Edit Stock Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="editPurchaseForm">
                    <input type="hidden" name="batch_id" id="edit_batch_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">SELECT MEDICINE</label>
                            <select name="medicine_id" id="edit_medicine_id" class="form-select select2" required>
                                <option value="">Choose drug...</option>
                                <?php foreach($medicines as $med): ?>
                                    <option value="<?php echo $med['id']; ?>"><?php echo $med['name']; ?> (<?php echo $med['generic_name']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">SUPPLIER</label>
                            <select name="supplier_id" id="edit_supplier_id" class="form-select">
                                <option value="">Select Supplier (Optional)</option>
                                <?php foreach($suppliers as $sup): ?>
                                    <option value="<?php echo $sup['id']; ?>"><?php echo $sup['supplier_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">BATCH NUMBER</label>
                            <input type="text" name="batch_number" id="edit_batch_number" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">EXPIRY DATE</label>
                            <input type="date" name="expiry_date" id="edit_expiry_date" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">INITIAL QUANTITY</label>
                            <input type="number" name="quantity" id="edit_quantity" class="form-control" required min="1">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">PURCHASE DATE</label>
                            <input type="date" name="purchase_date" id="edit_purchase_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">UNIT COST PRICE</label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo CURRENCY; ?></span>
                                <input type="number" step="0.01" name="cost_price" id="edit_cost_price" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="editPurchaseForm" name="edit_purchase" class="btn btn-primary px-5 fw-bold">Update Purchase</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body p-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-exclamation-triangle text-danger fa-3x"></i>
                </div>
                <h5 class="fw-bold text-danger mb-2">Delete Purchase Record?</h5>
                <p class="text-muted mb-4">You are about to delete Batch #<span id="delete_batch_number" class="fw-bold"></span>. <br>This will reduce the medicine stock level. This action cannot be undone.</p>
                
                <form action="" method="POST">
                    <input type="hidden" name="batch_id" id="delete_batch_id">
                    <input type="hidden" name="delete_purchase" value="1">
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger px-4 rounded-pill fw-bold">Yes, Delete it</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function editBatch(batch) {
        document.getElementById('edit_batch_id').value = batch.id;
        document.getElementById('edit_medicine_id').value = batch.medicine_id;
        document.getElementById('edit_supplier_id').value = batch.supplier_id;
        document.getElementById('edit_batch_number').value = batch.batch_number;
        document.getElementById('edit_expiry_date').value = batch.expiry_date;
        document.getElementById('edit_quantity').value = batch.initial_quantity;
        document.getElementById('edit_cost_price').value = batch.cost_price;
        document.getElementById('edit_purchase_date').value = batch.added_date ? batch.added_date.substring(0, 10) : '';
        
        // Trigger select2 update if used
        if ($('.select2').length) {
            $('#edit_medicine_id').trigger('change');
        }
        
        const modal = new bootstrap.Modal(document.getElementById('editPurchaseModal'));
        modal.show();
    }

    function confirmDelete(id, batchNumber) {
        document.getElementById('delete_batch_id').value = id;
        document.getElementById('delete_batch_number').textContent = batchNumber;
        
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
</script>

<?php require_once '../includes/footer.php'; ?>
