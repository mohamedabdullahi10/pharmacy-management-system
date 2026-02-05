<?php
/**
 * Expense Management
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/User.php';

use Classes\User;

User::check(['Admin', 'Pharmacist']);

$db = Database::getInstance()->getConnection();

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_expense'])) {
        $query = "INSERT INTO expenses (title, category, amount, expense_date, description) 
                  VALUES (:title, :category, :amount, :edate, :desc)";
        $stmt = $db->prepare($query);
        $stmt->execute([
            ':title'    => cleanInput($_POST['title']),
            ':category' => cleanInput($_POST['category']),
            ':amount'   => cleanInput($_POST['amount']),
            ':edate'    => cleanInput($_POST['expense_date']),
            ':desc'     => cleanInput($_POST['description'] ?? '')
        ]);
        setFlash('success', 'Expense recorded successfully!');
    } elseif (isset($_POST['delete_expense'])) {
        $id = $_POST['expense_id'];
        $db->prepare("DELETE FROM expenses WHERE id = ?")->execute([$id]);
        setFlash('success', 'Expense deleted!');
    }
    redirect('admin/expenses.php');
}

$title = "Expenses";
require_once '../includes/header.php';

$expenses = $db->query("SELECT * FROM expenses ORDER BY expense_date DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Operational Expenses</h4>
        <p class="text-muted small mb-0">Track rent, bills, salaries, and other costs</p>
    </div>
    <button class="btn btn-primary shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
        <i class="fas fa-plus me-2"></i> Record Expense
    </button>
</div>

<div class="card table-custom border-0 border-top border-4 border-danger">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Expense Title</th>
                        <th>Category</th>
                        <th class="text-end">Amount</th>
                        <th>Description</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($expenses)): ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">No expenses recorded yet.</td></tr>
                    <?php else: ?>
                        <?php foreach($expenses as $ex): ?>
                        <tr>
                            <td class="ps-4 small text-muted"><?php echo date('M d, Y', strtotime($ex['expense_date'])); ?></td>
                            <td><span class="fw-bold text-dark"><?php echo $ex['title']; ?></span></td>
                            <td><span class="badge bg-light text-secondary border px-3"><?php echo $ex['category']; ?></span></td>
                            <td class="text-end fw-bold text-danger"><?php echo formatCurrency($ex['amount']); ?></td>
                            <td class="small text-muted"><?php echo $ex['description']; ?></td>
                            <td class="text-end pe-4">
                                <form action="" method="POST" onsubmit="return confirm('Delete this expense?')">
                                    <input type="hidden" name="expense_id" value="<?php echo $ex['id']; ?>">
                                    <button type="submit" name="delete_expense" class="btn btn-sm btn-link text-danger p-0">
                                        <i class="fas fa-trash-can"></i>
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

<!-- Modal -->
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0">Record New Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">EXPENSE TITLE</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. Monthly Rent">
                    </div>
                    <div class="row g-3">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">CATEGORY</label>
                            <select name="category" class="form-select" required>
                                <option value="Rent">Rent</option>
                                <option value="Utilities">Utilities (Bills)</option>
                                <option value="Salary">Salary</option>
                                <option value="Procurement">Procurement</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">AMOUNT</label>
                            <input type="number" step="0.01" name="amount" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">DATE</label>
                        <input type="date" name="expense_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">DESCRIPTION</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_expense" class="btn btn-primary px-5 fw-bold">Save Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
