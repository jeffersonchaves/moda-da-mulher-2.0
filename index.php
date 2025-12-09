<?php
require_once 'config/db.php';
include 'header.php';

// Fetch products from database
try {
    // Fetch Settings
$settings = [];
$stmt = $pdo->query("SELECT * FROM settings");
while ($row = $stmt->fetch()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
$limit = $settings['home_product_count'] ?? 8;

// Fetch Products (Featured first, then others)
$stmt = $pdo->prepare("SELECT * FROM products ORDER BY featured DESC, id DESC LIMIT ?");
$stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
    // Log error or handle gracefully
}
?>

  <section class="slideshow">

    <div class="container">

      <div id="carousel" class="carousel slide">

        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="assets/images/banners/banner-1.jpg" class="d-block w-100" alt="">
          </div>

          <div class="carousel-item">
            <img src="assets/images/banners/banner-2.jpg" class="d-block w-100" alt="">
          </div>
        </div>
        <!-- /.carousel-inner -->

        <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Próximo</span>
        </button>

      </div>

    </div>

  </section>
  <!-- /.slideshow -->

  <section class="banners mt-4">

    <div class="container">

      <div class="row">
        <div class="col-md-6">
          <img src="assets/images/banners/Parcelas 12x.png" class="d-block w-100" alt="">
        </div>

        <div class="col-md-6">
          <img src="assets/images/banners/Entrega todo Pais.png" class="d-block w-100" alt="">
        </div>

      </div>

    </div>

  </section>
  <!-- /.banners -->

  <section class="mais-populares mt-5 text-center">
    <div class="container">
      <h2>Mais populares</h2>
    </div>
  </section>
  <!-- /.mais-populares -->

  <main class="produtos">

    <div class="container">

      <div class="row">

        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
            <!-- Produto -->
            <div class="col-md-3">
              <div class="card card-produto rounded-0 border-0">
                <a href="produto.php?id=<?php echo $product['id']; ?>">
                  <img src="assets/images/produtos/thumb/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top rounded-0" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </a>
                <div class="card-body">

                  <h5 class="card-title"><a href="produto.php?id=<?php echo $product['id']; ?>" class="text-decoration-none text-dark"><?php echo htmlspecialchars($product['name']); ?></a></h5>

                  <p class="card-text text-warning">
                    <?php 
                    $rating = $product['rating'] ?? 5;
                    for ($i = 0; $i < 5; $i++): 
                        if ($i < $rating): ?>
                            <i class="bi bi-star-fill"></i>
                        <?php else: ?>
                            <i class="bi bi-star"></i>
                        <?php endif; 
                    endfor; ?>
                  </p>

                  <p class="card-text">R$ <?php echo number_format($product['price'], 2, ',', '.'); ?></p>

                </div>
              </div>
            </div>
            <!-- /Produto -->
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>Nenhum produto encontrado.</p>
            </div>
        <?php endif; ?>

      </div>

    </div>

  </main>
  <!-- /.produtos -->

  <section class="container veja-mais">

    <div class="d-flex justify-content-center my-5">
      <a href="produtos.php" class="btn btn-lg btn-warning text-uppercase rounded-pill px-4 text-decoration-none text-dark">veja mais</a>
    </div>

  </section>
  <!-- /.veja-mais -->

<?php include 'footer.php'; ?>
