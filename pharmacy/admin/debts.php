<?php
/**
 * Customer Debt Management
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/User.php';

use Classes\User;

User::check(['Admin', 'Cashier']);

$db = Database::getInstance()->getConnection();

// Handle Payment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_debt'])) {
    $debt_id = $_POST['debt_id'];
    $amount = floatval($_POST['amount']);
    $note = cleanInput($_POST['note'] ?? 'Partial Payment');

    // Get current debt amount
    $debt_check = $db->prepare("SELECT total_debt, customer_name FROM customer_debts WHERE id = ?");
    $debt_check->execute([$debt_id]);
    $debt_info = $debt_check->fetch();

    if (!$debt_info) {
        setFlash('danger', 'Customer not found.');
        redirect('admin/debts.php');
    }

    // Validate payment amount
    if ($amount <= 0) {
        setFlash('danger', 'Payment amount must be greater than zero.');
        redirect('admin/debts.php');
    }

    if ($amount > $debt_info['total_debt']) {
        setFlash('danger', 'Payment amount (' . formatCurrency($amount) . ') cannot exceed the total debt (' . formatCurrency($debt_info['total_debt']) . ') for ' . $debt_info['customer_name'] . '.');
        redirect('admin/debts.php');
    }

    $db->beginTransaction();
    try {
        // 1. Record in history
        $h_query = "INSERT INTO debt_history (debt_id, type, amount, note) VALUES (?, 'payment', ?, ?)";
        $db->prepare($h_query)->execute([$debt_id, $amount, $note]);

        // 2. Update totals
        $u_query = "UPDATE customer_debts SET total_debt = total_debt - ?, last_payment_date = NOW() WHERE id = ?";
        $db->prepare($u_query)->execute([$amount, $debt_id]);

        $db->commit();
        setFlash('success', 'Payment of ' . formatCurrency($amount) . ' recorded successfully!');
    } catch (Exception $e) {
        $db->rollBack();
        setFlash('danger', 'Error: ' . $e->getMessage());
    }
    redirect('admin/debts.php');
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_customer'])) {
    // Only Admin can register new customers
    if ($_SESSION['role_name'] !== 'Admin') {
        setFlash('danger', 'Only Admin can register new customers.');
        redirect('admin/debts.php');
    }
    
    $name = cleanInput($_POST['customer_name']);
    $phone = cleanInput($_POST['customer_phone']);
    
    $check = $db->prepare("SELECT id FROM customer_debts WHERE customer_name = ?");
    $check->execute([$name]);
    if ($check->fetch()) {
        setFlash('danger', 'Customer with this name already exists.');
    } else {
        $db->prepare("INSERT INTO customer_debts (customer_name, customer_phone, total_debt) VALUES (?, ?, 0)")
           ->execute([$name, $phone]);
        setFlash('success', 'Customer registered successfully!');
    }
    redirect('admin/debts.php');
}

$title = "Customer Debts";
require_once '../includes/header.php';

$debts = $db->query("SELECT * FROM customer_debts WHERE total_debt > 0 ORDER BY total_debt DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Credit & Debt Tracking</h4>
        <p class="text-muted small mb-0">Manage customers with outstanding balances</p>
    </div>
    <?php if($_SESSION['role_name'] === 'Admin'): ?>
    <div class="d-flex gap-2">
        <button class="btn btn-primary shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
            <i class="fas fa-user-plus me-2"></i> Register Customer
        </button>
    </div>
    <?php endif; ?>
</div>

<div class="card table-custom border-0 border-top border-4 border-warning">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Customer Details</th>
                        <th class="text-end">Balance Due</th>
                        <th>Last Payment</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($debts)): ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted">No outstanding debts found.</td></tr>
                    <?php else: ?>
                        <?php foreach($debts as $d): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?php echo $d['customer_name']; ?></div>
                                <div class="small text-muted"><?php echo $d['customer_phone'] ?: 'No Phone'; ?></div>
                            </td>
                            <td class="text-end fw-bold text-danger"><?php echo formatCurrency($d['total_debt']); ?></td>
                            <td class="small text-muted">
                                <?php echo $d['last_payment_date'] ? date('M d, Y', strtotime($d['last_payment_date'])) : 'Never'; ?>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-success rounded-pill px-3" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#payModal" 
                                        data-id="<?php echo $d['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($d['customer_name']); ?>"
                                        data-amount="<?php echo $d['total_debt']; ?>">
                                    Record Payment
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="payModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0 text-success">Receive Debt Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <input type="hidden" name="debt_id" id="pay_debt_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">CUSTOMER</label>
                        <input type="text" id="pay_customer_name" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">REMAINING DEBT</label>
                        <div class="h4 fw-bold text-danger" id="pay_display_amount"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">PAYMENT AMOUNT</label>
                        <div class="input-group">
                            <span class="input-group-text"><?php echo CURRENCY; ?></span>
                            <input type="number" 
                                   step="0.01" 
                                   name="amount" 
                                   id="pay_input_amount" 
                                   class="form-control" 
                                   required
                                   min="0.01"
                                   oninput="validatePaymentAmount()">
                        </div>
                        <small class="text-muted">Maximum: <span id="max_payment_display"></span></small>
                        <div id="payment_error" class="text-danger small mt-1 d-none"></div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">PAYMENT NOTE</label>
                        <textarea name="note" class="form-control" rows="2" placeholder="e.g. Cash payment"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="pay_debt" id="submit_payment_btn" class="btn btn-success px-5 fw-bold">Process Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Register Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0 text-primary">Register New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">CUSTOMER FULL NAME</label>
                        <input type="text" name="customer_name" class="form-control" required placeholder="e.g. Ahmed Ali">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">PHONE NUMBER</label>
                        <input type="text" name="customer_phone" class="form-control" placeholder="e.g. 061XXXXXXX">
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_customer" class="btn btn-primary px-5 fw-bold">Register</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let currentMaxDebt = 0;

    const payModal = document.getElementById('payModal');
    payModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const debtAmount = parseFloat(button.dataset.amount);
        
        currentMaxDebt = debtAmount;
        
        document.getElementById('pay_debt_id').value = button.dataset.id;
        document.getElementById('pay_customer_name').value = button.dataset.name;
        document.getElementById('pay_display_amount').textContent = '$' + debtAmount.toFixed(2);
        document.getElementById('pay_input_amount').value = debtAmount.toFixed(2);
        document.getElementById('pay_input_amount').max = debtAmount;
        document.getElementById('max_payment_display').textContent = '$' + debtAmount.toFixed(2);
        
        // Reset validation state
        document.getElementById('payment_error').classList.add('d-none');
        document.getElementById('submit_payment_btn').disabled = false;
    });

    function validatePaymentAmount() {
        const input = document.getElementById('pay_input_amount');
        const errorDiv = document.getElementById('payment_error');
        const submitBtn = document.getElementById('submit_payment_btn');
        const amount = parseFloat(input.value);

        if (isNaN(amount) || amount <= 0) {
            errorDiv.textContent = '⚠️ Payment amount must be greater than zero.';
            errorDiv.classList.remove('d-none');
            submitBtn.disabled = true;
            input.classList.add('is-invalid');
            return false;
        }

        if (amount > currentMaxDebt) {
            errorDiv.textContent = '⚠️ Payment amount cannot exceed the total debt of $' + currentMaxDebt.toFixed(2);
            errorDiv.classList.remove('d-none');
            submitBtn.disabled = true;
            input.classList.add('is-invalid');
            return false;
        }

        // Valid amount
        errorDiv.classList.add('d-none');
        submitBtn.disabled = false;
        input.classList.remove('is-invalid');
        return true;
    }
</script>

<?php require_once '../includes/footer.php'; ?>
