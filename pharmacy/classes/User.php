<?php
namespace Classes;
/**
 * User Class for Authentication and Role-based Access
 */

class User {
    private $db;
    private $audit;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
        $this->audit = new AuditLog();
    }

    public function login($email, $password) {
        $query = "SELECT u.*, r.role_name FROM users u 
                  JOIN roles r ON u.role_id = r.id 
                  WHERE u.email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();

        if (!$user) return false;

        // Check for lockout
        if ($user['login_attempts'] >= MAX_LOGIN_ATTEMPTS) {
            $last_failed = strtotime($user['last_failed_login']);
            $now = time();
            $diff = $now - $last_failed;
            
            if ($diff < LOGIN_LOCKOUT_TIME) {
                // Still locked
                $_SESSION['lockout_time'] = LOGIN_LOCKOUT_TIME - $diff;
                return 'locked';
            }
        }

        if ($user['status'] == 'active' && password_verify($password, $user['password'])) {
            // Success: Reset attempts and update last login
            $update = "UPDATE users SET last_login = NOW(), login_attempts = 0 WHERE id = :id";
            $up_stmt = $this->db->prepare($update);
            $up_stmt->bindParam(':id', $user['id']);
            $up_stmt->execute();

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['role_name'] = $user['role_name'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];

            $this->audit->log($user['id'], 'LOGIN', 'AUTH', "User logged in from {$_SERVER['REMOTE_ADDR']}");
            return true;
        } else {
            // Failure: Increment attempts
            $new_attempts = ($user['login_attempts'] >= MAX_LOGIN_ATTEMPTS && (time() - strtotime($user['last_failed_login'])) >= LOGIN_LOCKOUT_TIME) ? 1 : $user['login_attempts'] + 1;
            
            $update = "UPDATE users SET login_attempts = :attempts, last_failed_login = :failed_time WHERE id = :id";
            $up_stmt = $this->db->prepare($update);
            $up_stmt->execute([
                ':attempts' => $new_attempts,
                ':failed_time' => date('Y-m-d H:i:s'),
                ':id' => $user['id']
            ]);
            
            return false;
        }
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->audit->log($_SESSION['user_id'], 'LOGOUT', 'AUTH', "User logged out");
        }
        session_unset();
        session_destroy();
    }

    public static function check($roles = []) {
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "auth/login.php");
            exit();
        }

        if (!empty($roles) && !in_array($_SESSION['role_name'], $roles)) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Unauthorized access denied!'];
            header("Location: " . BASE_URL . strtolower($_SESSION['role_name']) . "/dashboard.php");
            exit();
        }
    }

    public function getUsers() {
        $query = "SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.id DESC";
        return $this->db->query($query)->fetchAll();
    }

    public function createUser($data) {
        try {
            $query = "INSERT INTO users (role_id, full_name, email, password, phone) 
                      VALUES (:role_id, :name, :email, :password, :phone)";
            $stmt = $this->db->prepare($query);
            $hashed = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt->bindParam(':role_id', $data['role_id']);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':password', $hashed);
            $stmt->bindParam(':phone', $data['phone']);
            
            $result = $stmt->execute();
            if ($result) {
                $this->audit->log($_SESSION['user_id'], 'CREATE', 'USER', "Created user: {$data['email']}");
            }
            return $result;
        } catch (\PDOException $e) {
            // Check if it's a duplicate entry error
            if ($e->getCode() == 23000) {
                // Extract which field is duplicate from error message
                if (strpos($e->getMessage(), 'email') !== false) {
                    throw new \Exception("Email address '{$data['email']}' is already registered. Please use a different email.");
                } else {
                    throw new \Exception("A user with this information already exists.");
                }
            }
            // Re-throw other database errors
            throw $e;
        }
    }

    public function updateUser($id, $data) {
        try {
            $query = "UPDATE users SET role_id = :role_id, full_name = :name, email = :email, phone = :phone WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $result = $stmt->execute([
                ':role_id' => $data['role_id'],
                ':name'    => $data['name'],
                ':email'   => $data['email'],
                ':phone'   => $data['phone'],
                ':id'      => $id
            ]);

            if ($result && !empty($data['password'])) {
                $hashed = password_hash($data['password'], PASSWORD_DEFAULT);
                $this->db->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed, $id]);
            }

            if ($result) {
                $this->audit->log($_SESSION['user_id'], 'UPDATE', 'USER', "Updated user ID: $id");
            }
            return $result;
        } catch (\PDOException $e) {
            // Check if it's a duplicate entry error
            if ($e->getCode() == 23000) {
                if (strpos($e->getMessage(), 'email') !== false) {
                    throw new \Exception("Email address '{$data['email']}' is already used by another user. Please use a different email.");
                } else {
                    throw new \Exception("A user with this information already exists.");
                }
            }
            // Re-throw other database errors
            throw $e;
        }
    }

    public function toggleStatus($id) {
        $user = $this->db->query("SELECT status FROM users WHERE id = $id")->fetch();
        $new_status = ($user['status'] == 'active') ? 'inactive' : 'active';
        
        $stmt = $this->db->prepare("UPDATE users SET status = :status WHERE id = :id");
        $result = $stmt->execute([':status' => $new_status, ':id' => $id]);

        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'STATUS', 'USER', "Changed status of user ID: $id to $new_status");
        }
        return $result;
    }

    public function getUserById($id) {
        $query = "SELECT u.*, r.role_name FROM users u 
                  JOIN roles r ON u.role_id = r.id 
                  WHERE u.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function updateProfile($id, $data) {
        try {
            $query = "UPDATE users SET full_name = :name, email = :email, phone = :phone WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $result = $stmt->execute([
                ':name'  => $data['name'],
                ':email' => $data['email'],
                ':phone' => $data['phone'],
                ':id'    => $id
            ]);

            if ($result) {
                $this->audit->log($id, 'UPDATE', 'PROFILE', "Updated own profile");
            }
            return $result;
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000) {
                if (strpos($e->getMessage(), 'email') !== false) {
                    throw new \Exception("Email address '{$data['email']}' is already used by another user.");
                }
            }
            throw $e;
        }
    }

    public function updatePassword($id, $currentPassword, $newPassword) {
        // Verify current password
        $user = $this->db->query("SELECT password FROM users WHERE id = $id")->fetch();
        
        if (!password_verify($currentPassword, $user['password'])) {
            throw new \Exception("Current password is incorrect.");
        }

        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        $result = $stmt->execute([$hashed, $id]);

        if ($result) {
            $this->audit->log($id, 'UPDATE', 'PASSWORD', "Changed own password");
        }
        return $result;
    }

    public function updateProfileImage($id, $imagePath) {
        $stmt = $this->db->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
        $result = $stmt->execute([$imagePath, $id]);

        if ($result) {
            $this->audit->log($id, 'UPDATE', 'PROFILE', "Updated profile image");
        }
        return $result;
    }


    public function deleteUser($id) {
        // Prevent deleting self
        if ($id == $_SESSION['user_id']) {
            throw new \Exception("You cannot delete your own account.");
        }

        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([':id' => $id]);

        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'DELETE', 'USER', "Deleted user ID: $id");
        }
        return $result;
    }
}

?>
