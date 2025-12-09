<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? null;
    $quantity = (int) ($_POST['quantity'] ?? 1);

    if ($product_id && $quantity > 0) {
        require_once 'config/db.php';

        // Check Stock
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product && $product['stock'] >= $quantity) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            $current_qty = $_SESSION['cart'][$product_id] ?? 0;
            $new_qty = $current_qty + $quantity;

            if ($product['stock'] >= $new_qty) {
                $_SESSION['cart'][$product_id] = $new_qty;
            } else {
                // Handle insufficient stock (maybe redirect with error)
                // For now, just cap at max stock
                $_SESSION['cart'][$product_id] = $product['stock'];
            }
        }
    }
}

// Redirect to cart page
header("Location: carrinho.php");
exit;
?>
