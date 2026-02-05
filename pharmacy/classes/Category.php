<?php
namespace Classes;
/**
 * Category Class for Medicine categorization
 */

class Category {
    private $db;
    private $audit;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
        $this->audit = new AuditLog();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
    }

    public function create($name) {
        $stmt = $this->db->prepare("INSERT INTO categories (category_name) VALUES (:name)");
        $result = $stmt->execute([':name' => $name]);
        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'CREATE', 'CATEGORY', "Created category: $name");
        }
        return $result;
    }

    public function update($id, $name) {
        $stmt = $this->db->prepare("UPDATE categories SET category_name = :name WHERE id = :id");
        $result = $stmt->execute([':name' => $name, ':id' => $id]);
        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'UPDATE', 'CATEGORY', "Updated category ID: $id to $name");
        }
        return $result;
    }

    public function delete($id) {
        // Check if categories is used in medicines
        $check = $this->db->prepare("SELECT COUNT(*) FROM medicines WHERE category_id = :id");
        $check->execute([':id' => $id]);
        if ($check->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id");
        $result = $stmt->execute([':id' => $id]);
        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'DELETE', 'CATEGORY', "Deleted category ID: $id");
        }
        return $result;
    }
}
?>
