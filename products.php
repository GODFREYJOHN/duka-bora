<?php
// Establish connection to local database
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Duka Bora Inventory Catalogue</title>
        <style>
            /* Base clean presentation styles */
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 20px; color: #333; }
            .container { max-width: 1200px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
            h1 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
            
            /* Interactive action button styles */
            .btn { padding: 8px 14px; text-decoration: none; border-radius: 4px; font-weight: 600; font-size: 14px; display: inline-block; }
            .btn-add { background-color: #FF9009; color: white; margin-bottom: 20px; }
            .btn-edit { background-color: #3498db; color: white; margin-right: 5px; }
            .btn-delete { background-color: #e74c3c; color: white; }
            .btn:hover { opacity: 0.9; }

            /* Table Requirements: Styled with alternating row colors */
            table { width: 100%; border-collapse: collapse; margin-top: 10px; text-align: left; }
            th { background-color: #34495e; color: white; padding: 12px; font-weight: 600; }
            td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
            tr:nth-child(even) { background-color: #f8fafc; } /* Alternating row backgrounds */

            /* Badge Requirements: Color-coded stock status indicators */
            .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; text-align: center; display: inline-block; }
            .badge-green { background-color: #d4edda; color: #155724; }   /* In Stock (>= 10) */
            .badge-yellow { background-color: #fff3cd; color: #856404; }  /* Low Stock (1-9) */
            .badge-red { background-color: #f8d7da; color: #721c24; }     /* Out of Stock (0) */
        </style>
    </head>
    <body>
    <?php include 'nav.php'; ?>
    <div class="container">
        <h1>Duka Bora Inventory Catalogue</h1>
        
        <a href="add_product.php" class="btn btn-add">+ Add New Product</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Price (TZS)</th>
                    <th>Stock Level</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // SQL query matching information fields across lookup constraints
                $sql = "SELECT p.*, c.category_name, s.supplier_name 
                        FROM products p
                        INNER JOIN categories c ON p.category_id = c.category_id
                        INNER JOIN suppliers s ON p.supplier_id = s.supplier_id
                        ORDER BY p.product_id ASC";

                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $stock = intval($row['stock_qty']);
                        
                        // Dynamic processing rules evaluating badge outputs
                        if ($stock >= 10) {
                            $badgeClass = "badge-green";
                            $badgeText = "In Stock";
                        } elseif ($stock >= 1) {
                            $badgeClass = "badge-yellow";
                            $badgeText = "Low Stock";
                        } else {
                            $badgeClass = "badge-red";
                            $badgeText = "Out of Stock";
                        }

                        echo "<tr>";
                        echo "<td>" . $row['product_id'] . "</td>";
                        echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['supplier_name']) . "</td>";
                        echo "<td>" . number_format($row['price'], 2) . "</td>";
                        echo "<td>" . $stock . "</td>";
                        echo "<td><span class='badge {$badgeClass}'>" . $badgeText . "</span></td>";
                        echo "<td>
                                <a href='edit_product.php?id=" . $row['product_id'] . "' class='btn btn-edit'>Edit</a>
                                <a href='delete_product.php?id=" . $row['product_id'] . "' class='btn btn-delete' onclick='return confirm(\"Are you sure you want to delete this product?\");'>Delete</a>
                            </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align:center;'>No products found in the database system.</td></tr>";
                }
                
                // Clean resources
                $result->free();
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

    </body>
</html>