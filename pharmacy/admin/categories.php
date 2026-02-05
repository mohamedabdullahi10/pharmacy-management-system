<?php

require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../config/Database.php';
require_once '../config/app.php';

use Classes\Category;

$catObj = new Category();

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        $name = cleanInput($_POST['category_name']);
        if ($catObj->create($name)) {
            setFlash('success', 'Category added successfully!');
        } else {
            setFlash('danger', 'Error adding category.');
        }
    } elseif (isset($_POST['edit_category'])) {
        $id = cleanInput($_POST['category_id']);
        $name = cleanInput($_POST['category_name']);
        if ($catObj->update($id, $name)) {
            setFlash('success', 'Category updated!');
        } else {
            setFlash('danger', 'Error updating category.');
        }
    } elseif (isset($_POST['delete_category'])) {
        $id = cleanInput($_POST['category_id']);
        if ($catObj->delete($id)) {
            setFlash('success', 'Category removed.');
        } else {
            setFlash('danger', 'Cannot remove category (It may be linked to medicines).');
        }
    }
    redirect('admin/categories.php');
}

$title = "Categories";
require_once '../includes/header.php';

$categories = $catObj->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Medicine Categories</h4>
    <button class="btn btn-primary shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="fas fa-plus me-2"></i> Add New Category
    </button>
</div>

<div class="card table-custom border-0 border-top border-4 border-primary">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4"># ID</th>
                        <th>Category Name</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($categories)): ?>
                        <tr><td colspan="3" class="text-center py-5 text-muted">No categories found.</td></tr>
                    <?php else: ?>
                        <?php foreach($categories as $cat): ?>
                        <tr>
                            <td class="ps-4 small text-muted">#<?php echo $cat['id']; ?></td>
                            <td class="fw-bold text-dark"><?php echo $cat['category_name']; ?></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-light border-0 me-1" 
                                        onclick='editCategory(<?php echo json_encode($cat); ?>)'
                                        data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                    <i class="fas fa-edit text-primary"></i>
                                </button>
                                <form action="" method="POST" class="d-inline" onsubmit="return confirm('Remove this category?')">
                                    <input type="hidden" name="category_id" value="<?php echo $cat['id']; ?>">
                                    <button type="submit" name="delete_category" class="btn btn-sm btn-light border-0">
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

<!-- Add Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="addCategoryForm">
                    <div class="mb-0">
                        <label class="form-label small fw-bold">CATEGORY NAME</label>
                        <input type="text" name="category_name" class="form-control" required placeholder="e.g. Antibiotics" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="add_category" form="addCategoryForm" class="btn btn-primary px-5 fw-bold">Save Category</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="editCategoryForm">
                    <input type="hidden" name="category_id" id="edit_cat_id">
                    <div class="mb-0">
                        <label class="form-label small fw-bold">CATEGORY NAME</label>
                        <input type="text" name="category_name" id="edit_cat_name" class="form-control" required pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="edit_category" form="editCategoryForm" class="btn btn-primary px-5 fw-bold">Update Category</button>
            </div>
        </div>
    </div>
</div>

<script>
function editCategory(cat) {
    document.getElementById('edit_cat_id').value = cat.id;
    document.getElementById('edit_cat_name').value = cat.category_name;
}
</script>

<?php require_once '../includes/footer.php'; ?>
