<?php
namespace Classes;
/**
 * Reports and Analytics Class
 */

class Report {
    private $db;

    public function __construct() {
        $this->db = \Database::getInstance()->getConnection();
    }

    public function getSalesChartData() {
        $query = "SELECT DATE_FORMAT(created_at, '%M %d') as date, SUM(final_amount) as total 
                  FROM sales 
                  WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
                  GROUP BY DATE(created_at) 
                  ORDER BY created_at ASC";
        return $this->db->query($query)->fetchAll();
    }

    public function getProfitReport($start_date, $end_date) {
        // Profit = (Sale Price * Sold Qty) - (Cost Price * Sold Qty)
        // We use LEFT JOIN to handle cases where batch_id might be missing or deleted
        // Fallback: If cost is missing, we assume a default 30% profit margin as a placeholder
        $query = "SELECT s.id as sale_id, s.invoice_number, s.created_at, 
                  SUM(si.unit_price * si.quantity) as revenue,
                  SUM(COALESCE(b.cost_price, si.unit_price * 0.7) * si.quantity) as cost,
                  SUM((si.unit_price - COALESCE(b.cost_price, si.unit_price * 0.7)) * si.quantity) as profit
                  FROM sales s
                  JOIN sale_items si ON s.id = si.sale_id
                  LEFT JOIN medicine_batches b ON si.batch_id = b.id
                  WHERE DATE(s.created_at) BETWEEN :start AND :end
                  GROUP BY s.id
                  ORDER BY s.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':start' => $start_date, ':end' => $end_date]);
        return $stmt->fetchAll();
    }

    public function getCategoryStats() {
        $query = "SELECT c.category_name, COUNT(m.id) as med_count, SUM(m.total_quantity) as total_qty 
                  FROM categories c 
                  LEFT JOIN medicines m ON c.id = m.category_id 
                  GROUP BY c.id";
        return $this->db->query($query)->fetchAll();
    }

    public function getSalesByCategory($start_date, $end_date) {
        $query = "SELECT c.category_name, SUM(si.unit_price * si.quantity) as total_revenue
                  FROM sale_items si
                  JOIN medicines m ON si.medicine_id = m.id
                  JOIN categories c ON m.category_id = c.id
                  JOIN sales s ON si.sale_id = s.id
                  WHERE DATE(s.created_at) BETWEEN :start AND :end
                  GROUP BY c.id
                  ORDER BY total_revenue DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':start' => $start_date, ':end' => $end_date]);
        return $stmt->fetchAll();
    }

    public function getTopSellingMedicines($start_date, $end_date, $limit = 5) {
        $query = "SELECT m.name, SUM(si.quantity) as total_sold, SUM(si.unit_price * si.quantity) as revenue
                  FROM sale_items si
                  JOIN medicines m ON si.medicine_id = m.id
                  JOIN sales s ON si.sale_id = s.id
                  WHERE DATE(s.created_at) BETWEEN :start AND :end
                  GROUP BY m.id
                  ORDER BY total_sold DESC
                  LIMIT :limit";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':start', $start_date);
        $stmt->bindValue(':end', $end_date);
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDailyProfitData($start_date, $end_date) {
        $query = "SELECT DATE(s.created_at) as date, 
                  SUM(si.unit_price * si.quantity) as revenue,
                  SUM(COALESCE(b.cost_price, si.unit_price * 0.7) * si.quantity) as cost,
                  SUM((si.unit_price - COALESCE(b.cost_price, si.unit_price * 0.7)) * si.quantity) as profit
                  FROM sales s
                  JOIN sale_items si ON s.id = si.sale_id
                  LEFT JOIN medicine_batches b ON si.batch_id = b.id
                  WHERE DATE(s.created_at) BETWEEN :start AND :end
                  GROUP BY DATE(s.created_at)
                  ORDER BY s.created_at ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':start' => $start_date, ':end' => $end_date]);
        return $stmt->fetchAll();
    }

    public function getTotalExpenses($start_date, $end_date) {
        $query = "SELECT SUM(amount) as total FROM expenses WHERE expense_date BETWEEN :start AND :end";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':start' => $start_date, ':end' => $end_date]);
        $res = $stmt->fetch();
        return $res['total'] ?? 0;
    }
}
?>
