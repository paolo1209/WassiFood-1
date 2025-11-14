<?php
$pageTitle = "Restaurante";
include_once __DIR__ . "/../includes/header.php";
include_once __DIR__ . "/../includes/navbar_user.php";
?>
<main class="py-4">
  <div class="container">
    <!-- Encabezado restaurante -->
    <section class="mb-3">
      <div class="row g-3 align-items-center">
        <div class="col-md-4">
          <div class="ratio ratio-16x9 bg-secondary bg-opacity-10 rounded-4"></div>
        </div>
        <div class="col-md-8">
          <h3 class="mb-1">Spicy Restaurant</h3>
          <div class="d-flex flex-wrap gap-3 small text-muted mb-2">
            <span><i class="bi bi-star-fill text-warning me-1"></i>4.7</span>
            <span><i class="bi bi-bicycle me-1"></i>Gratis</span>
            <span><i class="bi bi-clock me-1"></i>20-30 min</span>
          </div>
          <p class="mb-0 small text-muted">
            Mezclamos sabores frescos con ingredientes locales para ofrecerte hamburguesas únicas y picantes.
          </p>
        </div>
      </div>
    </section>

    <!-- Filtros / Tabs -->
    <section class="mb-3">
      <ul class="nav nav-pills">
        <li class="nav-item"><button class="nav-link active">Burger</button></li>
        <li class="nav-item"><button class="nav-link">Sandwich</button></li>
        <li class="nav-item"><button class="nav-link">Pizza</button></li>
        <li class="nav-item"><button class="nav-link">Bebidas</button></li>
      </ul>
    </section>

    <!-- Platos -->
    <section>
      <div class="row g-3">
        <?php for ($i = 0; $i < 6; $i++): ?>
          <div class="col-12 col-md-4">
            <article class="card h-100 shadow-sm border-0">
              <div class="ratio ratio-4x3 bg-secondary bg-opacity-10 rounded-top"></div>
              <div class="card-body">
                <h6 class="card-title mb-1">Burger Ferguson</h6>
                <p class="card-text small text-muted mb-2">Doble carne, queso cheddar y salsa picante.</p>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="fw-semibold">$8.50</span>
                  <a href="/wassifood_web/user/food_detail.php" class="btn btn-sm btn-outline-primary">
                    Añadir
                  </a>
                </div>
              </div>
            </article>
          </div>
        <?php endfor; ?>
      </div>
    </section>
  </div>
</main>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
