<?php
namespace Classes;
/**
 * Medicine and Inventory Management Class
 */

class Medicine {
    private $db;
    private $audit;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
        $this->audit = new AuditLog();
    }

    public function getAll() {
        $query = "SELECT m.*, c.category_name 
                  FROM medicines m 
                  LEFT JOIN categories c ON m.category_id = c.id 
                  WHERE m.status = 'active'
                  ORDER BY m.name ASC";
        return $this->db->query($query)->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT m.*, c.category_name FROM medicines m LEFT JOIN categories c ON m.category_id = c.id WHERE m.id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function addMedicine($data) {
        $query = "INSERT INTO medicines (category_id, barcode, name, generic_name, description, selling_price, min_stock_level, total_quantity) 
                  VALUES (:cat_id, :barcode, :name, :generic, :desc, :price, :min_qty, :stock)";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([
            ':cat_id'  => $data['category_id'],
            ':barcode' => $data['barcode'] ?? null,
            ':name'    => $data['name'],
            ':generic' => $data['generic'] ?? null,
            ':desc'    => $data['description'] ?? null,
            ':price'   => $data['price'],
            ':min_qty' => $data['min_qty'] ?? 10,
            ':stock'   => $data['total_quantity'] ?? 0
        ]);

        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'CREATE', 'MEDICINE', "Added new medicine: {$data['name']} with stock: " . ($data['total_quantity'] ?? 0));
        }
        return $result;
    }

    public function updateMedicine($id, $data) {
        $query = "UPDATE medicines SET 
                  category_id = :cat_id, 
                  barcode = :barcode,
                  name = :name, 
                  generic_name = :generic, 
                  description = :desc, 
                  selling_price = :price, 
                  min_stock_level = :min_qty,
                  total_quantity = :stock
                  WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $result = $stmt->execute([
            ':cat_id'  => $data['category_id'],
            ':barcode' => $data['barcode'],
            ':name'    => $data['name'],
            ':generic' => $data['generic'],
            ':desc'    => $data['description'],
            ':price'   => $data['price'],
            ':min_qty' => $data['min_qty'],
            ':stock'   => $data['total_quantity'],
            ':id'      => $id
        ]);

        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'UPDATE', 'MEDICINE', "Updated medicine ID: $id (Stock set to: {$data['total_quantity']})");
        }
        return $result;
    }

    public function deleteMedicine($id) {
        // Use soft delete (archive) to preserve transaction history
        $stmt = $this->db->prepare("UPDATE medicines SET status = 'archived' WHERE id = :id");
        $result = $stmt->execute([':id' => $id]);
        
        if ($result) {
            $this->audit->log($_SESSION['user_id'], 'DELETE', 'MEDICINE', "Archived (soft-deleted) medicine ID: $id");
        }
        return $result;
    }

    public function getLowStock() {
        $query = "SELECT m.*, c.category_name 
                  FROM medicines m 
                  LEFT JOIN categories c ON m.category_id = c.id 
                  WHERE m.total_quantity <= m.min_stock_level 
                  AND m.status = 'active'
                  ORDER BY m.total_quantity ASC";
        return $this->db->query($query)->fetchAll();
    }

    public function getCategories() {
        return $this->db->query("SELECT * FROM categories ORDER BY category_name ASC")->fetchAll();
    }

    public function addBatch($data) {
        $this->db->beginTransaction();
        try {
            // 1. Add Batch
            $query = "INSERT INTO medicine_batches (medicine_id, supplier_id, batch_number, expiry_date, quantity, initial_quantity, cost_price, added_date) 
                      VALUES (:med_id, :sup_id, :batch, :expiry, :qty, :qty, :cost, :added_date)";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':med_id' => $data['medicine_id'],
                ':sup_id' => $data['supplier_id'],
                ':batch'  => $data['batch_number'],
                ':expiry' => $data['expiry_date'],
                ':qty'    => $data['quantity'],
                ':cost'   => $data['cost_price'],
                ':added_date' => $data['added_date'] ?? date('Y-m-d')
            ]);

            // 2. Update Medicine Total Quantity
            $up_query = "UPDATE medicines SET total_quantity = total_quantity + :qty WHERE id = :id";
            $up_stmt = $this->db->prepare($up_query);
            $up_stmt->execute([':qty' => $data['quantity'], ':id' => $data['medicine_id']]);

            $this->db->commit();
            $this->audit->log($_SESSION['user_id'], 'ADD_STOCK', 'INVENTORY', "Added {$data['quantity']} units to Medicine ID: {$data['medicine_id']}");
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getExpiredBatches() {
        $query = "SELECT b.*, m.name 
                  FROM medicine_batches b 
                  JOIN medicines m ON b.medicine_id = m.id 
                  WHERE b.expiry_date < CURDATE() AND b.quantity > 0";
        return $this->db->query($query)->fetchAll();
    }

    public function getNearExpiryBatches($days = 30) {
        $query = "SELECT b.*, m.name, DATEDIFF(b.expiry_date, CURDATE()) as days_left 
                  FROM medicine_batches b 
                  JOIN medicines m ON b.medicine_id = m.id 
                  WHERE b.expiry_date >= CURDATE() 
                  AND b.expiry_date <= DATE_ADD(CURDATE(), INTERVAL :days DAY) 
                  AND b.quantity > 0 
                  ORDER BY b.expiry_date ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':days', $days, 1);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getBatches($limit = 50) {
        $query = "SELECT b.*, m.name as medicine_name, s.supplier_name 
                  FROM medicine_batches b 
                  JOIN medicines m ON b.medicine_id = m.id 
                  LEFT JOIN suppliers s ON b.supplier_id = s.id 
                  ORDER BY b.created_at DESC 
                  LIMIT :limit";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function searchMedicines($term) {
        $query = "SELECT m.*, c.category_name 
                  FROM medicines m 
                  LEFT JOIN categories c ON m.category_id = c.id 
                  WHERE (m.name LIKE :term OR m.generic_name LIKE :term OR m.barcode = :barcode)
                  AND m.status = 'active'
                  ORDER BY m.name ASC";
        $stmt = $this->db->prepare($query);
        $searchterm = "%$term%";
        $stmt->bindParam(':term', $searchterm);
        $stmt->bindParam(':barcode', $term);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByBarcode($barcode) {
        $stmt = $this->db->prepare("SELECT * FROM medicines WHERE barcode = :barcode AND status = 'active'");
        $stmt->execute([':barcode' => $barcode]);
        return $stmt->fetch();
    }

    public function getBatchById($id) {
        $query = "SELECT b.*, m.name as medicine_name, s.supplier_name 
                  FROM medicine_batches b 
                  JOIN medicines m ON b.medicine_id = m.id 
                  LEFT JOIN suppliers s ON b.supplier_id = s.id 
                  WHERE b.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function updateBatch($id, $data) {
        $this->db->beginTransaction();
        try {
            // Get old batch data
            $oldBatch = $this->getBatchById($id);
            if (!$oldBatch) {
                throw new \Exception("Batch not found");
            }

            // Calculate quantity difference
            $oldQty = $oldBatch['initial_quantity'];
            $newQty = $data['quantity'];
            $qtyDiff = $newQty - $oldQty;

            // Update batch
            $query = "UPDATE medicine_batches SET 
                      medicine_id = :med_id,
                      supplier_id = :sup_id,
                      batch_number = :batch,
                      expiry_date = :expiry,
                      quantity = quantity + :qty_diff,
                      initial_quantity = :new_qty,
                      cost_price = :cost,
                      added_date = :added_date
                      WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':med_id' => $data['medicine_id'],
                ':sup_id' => $data['supplier_id'],
                ':batch'  => $data['batch_number'],
                ':expiry' => $data['expiry_date'],
                ':qty_diff' => $qtyDiff,
                ':new_qty' => $newQty,
                ':cost'   => $data['cost_price'],
                ':added_date' => $data['added_date'] ?? date('Y-m-d'),
                ':id'     => $id
            ]);

            // Update medicine total quantity
            $up_query = "UPDATE medicines SET total_quantity = total_quantity + :qty_diff WHERE id = :id";
            $up_stmt = $this->db->prepare($up_query);
            $up_stmt->execute([':qty_diff' => $qtyDiff, ':id' => $data['medicine_id']]);

            $this->db->commit();
            $this->audit->log($_SESSION['user_id'], 'UPDATE', 'BATCH', "Updated batch ID: $id (Qty change: $qtyDiff)");
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function deleteBatch($id) {
        $this->db->beginTransaction();
        try {
            // Get batch data
            $batch = $this->getBatchById($id);
            if (!$batch) {
                throw new \Exception("Batch not found");
            }

            // Check if any quantity has been sold
            $soldQty = $batch['initial_quantity'] - $batch['quantity'];
            if ($soldQty > 0) {
                throw new \Exception("Cannot delete batch. $soldQty units have already been sold from this batch.");
            }

            // Reduce medicine total quantity
            $up_query = "UPDATE medicines SET total_quantity = total_quantity - :qty WHERE id = :id";
            $up_stmt = $this->db->prepare($up_query);
            $up_stmt->execute([':qty' => $batch['quantity'], ':id' => $batch['medicine_id']]);

            // Delete batch
            $del_query = "DELETE FROM medicine_batches WHERE id = :id";
            $del_stmt = $this->db->prepare($del_query);
            $del_stmt->execute([':id' => $id]);

            $this->db->commit();
            $this->audit->log($_SESSION['user_id'], 'DELETE', 'BATCH', "Deleted batch ID: $id ({$batch['batch_number']})");
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
?>
