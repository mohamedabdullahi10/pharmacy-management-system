<?php
/**
 * Supplier Management
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../config/Database.php';
require_once '../config/app.php';

use Classes\Supplier;
use Classes\AuditLog;

$supObj = new Supplier();

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_supplier'])) {
        $data = [
            'name'    => cleanInput($_POST['name']),
            'person'  => cleanInput($_POST['person']),
            'email'   => cleanInput($_POST['email']),
            'phone'   => cleanInput($_POST['phone']),
            'address' => cleanInput($_POST['address'])
        ];
        if ($supObj->create($data)) {
            setFlash('success', 'Supplier registered successfully!');
        } else {
            setFlash('danger', 'Error registering supplier.');
        }
    } elseif (isset($_POST['edit_supplier'])) {
        $id = cleanInput($_POST['sup_id']);
        $data = [
            'name'    => cleanInput($_POST['name']),
            'person'  => cleanInput($_POST['person']),
            'email'   => cleanInput($_POST['email']),
            'phone'   => cleanInput($_POST['phone']),
            'address' => cleanInput($_POST['address'])
        ];
        if ($supObj->update($id, $data)) {
            setFlash('success', 'Supplier details updated!');
        } else {
            setFlash('danger', 'Error updating supplier.');
        }
    } elseif (isset($_POST['delete_supplier'])) {
        $id = cleanInput($_POST['sup_id']);
        if ($supObj->delete($id)) {
            setFlash('success', 'Supplier removed.');
        } else {
            setFlash('danger', 'Error removing supplier.');
        }
    }
    redirect('admin/suppliers.php');
}

$title = "Suppliers";
require_once '../includes/header.php';

$suppliers = $supObj->getAll();
?>

<div class="row">
    <div class="col-12">
        <?php displayFlash(); ?>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Medical Suppliers Registry</h4>
    <button class="btn btn-primary shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
        <i class="fas fa-plus me-2"></i> Register New Supplier
    </button>
</div>

<div class="card table-custom border-0 border-top border-4 border-info">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Company Name</th>
                        <th>Contact Person</th>
                        <th>Email & Phone</th>
                        <th>Address</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($suppliers)): ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No suppliers registered.</td></tr>
                    <?php else: ?>
                        <?php foreach($suppliers as $sup): ?>
                        <tr>
                            <td class="ps-4 fw-bold text-dark"><?php echo $sup['supplier_name']; ?></td>
                            <td><?php echo $sup['contact_person'] ?: '<span class="text-muted small">Not provided</span>'; ?></td>
                            <td>
                                <div class="small fw-bold"><i class="fas fa-envelope me-2 text-muted"></i><?php echo $sup['email']; ?></div>
                                <div class="small text-muted"><i class="fas fa-phone me-2 text-muted"></i><?php echo $sup['phone']; ?></div>
                            </td>
                            <td class="small text-muted"><?php echo $sup['address']; ?></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-light border-0 edit-sup" 
                                    data-id="<?php echo $sup['id']; ?>"
                                    data-name="<?php echo htmlspecialchars($sup['supplier_name']); ?>"
                                    data-person="<?php echo htmlspecialchars($sup['contact_person'] ?? ''); ?>"
                                    data-email="<?php echo htmlspecialchars($sup['email'] ?? ''); ?>"
                                    data-phone="<?php echo htmlspecialchars($sup['phone']); ?>"
                                    data-address="<?php echo htmlspecialchars($sup['address'] ?? ''); ?>"
                                    data-bs-toggle="modal" data-bs-target="#editSupplierModal">
                                    <i class="fas fa-edit text-info"></i>
                                </button>
                                <form action="" method="POST" class="d-inline" onsubmit="return confirm('Remove this supplier?')">
                                    <input type="hidden" name="sup_id" value="<?php echo $sup['id']; ?>">
                                    <button type="submit" name="delete_supplier" class="btn btn-sm btn-light border-0">
                                        <i class="fas fa-trash text-danger"></i>
                                    </button>
                                </form>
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
<div class="modal fade" id="addSupplierModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0"><i class="fas fa-truck me-2 text-info"></i> Add Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="addSupForm">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">COMPANY NAME</label>
                        <input type="text" name="name" class="form-control" required pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">CONTACT PERSON</label>
                        <input type="text" name="person" class="form-control" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                    </div>
                    <div class="row g-3">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">EMAIL</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">PHONE</label>
                            <input type="tel" name="phone" class="form-control" required pattern="\d+" title="Only numbers allowed">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">PHYSICAL ADDRESS</label>
                        <textarea name="address" class="form-control" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="add_supplier" form="addSupForm" class="btn btn-info text-white px-5 fw-bold">Register</button>
            </div>
        </div>
    </div>
</div>

</div>

<!-- Edit Supplier Modal -->
<div class="modal fade" id="editSupplierModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0"><i class="fas fa-edit me-2 text-info"></i> Edit Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="editSupForm">
                    <input type="hidden" name="sup_id" id="edit_sup_id">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">COMPANY NAME</label>
                        <input type="text" name="name" id="edit_sup_name" class="form-control" required pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">CONTACT PERSON</label>
                        <input type="text" name="person" id="edit_sup_person" class="form-control" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                    </div>
                    <div class="row g-3">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">EMAIL</label>
                            <input type="email" name="email" id="edit_sup_email" class="form-control">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">PHONE</label>
                            <input type="tel" name="phone" id="edit_sup_phone" class="form-control" required pattern="\d+" title="Only numbers allowed">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">PHYSICAL ADDRESS</label>
                        <textarea name="address" id="edit_sup_address" class="form-control" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="edit_supplier" form="editSupForm" class="btn btn-info text-white px-5 fw-bold">Update Details</button>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.edit-sup').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('edit_sup_id').value = this.dataset.id;
        document.getElementById('edit_sup_name').value = this.dataset.name;
        document.getElementById('edit_sup_person').value = this.dataset.person;
        document.getElementById('edit_sup_email').value = this.dataset.email;
        document.getElementById('edit_sup_phone').value = this.dataset.phone;
        document.getElementById('edit_sup_address').value = this.dataset.address;
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>
