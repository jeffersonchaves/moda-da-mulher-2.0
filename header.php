<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
?>
<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Base URL for assets -->
  <base href="/moda-da-mulher-2.0/">

  <link rel="shortcut icon" href="assets/images/favicon/favicon-16x16.png" type="image/png">

  <title>Moda da Mulher</title>

  <link href="assets/styles/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="assets/styles/app.css">
  <link rel="stylesheet" href="assets/styles/produtos.css">

</head>

<body>

  <!-- cabeçalho principal -->
  <header class="bg-cor-primaria">

    <div class="container">

      <div class="row">

        <div class="col-lg-2 my-4 text-center text-lg-start">
          <a href="index.php">
            <img src="assets/images/logo.svg" alt="Moda da Mulher">
          </a>
        </div>

        <div class="col-lg-7 my-4 d-flex align-items-center">
          <form action="produtos.php" method="GET" class="site-search w-100">

            <div class="input-group">
              <input type="text" name="search" class="form-control rounded-pill py-2 px-4 pe-5" placeholder="escolha seu estilo aqui..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
              <button type="submit" class="btn position-absolute"> <i class="bi bi-search"></i> </button>
            </div>

          </form>
        </div>

        <div class="col-lg-3 d-flex align-items-center justify-content-end">

          <ul class="nav">
            <li class="nav-item">
              <a class="nav-link text-secondary" href="admin/index.php"><i class="bi bi-person-fill"></i> entrar</a>
            </li>

            <li class="nav-item">
              <a class="nav-link text-secondary" href="carrinho.php"><i class="bi bi-cart-fill position-relative">
                 <span class="badge position-absolute top-0 start-100 translate-middle bg-danger rounded-circle"><?php echo $cart_count; ?></span>
              </i> carrinho</a>
            </li>
          </ul>

        </div>

      </div>

    </div>

  </header>
  <!-- /cabeçalho principal -->

  <nav class="navbar navbar-expand-lg navbar-dark bg-cor-secundaria sticky-top">

    <div class="container">

      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu-principal">
        <i class="navbar-toggler-icon"></i>
      </button>

      <div class="collapse navbar-collapse" id="menu-principal">

        <ul class="navbar-nav ">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">Moda Feminina</a>

            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Lançamentos</a></li>
              <li><a class="dropdown-item" href="#">Moda Casual</a></li>
              <li><a class="dropdown-item" href="#">Moda Praia</a></li>
            </ul>

          </li>

          <li class="nav-item">
            <a class="nav-link" href="#">Calçados</a>
          </li>

        </ul>

      </div>
    </div>
  </nav>
  <!-- /.navbar -->