<?php
namespace Classes;
/**
 * Sales and Transaction Management Class
 */

use Classes\AuditLog;
use Classes\Medicine;

class Sale {
    private $db;
    private $audit;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
        $this->audit = new AuditLog();
    }

    public function generateInvoiceNumber() {
        return "INV-" . date('Ymd') . "-" . strtoupper(substr(uniqid(), -4));
    }

    public function processSale($data) {
        $this->db->beginTransaction();
        try {
            $invoice = $this->generateInvoiceNumber();
            
            // 1. Create Main Sale Record
            $query = "INSERT INTO sales (user_id, invoice_number, total_amount, discount_percentage, final_amount, payment_method, customer_name) 
                      VALUES (:uid, :inv, :total, :disc, :final, :pay, :cust)";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                ':uid'   => $_SESSION['user_id'],
                ':inv'   => $invoice,
                ':total' => $data['total_amount'],
                ':disc'  => $data['discount'] ?? 0,
                ':final' => $data['final_amount'],
                ':pay'   => $data['payment_method'],
                ':cust'  => $data['customer_name'] ?? 'Walk-in'
            ]);
            $sale_id = $this->db->lastInsertId();

            // 2. Process Items and Reduce Stock from Batches (FIFO - First Expiry First Out)
            foreach($data['items'] as $item) {
                $med_id = $item['medicine_id'];
                $qty_to_deduct = $item['quantity'];

                // Check total available stock first
                $stmt = $this->db->prepare("SELECT total_quantity, name FROM medicines WHERE id = :mid");
                $stmt->execute([':mid' => $med_id]);
                $medicine = $stmt->fetch();

                if(!$medicine || $medicine['total_quantity'] < $qty_to_deduct) {
                    throw new \Exception("Insufficient total stock for: " . ($medicine['name'] ?? "ID $med_id"));
                }

                // Fetch available batches for this medicine, ordered by expiry date (FIFO)
                $batch_stmt = $this->db->prepare("SELECT id, quantity, cost_price FROM medicine_batches 
                                                  WHERE medicine_id = :mid AND quantity > 0 
                                                  AND expiry_date >= CURDATE()
                                                  ORDER BY expiry_date ASC");
                $batch_stmt->execute([':mid' => $med_id]);
                $batches = $batch_stmt->fetchAll();

                $remaining_qty = $qty_to_deduct;

                // If no batches found, create a default batch to allow the sale
                if (empty($batches)) {
                    // Create a default batch with far future expiry
                    $default_batch_query = "INSERT INTO medicine_batches (medicine_id, supplier_id, batch_number, quantity, cost_price, expiry_date) 
                                           VALUES (:mid, 1, 'DEFAULT-BATCH', :qty, 0, DATE_ADD(CURDATE(), INTERVAL 10 YEAR))";
                    $this->db->prepare($default_batch_query)->execute([
                        ':mid' => $med_id,
                        ':qty' => $qty_to_deduct
                    ]);
                    $default_batch_id = $this->db->lastInsertId();
                    
                    // Add to batches array
                    $batches = [[
                        'id' => $default_batch_id,
                        'quantity' => $qty_to_deduct,
                        'cost_price' => 0
                    ]];
                }

                foreach ($batches as $batch) {
                    if ($remaining_qty <= 0) break;

                    $take = min($remaining_qty, $batch['quantity']);
                    
                    // Add to sale_items
                    $item_query = "INSERT INTO sale_items (sale_id, medicine_id, batch_id, quantity, unit_price, total_price) 
                                   VALUES (:sid, :mid, :bid, :qty, :price, :total)";
                    $item_stmt = $this->db->prepare($item_query);
                    $item_stmt->execute([
                        ':sid'   => $sale_id,
                        ':mid'   => $med_id,
                        ':bid'   => $batch['id'],
                        ':qty'   => $take,
                        ':price' => $item['price'],
                        ':total' => $take * $item['price']
                    ]);

                    // Update batch quantity
                    $up_batch = "UPDATE medicine_batches SET quantity = quantity - :take WHERE id = :bid";
                    $this->db->prepare($up_batch)->execute([':take' => $take, ':bid' => $batch['id']]);

                    $remaining_qty -= $take;
                }

                // 3. Update main medicine total quantity
                $up_med = "UPDATE medicines SET total_quantity = total_quantity - :qty WHERE id = :mid";
                $this->db->prepare($up_med)->execute([':qty' => $qty_to_deduct, ':mid' => $med_id]);
            }

            // 4. Handle Credit (Debt)
            if ($data['payment_method'] === 'credit') {
                $debt_id = $data['customer_id'] ?? null;
                
                if (!$debt_id) {
                    // Search by name if ID missing (fallback)
                    $c_stmt = $this->db->prepare("SELECT id FROM customer_debts WHERE customer_name = ?");
                    $c_stmt->execute([$data['customer_name']]);
                    $debt_record = $c_stmt->fetch();
                    if ($debt_record) $debt_id = $debt_record['id'];
                }

                if (!$debt_id) {
                    throw new \Exception("Credit failed: Customer must be registered first.");
                }

                // Update total debt
                $this->db->prepare("UPDATE customer_debts SET total_debt = total_debt + ? WHERE id = ?")
                         ->execute([$data['final_amount'], $debt_id]);

                // Add to history
                $this->db->prepare("INSERT INTO debt_history (debt_id, sale_id, type, amount, note) VALUES (?, ?, 'addition', ?, 'Credit Purchase')")
                         ->execute([$debt_id, $sale_id, $data['final_amount']]);
            }

            $this->db->commit();
            $this->audit->log($_SESSION['user_id'], 'SALE', 'SALES', "Processed Sale #$invoice, Total: ".formatCurrency($data['final_amount']));
            return ['success' => true, 'id' => $sale_id, 'invoice' => $invoice];

        } catch (\Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function getSalesSummary($range = 'today', $user_id = null) {
        $where = "WHERE 1=1";
        $params = [];
        
        if($range == 'today') {
            $where .= " AND DATE(created_at) = CURDATE()";
        } else if($range == 'month') {
            $where .= " AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())";
        }

        if ($user_id) {
            $where .= " AND user_id = :uid";
            $params[':uid'] = $user_id;
        }

        $query = "SELECT COUNT(*) as count, SUM(final_amount) as total FROM sales $where";
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    public function getRecentSales($limit = 10, $user_id = null) {
        $where = "";
        $params = [];
        
        if ($user_id) {
            $where = " WHERE s.user_id = :uid";
            $params[':uid'] = $user_id;
        }

        $query = "SELECT s.*, u.full_name as cashier FROM sales s 
                  JOIN users u ON s.user_id = u.id 
                  $where
                  ORDER BY s.created_at DESC LIMIT :limit";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':limit', $limit, \PDO::PARAM_INT);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>
