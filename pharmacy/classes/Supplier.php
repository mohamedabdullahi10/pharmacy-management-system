<?php
namespace Classes;
/**
 * Supplier Management Class
 */

class Supplier {
    private $db;
    private $audit;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
        $this->audit = new AuditLog();
    }

    public function getAll() {
        $query = "SELECT * FROM suppliers ORDER BY supplier_name ASC";
        return $this->db->query($query)->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM suppliers WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $query = "INSERT INTO suppliers (supplier_name, contact_person, email, phone, address) 
                  VALUES (:name, :person, :email, :phone, :address)";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([
            ':name'   => $data['name'],
            ':person' => $data['person'] ?? null,
            ':email'  => $data['email'] ?? null,
            ':phone'  => $data['phone'],
            ':address'=> $data['address'] ?? null
        ]);

        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'CREATE', 'SUPPLIER', "Registered new supplier: {$data['name']}");
        }
        return $result;
    }

    public function update($id, $data) {
        $query = "UPDATE suppliers SET 
                  supplier_name = :name, 
                  contact_person = :person, 
                  email = :email, 
                  phone = :phone, 
                  address = :address 
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([
            ':name'   => $data['name'],
            ':person' => $data['person'],
            ':email'  => $data['email'],
            ':phone'  => $data['phone'],
            ':address'=> $data['address'],
            ':id'     => $id
        ]);

        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'UPDATE', 'SUPPLIER', "Updated supplier ID: $id");
        }
        return $result;
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM suppliers WHERE id = :id");
        $result = $stmt->execute([':id' => $id]);
        
        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'DELETE', 'SUPPLIER', "Deleted supplier ID: $id");
        }
        return $result;
    }
}
?>
