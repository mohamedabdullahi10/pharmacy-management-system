<?php
/**
 * Process Product Returns
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/User.php';

use Classes\User;

User::check(['Admin', 'Pharmacist']);

$sale_id = $_GET['sale_id'] ?? null;
if (!$sale_id) {
    setFlash('danger', 'Please select a sale from History to process a return.');
    redirect('admin/sales.php');
}

$db = Database::getInstance()->getConnection();

// Fetch Sale and Items
$sale_stmt = $db->prepare("SELECT * FROM sales WHERE id = ?");
$sale_stmt->execute([$sale_id]);
$sale = $sale_stmt->fetch();

if (!$sale) die("Sale not found.");

$items_stmt = $db->prepare("SELECT si.*, m.name FROM sale_items si JOIN medicines m ON si.medicine_id = m.id WHERE si.sale_id = ?");
$items_stmt->execute([$sale_id]);
$items = $items_stmt->fetchAll();

// Handle Return process
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_return'])) {
    $item_id = $_POST['item_id']; // This is si.id
    $qty_to_return = (int)$_POST['quantity'];
    $reason = cleanInput($_POST['reason']);

    // Get item details
    $it_stmt = $db->prepare("SELECT * FROM sale_items WHERE id = ?");
    $it_stmt->execute([$item_id]);
    $item = $it_stmt->fetch();

    if ($qty_to_return > $item['quantity']) {
        setFlash('danger', 'Cannot return more than originally purchased.');
    } else {
        $db->beginTransaction();
        try {
            $refund = ($item['unit_price'] * $qty_to_return);
            
            // 1. Record Return
            $db->prepare("INSERT INTO returns (sale_id, medicine_id, quantity, refund_amount, reason) VALUES (?, ?, ?, ?, ?)")
               ->execute([$sale_id, $item['medicine_id'], $qty_to_return, $refund, $reason]);

            // 2. Update Stock
            $db->prepare("UPDATE medicines SET total_quantity = total_quantity + ? WHERE id = ?")
               ->execute([$qty_to_return, $item['medicine_id']]);

            // 3. Update Sale total (optional, but good for reporting)
            // For now, we just record the return separately.

            $db->commit();
            setFlash('success', "Return processed! Refund amount: " . formatCurrency($refund));
            redirect('admin/sales.php');
        } catch (Exception $e) {
            $db->rollBack();
            setFlash('danger', 'Error: ' . $e->getMessage());
        }
    }
}

$title = "Process Return";
require_once '../includes/header.php';
?>

<div class="mb-4">
    <a href="sales.php" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i> Back to History</a>
    <h4 class="fw-bold mt-2">Process Return for Invoice: <?php echo $sale['invoice_number']; ?></h4>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Medicine</th>
                            <th class="text-center">Sold Qty</th>
                            <th class="text-end">Unit Price</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($items as $item): ?>
                        <tr>
                            <td class="ps-4 fw-bold"><?php echo $item['name']; ?></td>
                            <td class="text-center"><?php echo $item['quantity']; ?></td>
                            <td class="text-end"><?php echo formatCurrency($item['unit_price']); ?></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-danger px-3 rounded-pill" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#returnModal"
                                        data-id="<?php echo $item['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($item['name']); ?>"
                                        data-qty="<?php echo $item['quantity']; ?>">
                                    Return
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Return Modal -->
<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0">Confirm Refund/Return</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <input type="hidden" name="item_id" id="return_item_id">
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">Item: <strong class="text-dark" id="return_item_name"></strong></p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">QUANTITY TO RETURN</label>
                        <input type="number" name="quantity" id="return_qty_input" class="form-control" required min="1">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">REASON FOR RETURN</label>
                        <select name="reason" class="form-select" required>
                            <option value="Expired">Expired/Damaged</option>
                            <option value="Wrong Item">Wrong Item Sold</option>
                            <option value="Customer Change">Customer Change of Mind</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="process_return" class="btn btn-danger px-5 fw-bold">Confirm Return</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const returnModal = document.getElementById('returnModal');
    returnModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('return_item_id').value = button.dataset.id;
        document.getElementById('return_item_name').textContent = button.dataset.name;
        document.getElementById('return_qty_input').value = button.dataset.qty;
        document.getElementById('return_qty_input').max = button.dataset.qty;
    });
</script>

<?php require_once '../includes/footer.php'; ?>
