<?php
/**
 * User Account Management
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../config/Database.php';
require_once '../config/app.php';

use Classes\User;

$userObj = new User();

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_user'])) {
        try {
            $data = [
                'role_id' => cleanInput($_POST['role_id']),
                'name'    => cleanInput($_POST['name']),
                'email'   => cleanInput($_POST['email']),
                'phone'   => cleanInput($_POST['phone']),
                'password'=> $_POST['password']
            ];
            if ($userObj->createUser($data)) {
                setFlash('success', 'User account created successfully!');
            } else {
                setFlash('danger', 'Error creating user account.');
            }
        } catch (Exception $e) {
            setFlash('danger', $e->getMessage());
        }
    } elseif (isset($_POST['edit_user'])) {
        try {
            $id = cleanInput($_POST['user_id']);
            $data = [
                'role_id' => cleanInput($_POST['role_id']),
                'name'    => cleanInput($_POST['name']),
                'email'   => cleanInput($_POST['email']),
                'phone'   => cleanInput($_POST['phone']),
                'password'=> !empty($_POST['password']) ? $_POST['password'] : ''
            ];
            if ($userObj->updateUser($id, $data)) {
                setFlash('success', 'User account updated successfully!');
            } else {
                setFlash('danger', 'Error updating user account.');
            }
        } catch (Exception $e) {
            setFlash('danger', $e->getMessage());
        }
    } elseif (isset($_POST['toggle_status'])) {
        try {
            $id = cleanInput($_POST['user_id']);
            if ($userObj->toggleStatus($id)) {
                setFlash('success', 'User status updated!');
            } else {
                setFlash('danger', 'Error updating status.');
            }
        } catch (Exception $e) {
            setFlash('danger', $e->getMessage());
        }
    } elseif (isset($_POST['delete_user'])) {
        try {
            $id = cleanInput($_POST['user_id']);
            if ($userObj->deleteUser($id)) {
                setFlash('success', 'User account deleted successfully!');
            } else {
                setFlash('danger', 'Error deleting user account.');
            }
        } catch (Exception $e) {
            setFlash('danger', $e->getMessage());
        }
    }
    header("Location: users.php");
    exit();
}

$title = "Users";
require_once '../includes/header.php';

$users = $userObj->getUsers();
$db = Database::getInstance()->getConnection();
$roles = $db->query("SELECT * FROM roles")->fetchAll();
?>

<div class="row">
    <div class="col-12">
        <?php displayFlash(); ?>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">System User Accounts</h4>
    <button class="btn btn-primary shadow-sm px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="fas fa-user-plus me-2"></i> Create Staff Account
    </button>
</div>

<div class="card table-custom border-0 border-top border-4 border-primary">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Full Name & Email</th>
                        <th>Access Role</th>
                        <th>Account Status</th>
                        <th>Created Date</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): 
                        $status_badge = ($user['status'] == 'active') ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger';
                    ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['full_name']); ?>&background=0d6efd&color=fff" 
                                     class="rounded-circle me-3" width="35" height="35" alt="">
                                <div>
                                    <div class="fw-bold text-dark"><?php echo $user['full_name']; ?></div>
                                    <div class="small text-muted"><?php echo $user['email']; ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-primary border px-3 rounded-pill fw-bold">
                                <?php echo $user['role_name']; ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?php echo $status_badge; ?> px-3 rounded-pill">
                                <?php echo ucfirst($user['status']); ?>
                            </span>
                        </td>
                        <td class="small text-muted"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-light border-0 me-1" 
                                    onclick="editUser(<?php echo htmlspecialchars(json_encode($user)); ?>)"
                                    title="Edit User">
                                <i class="fas fa-edit text-primary"></i>
                            </button>
                            <form action="" method="POST" class="d-inline">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <?php if($user['id'] != $_SESSION['user_id']): ?>
                                    <button type="submit" name="toggle_status" class="btn btn-sm btn-light border-0" 
                                            title="<?php echo $user['status'] == 'active' ? 'Deactivate' : 'Activate'; ?>">
                                        <i class="fas fa-power-off <?php echo $user['status'] == 'active' ? 'text-danger' : 'text-success'; ?>"></i>
                                    </button>
                                <?php endif; ?>
                            </form>
                            <?php if($user['id'] != $_SESSION['user_id']): ?>
                                <form action="" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="delete_user" class="btn btn-sm btn-light border-0 text-danger" title="Delete User">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Component Placeholder -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0"><i class="fas fa-user-shield me-2 text-primary"></i> Register New Staff Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="addUserForm">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">FULL NAME</label>
                        <input type="text" name="name" class="form-control" required placeholder="John Doe" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control" required placeholder="john@example.com">
                    </div>
                    <div class="row g-3">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">ASSIGN ROLE</label>
                            <select name="role_id" class="form-select" required>
                                <option value="">Select Role</option>
                                <?php foreach($roles as $role): ?>
                                    <option value="<?php echo $role['id']; ?>"><?php echo $role['role_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">PHONE NUMBER</label>
                            <input type="tel" name="phone" class="form-control" placeholder="252..." pattern="\d+" title="Only numbers allowed">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">DEFAULT PASSWORD</label>
                        <input type="password" name="password" class="form-control" required value="password123">
                        <div class="text-muted small mt-1">Staff can change this after first login.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="add_user" form="addUserForm" class="btn btn-primary px-5 fw-bold">Create Account</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="fw-bold m-0"><i class="fas fa-user-edit me-2 text-primary"></i> Edit User Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="POST" id="editUserForm">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">FULL NAME</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required placeholder="John Doe" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">EMAIL ADDRESS</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required placeholder="john@example.com">
                    </div>
                    <div class="row g-3">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">ASSIGN ROLE</label>
                            <select name="role_id" id="edit_role_id" class="form-select" required>
                                <option value="">Select Role</option>
                                <?php foreach($roles as $role): ?>
                                    <option value="<?php echo $role['id']; ?>"><?php echo $role['role_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold">PHONE NUMBER</label>
                            <input type="tel" name="phone" id="edit_phone" class="form-control" placeholder="252..." pattern="\d+" title="Only numbers allowed">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">NEW PASSWORD (Optional)</label>
                        <input type="password" name="password" id="edit_password" class="form-control" placeholder="Leave blank to keep current password">
                        <div class="text-muted small mt-1">Only fill this if you want to change the password.</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="edit_user" form="editUserForm" class="btn btn-primary px-5 fw-bold">Update Account</button>
            </div>
        </div>
    </div>
</div>

<script>
function editUser(user) {
    // Populate the edit form with user data
    document.getElementById('edit_user_id').value = user.id;
    document.getElementById('edit_name').value = user.full_name;
    document.getElementById('edit_email').value = user.email;
    document.getElementById('edit_phone').value = user.phone || '';
    document.getElementById('edit_role_id').value = user.role_id;
    document.getElementById('edit_password').value = ''; // Clear password field
    
    // Show the modal
    var editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
    editModal.show();
}
</script>

<?php require_once '../includes/footer.php'; ?>
