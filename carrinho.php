<?php
require_once 'config/db.php';
include 'header.php';

$cart = $_SESSION['cart'] ?? [];
$products = [];
$total = 0;
$shipping = 0;

if (!empty($cart)) {
    $ids = implode(',', array_keys($cart));
    // Sanitize IDs just in case, though array_keys of session should be safe if handled correctly
    // Using placeholders for array IN clause is tricky, so we'll just iterate or use a safe query if IDs are integers.
    // Let's assume IDs are integers.
    $ids_safe = array_map('intval', array_keys($cart));
    $in  = str_repeat('?,', count($ids_safe) - 1) . '?';
    
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
    $stmt->execute($ids_safe);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Handle Shipping Calculation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cep'])) {
    $cep = preg_replace('/[^0-9]/', '', $_POST['cep']);
    if (strlen($cep) === 8) {
        $shipping = 25.00; // Mock shipping cost
    }
}
?>

<main class="carrinho my-5">
    <div class="container">
        <h1 class="mb-4">Seu Carrinho</h1>

        <?php if (empty($products)): ?>
            <div class="alert alert-info">Seu carrinho está vazio. <a href="index.php">Voltar as compras</a></div>
        <?php else: ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Preço</th>
                                    <th>Qtd</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): 
                                    $qty = $cart[$product['id']];
                                    $subtotal = $product['price'] * $qty;
                                    $total += $subtotal;
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="assets/images/produtos/thumb/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 60px; height: 60px; object-fit: cover;" class="me-3">
                                            <div>
                                                <h6 class="mb-0"><?php echo htmlspecialchars($product['name']); ?></h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>R$ <?php echo number_format($product['price'], 2, ',', '.'); ?></td>
                                    <td><?php echo $qty; ?></td>
                                    <td>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-light border-0">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Resumo do Pedido</h5>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span>R$ <?php echo number_format($total, 2, ',', '.'); ?></span>
                            </div>

                            <hr>

                            <form action="" method="POST" class="mb-3">
                                <label class="form-label">Calcular Frete</label>
                                <div class="input-group">
                                    <input type="text" name="cep" class="form-control" placeholder="00000-000" value="<?php echo htmlspecialchars($_POST['cep'] ?? ''); ?>">
                                    <button class="btn btn-outline-secondary" type="submit">Calcular</button>
                                </div>
                                <?php if ($shipping > 0): ?>
                                    <div class="d-flex justify-content-between mt-2 text-success">
                                        <span>Frete</span>
                                        <span>R$ <?php echo number_format($shipping, 2, ',', '.'); ?></span>
                                    </div>
                                <?php endif; ?>
                            </form>

                            <hr>

                            <div class="d-flex justify-content-between mb-4 fw-bold fs-5">
                                <span>Total</span>
                                <span>R$ <?php echo number_format($total + $shipping, 2, ',', '.'); ?></span>
                            </div>

                            <button class="btn btn-success w-100 btn-lg">Finalizar Compra</button>
                            <a href="index.php" class="btn btn-link w-100 mt-2 text-decoration-none">Continuar Comprando</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>
