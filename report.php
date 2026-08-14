<?php
    // report.php - Management Dashboard & Business Intelligence Report

require_once 'db.php';
error_reporting(E_ALL ^ E_NOTICE);

// 1. Calculate Aggregate Financial KPIs using SQL summary methods
$kpi_query = "SELECT 
                (SELECT COUNT(*) FROM products) AS total_products,
                (SELECT SUM(price * stock_qty) FROM products) AS total_inventory_value,
                (SELECT SUM(total_price) FROM sales) AS total_revenue,
                (SELECT COUNT(*) FROM sales) AS total_sales_transactions";

$kpi_res = $conn->query($kpi_query);
$kpis = $kpi_res->fetch_assoc();

// Fallback values for empty databases
$total_products     = intval($kpis['total_products']);
$inventory_value    = floatval($kpis['total_inventory_value'] ?? 0);
$total_revenue      = floatval($kpis['total_revenue'] ?? 0);
$sales_transactions = intval($kpis['total_sales_transactions']);

// 2. Fetch critical reorder threats (Items with stock less than 5 units)
$low_stock_query = "SELECT p.name, p.stock_qty, s.supplier_name 
                    FROM products p
                    INNER JOIN suppliers s ON p.supplier_id = s.supplier_id
                    WHERE p.stock_qty < 5
                    ORDER BY p.stock_qty ASC";
$low_stock_res = $conn->query($low_stock_query);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Duka Bora - Management Dashboard</title>
        <style>
            body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; margin: 20px; color: #333; }
            .dashboard-container { max-width: 1100px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
            h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; margin-bottom: 25px; }
            
            /* Grid Layout for KPIs */
            .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 35px; }
            .kpi-card { background: #fafafa; border: 1px solid #e2e8f0; border-radius: 6px; padding: 20px; text-align: center; border-top: 4px solid #3498db; }
            .kpi-card.revenue { border-top-color: #2ecc71; }
            .kpi-card.value { border-top-color: #9b59b6; }
            .kpi-card.transactions { border-top-color: #f1c40f; }
            .kpi-num { font-size: 24px; font-weight: bold; color: #2c3e50; margin-top: 10px; }
            .kpi-label { font-size: 13px; text-transform: uppercase; color: #7f8c8d; font-weight: 600; letter-spacing: 0.5px; }
            
            /* Alert list styling */
            .alert-section { background-color: #fff5f5; border: 1px solid #fed7d7; border-radius: 6px; padding: 20px; }
            .alert-heading { color: #c53030; margin-top: 0; margin-bottom: 15px; font-size: 18px; display: flex; align-items: center; gap: 8px; }
            
            table { width: 100%; border-collapse: collapse; background: white; }
            th { background-color: #e53e3e; color: white; padding: 10px; text-align: left; font-size: 14px; }
            td { padding: 10px; border-bottom: 1px solid #fed7d7; font-size: 14px; color: #2d3748; }
            .badge-alert { background-color: #fff5f5; color: #e53e3e; border: 1px solid #fed7d7; padding: 3px 8px; border-radius: 4px; font-weight: bold; }
            .clean-msg { color: #2f855a; font-weight: 600; font-size: 15px; }
        </style>
    </head>
    <body>

    <?php include 'nav.php'; ?>

    <div class="dashboard-container">
        <h2>Executive Performance Dashboard</h2>
        
        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-label">Active Items Monitored</div>
                <div class="kpi-num"><?php echo $total_products; ?></div>
            </div>
            <div class="kpi-card value">
                <div class="kpi-label">Total Inventory Value</div>
                <div class="kpi-num"><?php echo number_format($inventory_value, 2); ?> TZS</div>
            </div>
            <div class="kpi-card revenue">
                <div class="kpi-label">Gross Revenue Generated</div>
                <div class="kpi-num"><?php echo number_format($total_revenue, 2); ?> TZS</div>
            </div>
            <div class="kpi-card transactions">
                <div class="kpi-label">Sales Transactions Logged</div>
                <div class="kpi-num"><?php echo $sales_transactions; ?></div>
            </div>
        </div>

        <div class="alert-section">
            <h3 class="alert-heading">⚠️ Critical Operational Reorder Alerts</h3>
            <?php if ($low_stock_res && $low_stock_res->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Product Description</th>
                            <th>Current stock level</th>
                            <th>Assigned Supplier Partner Contact</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($item = $low_stock_res->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                                <td><span class="badge-alert"><?php echo $item['stock_qty']; ?> left</span></td>
                                <td><?php echo htmlspecialchars($item['supplier_name']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="clean-msg">✅ Excellent: No stock items are currently running low. All products are above minimum threshold values!</p>
            <?php endif; ?>
        </div>
    </div>

    <?php
    $kpi_res->free();
    $low_stock_res->free();
    $conn->close();
    ?>
    </body>
</html>