<?php
require_once 'config/db.php';
include 'header.php';

// Get filter parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? '';

// Build query
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND name LIKE ?";
    $params[] = "%$search%";
}

if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}

// Sorting
switch ($sort) {
    case 'price_asc':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY price DESC";
        break;
    default:
        $sql .= " ORDER BY created_at DESC";
        break;
}

// Execute query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get all categories for filter
$catStmt = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<main class="produtos py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Filtros</h5>
                    </div>
                    <div class="card-body">
                        <form action="produtos.php" method="GET">
                            
                            <!-- Search -->
                            <div class="mb-3">
                                <label class="form-label">Buscar</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Nome do produto...">
                                    <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
                                </div>
                            </div>

                            <!-- Categories -->
                            <div class="mb-3">
                                <label class="form-label">Categorias</label>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <a href="produtos.php?<?php echo http_build_query(array_merge($_GET, ['category' => ''])); ?>" class="<?php echo $category === '' ? 'fw-bold text-primary' : 'text-dark text-decoration-none'; ?>">
                                            Todas
                                        </a>
                                    </li>
                                    <?php foreach ($categories as $cat): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <a href="produtos.php?<?php echo http_build_query(array_merge($_GET, ['category' => $cat])); ?>" class="<?php echo $category === $cat ? 'fw-bold text-primary' : 'text-dark text-decoration-none'; ?>">
                                            <?php echo htmlspecialchars($cat); ?>
                                        </a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <!-- Sorting -->
                            <div class="mb-3">
                                <label class="form-label">Ordenar por</label>
                                <select class="form-select" name="sort" onchange="this.form.submit()">
                                    <option value="" <?php echo $sort === '' ? 'selected' : ''; ?>>Mais Recentes</option>
                                    <option value="price_asc" <?php echo $sort === 'price_asc' ? 'selected' : ''; ?>>Menor Preço</option>
                                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : ''; ?>>Maior Preço</option>
                                </select>
                            </div>
                            
                            <!-- Preserve other params when submitting form -->
                            <?php if ($category): ?>
                                <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                            <?php endif; ?>

                        </form>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="col-lg-9">
                <div class="row">
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $product): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card card-produto rounded-0 border-0 h-100">
                                <a href="produto.php?id=<?php echo $product['id']; ?>">
                                    <img src="assets/images/produtos/thumb/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top rounded-0" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                </a>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">
                                        <a href="produto.php?id=<?php echo $product['id']; ?>" class="text-decoration-none text-dark">
                                            <?php echo htmlspecialchars($product['name']); ?>
                                        </a>
                                    </h5>
                                    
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

                                    <div class="mt-auto">
                                        <p class="card-text fs-5">R$ <?php echo number_format($product['price'], 2, ',', '.'); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                Nenhum produto encontrado com os filtros selecionados.
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>