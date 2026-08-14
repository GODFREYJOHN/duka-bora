<?php
    // record_sale.php - Transaction Processor with Automated Stock Deduction

require_once 'db.php';
error_reporting(E_ALL ^ E_NOTICE);

$message = "";
$messageClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = intval($_POST['product_id']);
    $qty_sold   = intval($_POST['qty_sold']);

    // 1. Basic Server-Side Validation
    if ($product_id <= 0 || $qty_sold <= 0) {
        $message = "Validation Error: Please select a valid product and enter a quantity greater than zero.";
        $messageClass = "msg-error";
    } else {
        // 2. Fetch current item details to check stock levels and retrieve the active unit price
        $check_stmt = $conn->prepare("SELECT price, stock_qty FROM products WHERE product_id = ?");
        $check_stmt->bind_param("i", $product_id);
        $check_stmt->execute();
        $product_data = $check_stmt->get_result()->fetch_assoc();
        $check_stmt->close();

        if (!$product_data) {
            $message = "Processing Error: Selected product does not exist.";
            $messageClass = "msg-error";
        } elseif ($qty_sold > intval($product_data['stock_qty'])) {
            // Module 3 & 5 Compliance: Defend against stock shortages
            $message = "Transaction Blocked: Insufficient stock available. Current balance is only " . $product_data['stock_qty'] . " units.";
            $messageClass = "msg-error";
        } else {
            // Calculate total price dynamically based on database parameters
            $unit_price  = floatval($product_data['price']);
            $total_price = $unit_price * $qty_sold;

            // 3. Begin Transaction Operations to guarantee database integrity
            $conn->begin_transaction();

            try {
                // A. Insert entry into the sales ledger log table
                $ins_stmt = $conn->prepare("INSERT INTO sales (product_id, qty_sold, total_price) VALUES (?, ?, ?)");
                $ins_stmt->bind_param("iid", $product_id, $qty_sold, $total_price);
                $ins_stmt->execute();
                $ins_stmt->close();

                // B. Deduct quantity directly from the inventory ledger tracking line
                $upd_stmt = $conn->prepare("UPDATE products SET stock_qty = stock_qty - ? WHERE product_id = ?");
                $upd_stmt->bind_param("ii", $qty_sold, $product_id);
                $upd_stmt->execute();
                $upd_stmt->close();

                // Everything succeeded! Commit the alterations safely
                $conn->commit();

                $message = "Success: Sale recorded successfully! Total: " . number_format($total_price, 2) . " TZS. Inventory levels balanced.";
                $messageClass = "msg-success";
                $qty_sold = ""; // Clear form entry
            } catch (Exception $e) {
                // If any operational error occurs, undo changes completely
                $conn->rollback();
                $message = "System Exception Error: Database processing failed. Transaction reverted.";
                $messageClass = "msg-error";
            }
        }
    }
}

// Fetch all available active product options to generate choice lists
$products_res = $conn->query("SELECT product_id, name, stock_qty FROM products WHERE stock_qty > 0 ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Duka Bora - Record Customer Sale</title>
        <style>
            body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; margin: 20px; color: #333; }
            .form-container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
            h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
            .form-group { margin-bottom: 20px; }
            label { display: block; margin-bottom: 8px; font-weight: 600; color: #34495e; }
            select, input[type="number"] { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 15px; }
            .msg-box { padding: 12px; margin-bottom: 20px; border-radius: 4px; font-weight: 600; font-size: 14px; }
            .msg-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
            .msg-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
            .btn-submit { background-color: #e67e22; color: white; border: none; padding: 12px 20px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 16px; width: 100%; }
            .btn-submit:hover { background-color: #d35400; }
        </style>
    </head>
<body>

<?php include 'nav.php'; ?>

<div class="form-container">
    <h2>Record Point of Sale</h2>
    
    <?php if (!empty($message)): ?>
        <div class="msg-box <?php echo $messageClass; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form action="record_sale.php" method="POST">
        <div class="form-group">
            <label for="product_id">Select Item From Catalog</label>
            <select id="product_id" name="product_id" required>
                <option value="">-- Choose Product to Dispense --</option>
                <?php while($prod = $products_res->fetch_assoc()): ?>
                    <?php 
                    // Safely check if a POST value exists, otherwise fall back to false
                    $isSelected = (isset($_POST['product_id']) && $_POST['product_id'] == $prod['product_id']) ? 'selected' : ''; 
                    ?>
                    <option value="<?php echo $prod['product_id']; ?>" <?php echo $isSelected; ?>>
                        <?php echo htmlspecialchars($prod['name']) . " (In Stock: " . $prod['stock_qty'] . ")"; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="qty_sold">Quantity Being Purchased</label>
            <input type="number" id="qty_sold" name="qty_sold" min="1" value="<?php echo htmlspecialchars($qty_sold ?? ''); ?>" placeholder="e.g., 5" required>
        </div>

        <button type="submit" class="btn-submit">Finalize & Log Sale</button>
    </form>
</div>

<?php
$products_res->free();
$conn->close();
?>
</body>
</html>