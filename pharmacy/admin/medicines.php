<?php
/**
 * Medicine Management
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../config/Database.php';
require_once '../config/app.php';

use Classes\Medicine;

$medObj = new Medicine();

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_med'])) {
        $data = [
            'category_id' => cleanInput($_POST['category']),
            'barcode'     => cleanInput($_POST['barcode'] ?? ''),
            'name'        => cleanInput($_POST['name']),
            'generic'     => cleanInput($_POST['generic']),
            'description' => cleanInput($_POST['description'] ?? ''),
            'price'       => cleanInput($_POST['price']),
            'min_qty'     => cleanInput($_POST['min_qty'] ?? 10),
            'total_quantity' => cleanInput($_POST['stock'] ?? 0)
        ];
        if ($medObj->addMedicine($data)) {
            setFlash('success', 'Medicine registered successfully!');
        } else {
            setFlash('danger', 'Failed to register medicine.');
        }
    } elseif (isset($_POST['edit_med'])) {
        $id = cleanInput($_POST['med_id']);
        $data = [
            'category_id' => cleanInput($_POST['category']),
            'barcode'     => cleanInput($_POST['barcode'] ?? ''),
            'name'        => cleanInput($_POST['name']),
            'generic'     => cleanInput($_POST['generic']),
            'description' => cleanInput($_POST['description'] ?? ''),
            'price'       => cleanInput($_POST['price']),
            'min_qty'     => cleanInput($_POST['min_qty']),
            'total_quantity' => cleanInput($_POST['stock'])
        ];

        if ($medObj->updateMedicine($id, $data)) {
            setFlash('success', 'Medicine updated successfully!');
        } else {
            setFlash('danger', 'Failed to update medicine.');
        }
    } elseif (isset($_POST['delete_med'])) {
        $id = cleanInput($_POST['med_id']);
        if ($medObj->deleteMedicine($id)) {
            setFlash('success', 'Medicine removed from inventory.');
        } else {
            setFlash('danger', 'Failed to remove medicine.');
        }
    }
    redirect('admin/medicines.php');
}

$title = "Medicines";
require_once '../includes/header.php';

$filter = $_GET['filter'] ?? 'all';
if ($filter === 'low') {
    $medicines = $medObj->getLowStock();
    $title = "Low Stock Medicines";
} else {
    $medicines = $medObj->getAll();
}
$categories = $medObj->getCategories();
?>

<div class="row">
    <div class="col-12">
        <?php displayFlash(); ?>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Inventory Master List</h4>
    <button class="btn btn-primary shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#addMedModal">
        <i class="fas fa-plus me-2"></i> Register New Drug
    </button>
</div>

<div class="card table-custom border-0 border-top border-4 border-primary">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th># ID</th>
                        <th>Medicine Name</th>
                        <th>Category</th>
                        <th>Generic Name</th>
                        <th class="text-end">Price</th>
                        <th class="text-center">Stock</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($medicines)): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No medicines found. Use the add button above.</td></tr>
                    <?php else: ?>
                        <?php foreach($medicines as $med): 
                            $stock_class = ($med['total_quantity'] <= $med['min_stock_level']) ? 'bg-danger text-white' : 'bg-success text-white';
                        ?>
                        <tr>
                            <td class="small text-muted">#<?php echo $med['id']; ?></td>
                            <td>
                                <span class="fw-bold text-dark"><?php echo $med['name']; ?></span>
                            </td>
                            <td><span class="badge bg-light text-primary border px-3"><?php echo $med['category_name'] ?? 'General'; ?></span></td>
                            <td class="small text-muted italic"><?php echo $med['generic_name'] ?: 'N/A'; ?></td>
                            <td class="text-end fw-bold"><?php echo formatCurrency($med['selling_price']); ?></td>
                            <td class="text-center">
                                <span class="badge <?php echo $stock_class; ?> rounded-pill px-3">
                                    <?php echo $med['total_quantity']; ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm border-0" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                        <li><a class="dropdown-item py-2 edit-med" href="#" 
                                            data-id="<?php echo $med['id']; ?>"
                                            data-name="<?php echo htmlspecialchars($med['name']); ?>"
                                            data-category="<?php echo $med['category_id']; ?>"
                                            data-barcode="<?php echo htmlspecialchars($med['barcode'] ?? ''); ?>"
                                            data-generic="<?php echo htmlspecialchars($med['generic_name']); ?>"
                                            data-price="<?php echo $med['selling_price']; ?>"
                                            data-min="<?php echo $med['min_stock_level']; ?>"
                                            data-stock="<?php echo $med['total_quantity']; ?>"
                                            data-bs-toggle="modal" data-bs-target="#editMedModal">
                                            <i class="fas fa-edit me-2 text-info"></i> Edit Details</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="" method="POST" onsubmit="return confirm('Are you sure you want to unregister this drug?')">
                                                <input type="hidden" name="med_id" value="<?php echo $med['id']; ?>">
                                                <button type="submit" name="delete_med" class="dropdown-item py-2 text-danger">
                                                    <i class="fas fa-trash-can me-2"></i> Unregister
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Component Placeholder -->
<div class="modal fade" id="addMedModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0"><i class="fas fa-pills me-2 text-primary"></i> Register Medicine</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="addMedForm">
                    <div class="row g-3">
                        <div class="col-md-6 text-muted small fw-bold">BASIC INFORMATION</div>
                        <div class="col-md-6 text-end"></div>
                        
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">DRUG BRAND NAME</label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. Panadol" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">BARCODE</label>
                            <input type="text" name="barcode" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">CATEGORY</label>
                            <select name="category" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo $cat['category_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">GENERIC NAME / FORMULA</label>
                            <input type="text" name="generic" class="form-control" placeholder="e.g. Paracetamol" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                        </div>
                        
                        <div class="col-md-12 mt-4 text-muted small fw-bold">PRICING & STOCK LIMITS</div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">SELLING PRICE (UNIT)</label>
                            <div class="input-group">
                                <span class="input-group-text"><?php echo CURRENCY; ?></span>
                                <input type="number" step="0.01" name="price" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">MINIMUM REORDER LEVEL</label>
                            <input type="number" name="min_qty" class="form-control" value="10" required min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">INITIAL STOCK QTY</label>
                            <input type="number" name="stock" class="form-control" value="0" required min="0">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="addMedForm" name="add_med" class="btn btn-primary px-5 fw-bold">Save Medicine</button>
            </div>
        </div>
    </div>
</div>

</div>

<!-- Edit Medicine Modal -->
<div class="modal fade" id="editMedModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0"><i class="fas fa-edit me-2 text-info"></i> Update medicine details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="editMedForm">
                    <input type="hidden" name="med_id" id="edit_med_id">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">DRUG BRAND NAME</label>
                            <input type="text" name="name" id="edit_med_name" class="form-control" required pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">BARCODE</label>
                            <input type="text" name="barcode" id="edit_med_barcode" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">CATEGORY</label>
                            <select name="category" id="edit_med_cat" class="form-select" required>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo $cat['category_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">GENERIC NAME</label>
                            <input type="text" name="generic" id="edit_med_generic" class="form-control" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">PRICE</label>
                            <input type="number" step="0.01" name="price" id="edit_med_price" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">MIN QTY</label>
                            <input type="number" name="min_qty" id="edit_med_min" class="form-control" required min="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">CURRENT STOCK</label>
                            <input type="number" name="stock" id="edit_med_stock" class="form-control" required min="0">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="editMedForm" name="edit_med" class="btn btn-info text-white px-5 fw-bold">Update Details</button>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.edit-med').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('edit_med_id').value = this.dataset.id;
        document.getElementById('edit_med_name').value = this.dataset.name;
        document.getElementById('edit_med_barcode').value = this.dataset.barcode;
        document.getElementById('edit_med_cat').value = this.dataset.category;
        document.getElementById('edit_med_generic').value = this.dataset.generic;
        document.getElementById('edit_med_price').value = this.dataset.price;
        document.getElementById('edit_med_min').value = this.dataset.min;
        document.getElementById('edit_med_stock').value = this.dataset.stock;
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
