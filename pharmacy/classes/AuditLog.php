<?php
namespace Classes;
/**
 * Audit Log Class for System Auditing
 */

class AuditLog {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }

    public function log($user_id, $action, $module, $description) {
        $ip_address = $_SERVER['REMOTE_ADDR'];
        $query = "INSERT INTO audit_logs (user_id, action, module, description, ip_address) 
                  VALUES (:user_id, :action, :module, :description, :ip)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':action', $action);
        $stmt->bindParam(':module', $module);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':ip', $ip_address);
        return $stmt->execute();
    }

    public function getLogs($limit = 100) {
        $query = "SELECT l.*, u.full_name, r.role_name 
                  FROM audit_logs l 
                  LEFT JOIN users u ON l.user_id = u.id 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  ORDER BY l.created_at DESC LIMIT :limit";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':limit', $limit, 1);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>
