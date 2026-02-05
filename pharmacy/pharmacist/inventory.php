<?php
/**
 * Pharmacist Inventory View
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/Medicine.php';

use Classes\Medicine;

$title = "Inventory";
require_once '../includes/header.php';

$medObj = new Medicine();
$medicines = $medObj->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Pharmacy Inventory List</h4>
    <button class="btn btn-light shadow-sm px-4 rounded-pill" onclick="window.print()">
        <i class="fas fa-print me-2"></i> Print Inventory
    </button>
</div>

<div class="card table-custom border-0 border-top border-4 border-primary">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Medicine Name</th>
                        <th>Category</th>
                        <th>Generic Name</th>
                        <th class="text-end">Price</th>
                        <th class="text-center">Available Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($medicines as $med): 
                        $stock_class = ($med['total_quantity'] <= $med['min_stock_level']) ? 'bg-danger text-white' : 'bg-success text-white';
                    ?>
                    <tr>
                        <td class="ps-4 fw-bold text-dark"><?php echo $med['name']; ?></td>
                        <td><span class="badge bg-light text-primary border px-3"><?php echo $med['category_name'] ?: 'General'; ?></span></td>
                        <td class="small text-muted italic"><?php echo $med['generic_name'] ?: 'N/A'; ?></td>
                        <td class="text-end fw-bold"><?php echo formatCurrency($med['selling_price']); ?></td>
                        <td class="text-center">
                            <span class="badge <?php echo $stock_class; ?> rounded-pill px-3">
                                <?php echo $med['total_quantity']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
