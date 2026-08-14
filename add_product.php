<?php
    // add_product.php - Validated Product Entry Form

// Establish database connection and error reporting constraints
require_once 'db.php';
error_reporting(E_ALL ^ E_NOTICE); // Module 5 compliance: suppress notices safely

$message = "";
$messageClass = "";

$name = "";
$category_id = 0;
$supplier_id = 0;
$price = "";
$stock_qty = "";

// Process data only when the form submission triggers a POST action
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Module 2 & 5: Filter data inputs using data type functions
    $name        = trim($_POST['name']);
    $category_id = intval($_POST['category_id']);
    $supplier_id = intval($_POST['supplier_id']);
    $price       = floatval($_POST['price']);
    $stock_qty   = intval($_POST['stock_qty']);

    // Module 5: Robust server-side validation rules
    if (empty($name) || $category_id <= 0 || $supplier_id <= 0) {
        $message = "Validation Error: All processing fields are mandatory.";
        $messageClass = "msg-error";
    } elseif ($price <= 0) {
        $message = "Validation Error: Price value must be a positive number greater than zero.";
        $messageClass = "msg-error";
    } elseif ($stock_qty < 0) {
        $message = "Validation Error: Stock quantity must be a non-negative integer.";
        $messageClass = "msg-error";
    } else {
        // Validation passes: Compile a parameterized statement to prevent SQL Injection
        $stmt = $conn->prepare("INSERT INTO products (name, category_id, supplier_id, price, stock_qty) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt) {
            $stmt->bind_param("siidi", $name, $category_id, $supplier_id, $price, $stock_qty);
            
            if ($stmt->execute()) {
                $message = "Success: Product successfully appended to Duka Bora inventory!";
                $messageClass = "msg-success";
                
                // Clear out current fields on clean completion
                $name = $price = $stock_qty = "";
                $category_id = $supplier_id = 0;
            } else {
                // Module 5: Graceful error handling mask
                $message = "An error occurred during processing. Please try again.";
                $messageClass = "msg-error";
            }
            $stmt->close();
        } else {
            $message = "An error occurred during processing. Please try again.";
            $messageClass = "msg-error";
        }
    }
}

// Dynamically fetch options from categories and suppliers to populate the dropdowns
$categories_res = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
$suppliers_res  = $conn->query("SELECT * FROM suppliers ORDER BY supplier_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Duka Bora - Add New Product</title>
        <style>
            body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; margin: 20px; color: #333; }
            .form-container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
            h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
            
            /* Form control blocks */
            .form-group { margin-bottom: 20px; }
            label { display: block; margin-bottom: 8px; font-weight: 600; color: #34495e; }
            input[type="text"], input[type="number"], select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 15px; }
            input:focus, select:focus { outline: none; border-color: #3498db; }
            
            /* Interactive status alert styles */
            .msg-box { padding: 12px; margin-bottom: 20px; border-radius: 4px; font-weight: 600; font-size: 14px; }
            .msg-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
            .msg-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
            
            .btn-submit { background-color: #FF9009; color: white; border: none; padding: 12px 20px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 16px; width: 100%; }
            .btn-submit:hover { background-color: #27ae60; }
        </style>
    </head>
    <body>

    <?php include 'nav.php'; ?>

    <div class="form-container">
        <h2>Add New Stock Product</h2>
        
        <?php if (!empty($message)): ?>
            <div class="msg-box <?php echo $messageClass; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="add_product.php" method="POST">
            <div class="form-group">
                <label for="name">Product Identification Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" placeholder="e.g., Organic Pure Honey 1L" required>
            </div>

            <div class="form-group">
                <label for="category_id">Inventory Category Group</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Choose Category --</option>
                    <?php while($cat = $categories_res->fetch_assoc()): ?>
                        <option value="<?php echo $cat['category_id']; ?>" <?php echo ($category_id == $cat['category_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="supplier_id">Assigned Supply Partner</label>
                <select id="supplier_id" name="supplier_id" required>
                    <option value="">-- Choose Supplier --</option>
                    <?php while($sup = $suppliers_res->fetch_assoc()): ?>
                        <option value="<?php echo $sup['supplier_id']; ?>" <?php echo ($supplier_id == $sup['supplier_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($sup['supplier_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="price">Unit Selling Price (TZS)</label>
                <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo htmlspecialchars($price ?? ''); ?>" placeholder="0.00" required>
            </div>

            <div class="form-group">
                <label for="stock_qty">Initial Stock Quantity Available</label>
                <input type="number" id="stock_qty" name="stock_qty" min="0" value="<?php echo htmlspecialchars($stock_qty ?? ''); ?>" placeholder="0" required>
            </div>

            <button type="submit" class="btn-submit">Save Product Record</button>
        </form>
    </div>

    <?php
    // Free resource allocations
    $categories_res->free();
    $suppliers_res->free();
    $conn->close();
    ?>
    </body>
</html>