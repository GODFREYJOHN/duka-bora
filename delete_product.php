<?php
    // delete_product.php - Safe Product Removal Handler

// Establish local database configuration pipelines
require_once 'db.php';

// Check if a valid product ID is supplied as a GET parameter
if (isset($_GET['id']) && intval($_GET['id']) > 0) {
    $product_id = intval($_GET['id']);

    // Module 5 Validation: Use a parameterized query to securely drop records
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    
    if ($stmt) {
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Module 2 Requirement: Automatically redirect the client back to the products log view
header("Location: products.php");
exit;
?>