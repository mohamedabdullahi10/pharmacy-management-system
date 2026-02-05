<?php
/**
 * User Profile Management - Cashier
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/User.php';

use Classes\User;

$userObj = new User();
$userId = $_SESSION['user_id'];

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        try {
            $data = [
                'name'  => cleanInput($_POST['name']),
                'email' => cleanInput($_POST['email']),
                'phone' => cleanInput($_POST['phone'])
            ];
            if ($userObj->updateProfile($userId, $data)) {
                // Update session data
                $_SESSION['full_name'] = $data['name'];
                $_SESSION['email'] = $data['email'];
                setFlash('success', 'Profile updated successfully!');
            } else {
                setFlash('danger', 'Error updating profile.');
            }
        } catch (Exception $e) {
            setFlash('danger', $e->getMessage());
        }
        header("Location: profile.php");
        exit();
    } elseif (isset($_POST['update_password'])) {
        try {
            $current = $_POST['current_password'];
            $new = $_POST['new_password'];
            $confirm = $_POST['confirm_password'];

            if ($new !== $confirm) {
                throw new Exception("New passwords do not match.");
            }

            if (strlen($new) < 6) {
                throw new Exception("Password must be at least 6 characters long.");
            }

            if ($userObj->updatePassword($userId, $current, $new)) {
                setFlash('success', 'Password changed successfully!');
            } else {
                setFlash('danger', 'Error changing password.');
            }
        } catch (Exception $e) {
            setFlash('danger', $e->getMessage());
        }
        header("Location: profile.php");
        exit();
    } elseif (isset($_POST['update_image'])) {
        try {
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $filename = $_FILES['profile_image']['name'];
                $fileTmp = $_FILES['profile_image']['tmp_name'];
                $fileSize = $_FILES['profile_image']['size'];
                $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                if (!in_array($fileExt, $allowed)) {
                    throw new Exception("Only JPG, JPEG, PNG & GIF files are allowed.");
                }

                if ($fileSize > 5000000) { // 5MB
                    throw new Exception("File size must be less than 5MB.");
                }

                // Create uploads directory if it doesn't exist
                $uploadDir = '../uploads/profiles/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                // Generate unique filename
                $newFilename = 'user_' . $userId . '_' . time() . '.' . $fileExt;
                $destination = $uploadDir . $newFilename;

                if (move_uploaded_file($fileTmp, $destination)) {
                    $imagePath = 'uploads/profiles/' . $newFilename;
                    
                    // Delete old image if exists
                    $currentUser = $userObj->getUserById($userId);
                    if (!empty($currentUser['profile_image']) && file_exists('../' . $currentUser['profile_image'])) {
                        unlink('../' . $currentUser['profile_image']);
                    }

                    if ($userObj->updateProfileImage($userId, $imagePath)) {
                        setFlash('success', 'Profile image updated successfully!');
                    } else {
                        setFlash('danger', 'Error updating profile image.');
                    }
                } else {
                    throw new Exception("Failed to upload image.");
                }
            } else {
                throw new Exception("Please select an image to upload.");
            }
        } catch (Exception $e) {
            setFlash('danger', $e->getMessage());
        }
        header("Location: profile.php");
        exit();
    }
}

$title = "My Profile";
require_once '../includes/header.php';

$user = $userObj->getUserById($userId);
$profileImage = !empty($user['profile_image']) ? BASE_URL . $user['profile_image'] : "https://ui-avatars.com/api/?name=" . urlencode($user['full_name']) . "&background=0d6efd&color=fff&size=200";
?>

<div class="row">
    <div class="col-12">
        <?php displayFlash(); ?>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="fas fa-user-circle me-2 text-primary"></i> My Profile</h4>
</div>

<div class="row g-4">
    <!-- Profile Image Card -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 text-center">
                <div class="mb-4">
                    <img src="<?php echo $profileImage; ?>" 
                         class="rounded-circle border border-3 border-primary shadow-sm" 
                         width="150" height="150" 
                         alt="Profile Picture"
                         id="profilePreview">
                </div>
                <h5 class="fw-bold mb-1"><?php echo $user['full_name']; ?></h5>
                <p class="text-muted mb-3"><?php echo $user['role_name']; ?></p>
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill mb-4">
                    <i class="fas fa-check-circle me-1"></i> <?php echo ucfirst($user['status']); ?>
                </span>
                
                <form action="" method="POST" enctype="multipart/form-data" id="imageForm">
                    <input type="file" name="profile_image" id="profileImageInput" class="d-none" accept="image/*" onchange="previewImage(this)">
                    <button type="button" class="btn btn-primary w-100 rounded-pill mb-2" onclick="document.getElementById('profileImageInput').click()">
                        <i class="fas fa-camera me-2"></i> Change Photo
                    </button>
                    <button type="submit" name="update_image" class="btn btn-outline-primary w-100 rounded-pill d-none" id="uploadBtn">
                        <i class="fas fa-upload me-2"></i> Upload Photo
                    </button>
                </form>
                
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Email:</span>
                        <span class="small fw-bold"><?php echo $user['email']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Phone:</span>
                        <span class="small fw-bold"><?php echo $user['phone'] ?: 'Not set'; ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Member Since:</span>
                        <span class="small fw-bold"><?php echo date('M Y', strtotime($user['created_at'])); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Information & Password -->
    <div class="col-lg-8">
        <!-- Update Profile Info -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 py-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-user-edit me-2 text-primary"></i> Personal Information</h5>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">FULL NAME</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $user['full_name']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">EMAIL ADDRESS</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">PHONE NUMBER</label>
                            <input type="tel" name="phone" class="form-control" value="<?php echo $user['phone']; ?>" placeholder="252...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">ROLE</label>
                            <input type="text" class="form-control bg-light" value="<?php echo $user['role_name']; ?>" disabled>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" name="update_profile" class="btn btn-primary px-5 rounded-pill">
                            <i class="fas fa-save me-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 py-4 px-4">
                <h5 class="fw-bold mb-0"><i class="fas fa-lock me-2 text-primary"></i> Change Password</h5>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted">CURRENT PASSWORD</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">NEW PASSWORD</label>
                            <input type="password" name="new_password" class="form-control" required minlength="6">
                            <small class="text-muted">Minimum 6 characters</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">CONFIRM NEW PASSWORD</label>
                            <input type="password" name="confirm_password" class="form-control" required minlength="6">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" name="update_password" class="btn btn-danger px-5 rounded-pill">
                            <i class="fas fa-key me-2"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('profilePreview').src = e.target.result;
            document.getElementById('uploadBtn').classList.remove('d-none');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
