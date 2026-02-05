<?php
/**
 * Thermal Receipt (80mm) View
 */
require_once '../config/Database.php';
require_once '../config/app.php';
require_once '../classes/Sale.php';

use Classes\Sale;

$id = $_GET['id'] ?? null;
if (!$id) die("Invalid Sale ID");

$db = Database::getInstance()->getConnection();
$query = "SELECT s.*, u.full_name as cashier 
          FROM sales s 
          JOIN users u ON s.user_id = u.id 
          WHERE s.id = :id";
$stmt = $db->prepare($query);
$stmt->execute([':id' => $id]);
$sale = $stmt->fetch();

if (!$sale) die("Sale not found");

$items_query = "SELECT si.*, m.name as medicine_name 
                FROM sale_items si 
                JOIN medicines m ON si.medicine_id = m.id 
                WHERE si.sale_id = :id";
$items_stmt = $db->prepare($items_query);
$items_stmt->execute([':id' => $id]);
$items = $items_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 80mm;
            margin: 0;
            padding: 5mm;
            font-size: 12px;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .divider { border-top: 1px dashed #000; margin: 5px 0; }
        .header { margin-bottom: 10px; }
        .header h3 { margin: 0; font-size: 16px; }
        .header p { margin: 2px 0; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; border-bottom: 1px solid #000; }
        .totals { margin-top: 10px; }
        .totals table td { padding: 2px 0; }
        .footer { margin-top: 20px; font-size: 10px; }
        @media print {
            @page { margin: 0; }
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print(); setTimeout(window.close, 500);">

    <div class="header text-center">
        <h3><?php echo APP_NAME; ?></h3>
        <p>Your Health, Our Priority</p>
        <p>Tel: +252 61xxxxxxx</p>
    </div>

    <div class="divider"></div>

    <p><strong>Invoice:</strong> <?php echo $sale['invoice_number']; ?></p>
    <p><strong>Date:</strong> <?php echo date('d/m/Y H:i', strtotime($sale['created_at'])); ?></p>
    <p><strong>Cashier:</strong> <?php echo $sale['cashier']; ?></p>
    <p><strong>Customer:</strong> <?php echo $sale['customer_name']; ?></p>

    <div class="divider"></div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td><?php echo $item['medicine_name']; ?></td>
                <td class="text-center"><?php echo $item['quantity']; ?></td>
                <td class="text-right"><?php echo number_format($item['total_price'], 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="divider"></div>

    <div class="totals">
        <table>
            <tr>
                <td>Subtotal:</td>
                <td class="text-right"><?php echo formatCurrency($sale['total_amount']); ?></td>
            </tr>
            <?php if($sale['discount_percentage'] > 0): ?>
            <tr>
                <td>Discount (<?php echo $sale['discount_percentage']; ?>%):</td>
                <td class="text-right">-<?php echo formatCurrency($sale['total_amount'] * ($sale['discount_percentage']/100)); ?></td>
            </tr>
            <?php endif; ?>
            <tr>
                <td style="font-size: 14px;"><strong>GRAND TOTAL:</strong></td>
                <td class="text-right" style="font-size: 14px;"><strong><?php echo formatCurrency($sale['final_amount']); ?></strong></td>
            </tr>
        </table>
    </div>

    <div class="divider"></div>

    <div class="footer text-center">
        <p>Thank you for choosing Kulan Pharmacy!</p>
        <p>Items once sold are not returnable.</p>
        <p>*** Software by Antigravity ***</p>
    </div>

</body>
</html>
