<?php
    // Shared navigation component
?>
<nav class="main-navbar">
    <div class="nav-container">
        <a href="products.php" class="nav-brand">🛒 Duka Bora</a>
        <div class="nav-links">
            <a href="products.php">Products</a>
            <a href="add_product.php">Add Product</a>
            <a href="record_sale.php">Record Sale</a>
            <a href="sales_history.php">Sales History</a>
            <a href="report.php">Management Report</a>
        </div>
    </div>
</nav>

<style>
    /* Global resets for layout harmony */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { margin-top: 70px !important; } /* Prevents fixed navbar from clipping page content */ 

    /* Module 4 Responsive Navigation Bar Styling */
    .main-navbar {
        background-color: #2c3e50;
        padding: 15px 20px;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .nav-container {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }
    .nav-brand {
        color: #fff;
        font-size: 20px;
        font-weight: bold;
        text-decoration: none;
    }
    .nav-links a {
        color: #ecf0f1;
        text-decoration: none;
        padding: 8px 15px;
        margin-left: 5px;
        border-radius: 4px;
        font-size: 15px;
        font-weight: 500;
        transition: background 0.3s ease;
    }
    .nav-links a:hover {
        background-color: #34495e;
        color: #2ecc71;
    }

    /* Flexbox Responsive Media Queries */
    @media (max-width: 768px) {
        .nav-container { flex-direction: column; gap: 10px; }
        .nav-links { display: flex; flex-wrap: wrap; justify-content: center; gap: 5px; }
        .nav-links a { margin-left: 0; padding: 6px 10px; font-size: 14px; }
        body { margin-top: 110px !important; }
    }
</style>