<?php
    // edit_product.php - Validated Product Update Module

    require_once 'db.php';
    error_reporting(E_ALL ^ E_NOTICE);

    $message = "";
    $messageClass = "";

    // Phase A: Fetch the existing product record to populate the form fields
    if (isset($_GET['id']) && intval($_GET['id']) > 0) {
        $product_id = intval($_GET['id']);
        
        $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if (!$product) {
            header("Location: products.php");
            exit;
        }
    } else if ($_SERVER["REQUEST_METHOD"] != "POST") {
        // If no ID is provided and the form wasn't submitted, head back to catalogue
        header("Location: products.php");
        exit;
    }

    // Phase B: Process the form submission data using a POST request
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $product_id  = intval($_POST['product_id']);
        $name        = trim($_POST['name']);
        $category_id = intval($_POST['category_id']);
        $supplier_id = intval($_POST['supplier_id']);
        $price       = floatval($_POST['price']);
        $stock_qty   = intval($_POST['stock_qty']);

        // Module 5: Server-side data validation checks
        if (empty($name) || $category_id <= 0 || $supplier_id <= 0) {
            $message = "Validation Error: All tracking input fields are mandatory.";
            $messageClass = "msg-error";
        } elseif ($price <= 0) {
            $message = "Validation Error: Selling price must be greater than zero.";
            $messageClass = "msg-error";
        } elseif ($stock_qty < 0) {
            $message = "Validation Error: Stock level parameters cannot fall below zero.";
            $messageClass = "msg-error";
        } else {
            // Validation passes: Execute the update query using a prepared statement
            $stmt = $conn->prepare("UPDATE products SET name = ?, category_id = ?, supplier_id = ?, price = ?, stock_qty = ? WHERE product_id = ?");
            
            if ($stmt) {
                $stmt->bind_param("siidii", $name, $category_id, $supplier_id, $price, $stock_qty, $product_id);
                
                if ($stmt->execute()) {
                    // Instantly redirect back to catalogue table upon completion
                    header("Location: products.php");
                    exit;
                } else {
                    $message = "An error occurred during updating. Please try again.";
                    $messageClass = "msg-error";
                }
                $stmt->close();
            }
        }
        
        // Re-assign form variable arrays in case validation catches an issue
        $product = $_POST;
    }

    // Extract background details for lookup groups
    $categories_res = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
    $suppliers_res  = $conn->query("SELECT * FROM suppliers ORDER BY supplier_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Duka Bora - Edit Product</title>
        <style>
            body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; margin: 20px; color: #333; }
            .form-container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
            h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
            .form-group { margin-bottom: 20px; }
            label { display: block; margin-bottom: 8px; font-weight: 600; color: #34495e; }
            input[type="text"], input[type="number"], select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 15px; }
            .msg-box { padding: 12px; margin-bottom: 20px; border-radius: 4px; font-weight: 600; }
            .msg-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
            .btn-submit { background-color: #3498db; color: white; border: none; padding: 12px 20px; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 16px; width: 100%; }
            .btn-submit:hover { background-color: #2980b9; }
        </style>
    </head>
    <body>

    <?php include 'nav.php'; ?>

    <div class="form-container">
        <h2>Modify Product Record</h2>
        
        <?php if (!empty($message)): ?>
            <div class="msg-box <?php echo $messageClass; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="edit_product.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

            <div class="form-group">
                <label for="name">Product Identification Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="category_id">Inventory Category Group</label>
                <select id="category_id" name="category_id" required>
                    <?php while($cat = $categories_res->fetch_assoc()): ?>
                        <option value="<?php echo $cat['category_id']; ?>" <?php echo ($product['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="supplier_id">Assigned Supply Partner</label>
                <select id="supplier_id" name="supplier_id" required>
                    <?php while($sup = $suppliers_res->fetch_assoc()): ?>
                        <option value="<?php echo $sup['supplier_id']; ?>" <?php echo ($product['supplier_id'] == $sup['supplier_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($sup['supplier_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="price">Unit Selling Price (TZS)</label>
                <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo htmlspecialchars($product['price']); ?>" required>
            </div>

            <div class="form-group">
                <label for="stock_qty">Current Stock Quantity Available</label>
                <input type="number" id="stock_qty" name="stock_qty" min="0" value="<?php echo htmlspecialchars($product['stock_qty']); ?>" required>
            </div>

            <button type="submit" class="btn-submit">Apply Modification Changes</button>
        </form>
    </div>

    <?php
    $categories_res->free();
    $suppliers_res->free();
    $conn->close();
    ?>
    </body>
</html>