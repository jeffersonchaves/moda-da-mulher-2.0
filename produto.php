<?php
require_once 'config/db.php';
include 'header.php';

$id = $_GET['id'] ?? null;
$product = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
}

if (!$product) {
    echo "<div class='container my-5'><h2>Produto não encontrado.</h2><a href='index.php' class='btn btn-primary'>Voltar</a></div>";
    include 'footer.php';
    exit;
}
?>

<main class="produto">

    <div class="container">

        <nav class="mt-4" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
            </ol>
        </nav>

        <!-- Imagem e descrição -->
        <div class="row">
            <div class="col-md-7">
                <img src="assets/images/produtos/thumb/<?php echo htmlspecialchars($product['image']); ?>" class="w-100" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="col-md-5">

                <h1><?php echo htmlspecialchars($product['name']); ?></h1>

                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

                <div class="rating text-warning">
                    <?php 
                    $rating = $product['rating'] ?? 5;
                    for ($i = 0; $i < 5; $i++): 
                        if ($i < $rating): ?>
                            <i class="bi bi-star-fill"></i>
                        <?php else: ?>
                            <i class="bi bi-star"></i>
                        <?php endif; 
                    endfor; ?>
                </div>

                <h5 class="preco mt-3">R$ <?php echo number_format($product['price'], 2, ',', '.'); ?></h5>
                
                <?php 
                // Fetch Settings
                $settings = [];
                $stmt = $pdo->query("SELECT * FROM settings");
                while ($row = $stmt->fetch()) {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
                $pix_discount = $settings['pix_discount'] ?? 10;
                $pixPrice = $product['price'] * (1 - ($pix_discount / 100));
                ?>
                <p class="text-success fw-bold mb-1">
                    R$ <?php echo number_format($pixPrice, 2, ',', '.'); ?> no Pix (<?php echo $pix_discount; ?>% de desconto)
                </p>

                <div class="comprar mt-4">

                    <form action="carrinho_add.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Parcelamento</label>
                            <!-- ... (installments select remains same) ... -->
                            <select class="form-select" aria-label="Opções de parcelamento">
                                <?php 
                                $price = $product['price'];
                                $max_installments = $settings['max_installments'] ?? 12;
                                $interest_rate = $settings['interest_rate'] ?? 5;
                                $interest_start = $settings['interest_start'] ?? 7;

                                for ($i = 1; $i <= $max_installments; $i++): 
                                    if ($i < $interest_start) {
                                        $total = $price;
                                        $installmentValue = $total / $i;
                                        $text = "sem juros";
                                    } else {
                                        $total = $price * (1 + ($interest_rate / 100));
                                        $installmentValue = $total / $i;
                                        $text = "com juros (Total: R$ " . number_format($total, 2, ',', '.') . ")";
                                    }
                                ?>
                                <option value="<?php echo $i; ?>">
                                    <?php echo $i; ?>x de R$ <?php echo number_format($installmentValue, 2, ',', '.'); ?> <?php echo $text; ?>
                                </option>
                                <?php endfor; ?>
                            </select>
                            <?php if ($price > 0 && $max_installments >= $interest_start): ?>
                            <small class="text-muted d-block mt-1">Juros de <?php echo $interest_rate; ?>% para parcelas a partir de <?php echo $interest_start; ?>x.</small>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Quantidade</label>
                            <?php 
                            $stock = $product['stock'];
                            $max_qty = min($stock, 10);
                            ?>
                            <select class="form-select" name="quantity" aria-label="Quantidade" <?php echo $stock <= 0 ? 'disabled' : ''; ?>>
                                <?php if ($stock > 0): ?>
                                    <?php for ($i = 1; $i <= $max_qty; $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                <?php else: ?>
                                    <option value="0">Esgotado</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success w-100 mt-4" <?php echo $stock <= 0 ? 'disabled' : ''; ?>>
                            <?php echo $stock > 0 ? 'Comprar' : 'Produto Esgotado'; ?>
                        </button>

                    </form>

                </div>

            </div>
        </div>
        <!-- /.imagem e descricao -->

        <div class="comentarios row">
            <div class="col">

                <div class="fb-comments" 
                    data-href="https://www.seusite.com/produto.php?id=<?php echo $product['id']; ?>" 
                    data-width="100%" 
                    data-numposts="5">
                </div>

            </div>
        </div>
        
    </div>
</main>

<script async defer crossorigin="anonymous" 
    src="https://connect.facebook.net/pt_BR/sdk.js#xfbml=1&version=v19.0">
</script>

<?php include 'footer.php'; ?>