<?php
    // sales_history.php - Relational Transaction Log Grid Table

require_once 'db.php';
error_reporting(E_ALL ^ E_NOTICE);

// Execute a relational inner join query to extract contextual detail lines
$query = "SELECT s.sale_id, p.name AS product_name, s.qty_sold, s.total_price, s.sale_date 
          FROM sales s 
          INNER JOIN products p ON s.product_id = p.product_id 
          ORDER BY s.sale_date DESC";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duka Bora - Transaction Ledger</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; margin: 20px; color: #333; }
        .container { max-width: 1000px; margin: 30px auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2 { margin-top: 0; color: #2c3e50; padding-bottom: 10px; border-bottom: 2px solid #ecf0f1; }
        
        /* Module 4 Table Styling Constraints */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; text-align: left; }
        th { background-color: #34495e; color: white; padding: 12px; font-weight: 600; font-size: 14px; }
        td { padding: 12px; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        
        /* Zebra-striping layout rule for clean data readability */
        tr:nth-child(even) { background-color: #f8fafc; }
        
        .price-text { font-weight: bold; color: #2e7d32; }
        .empty-msg { text-align: center; color: #7f8c8d; padding: 20px; font-style: italic; }
    </style>
</head>
<body>

<?php include 'nav.php'; ?>

<div class="container">
    <h2>Sales Transaction Ledger</h2>
    
    <table>
        <thead>
            <tr>
                <th>Receipt ID</th>
                <th>Product Distributed</th>
                <th>Quantity Sold</th>
                <th>Total Value Received (TZS)</th>
                <th>Transaction Timestamp</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['sale_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['product_name']); ?></strong></td>
                        <td><?php echo $row['qty_sold']; ?> units</td>
                        <td class="price-text"><?php echo number_format($row['total_price'], 2); ?></td>
                        <td><?php echo date("Y-m-d H:i:s", strtotime($row['sale_date'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="empty-msg">No customer sales have been processed through the ledger log system yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
if ($result) { $result->free(); }
$conn->close();
?>
</body>
</html>