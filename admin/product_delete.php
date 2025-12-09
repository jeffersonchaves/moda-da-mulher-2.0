<?php
require_once 'auth.php';
require_once '../config/db.php';

check_auth();

$id = $_GET['id'] ?? null;
if ($id) {
    // Get image to delete file
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    
    if ($product) {
        $imagePath = '../assets/images/produtos/thumb/' . $product['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header("Location: products.php");
exit;
?>
