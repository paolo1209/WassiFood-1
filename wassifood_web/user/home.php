<?php
$pageTitle = "Inicio";
$userName = "Raúl"; // Esto luego vendrá de la sesión.
include_once __DIR__ . "/../includes/header.php";
include_once __DIR__ . "/../includes/navbar_user.php";
?>
<main class="py-4">
  <div class="container">
    <!-- Barra superior con dirección -->
    <section class="mb-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
          <small class="text-muted text-uppercase">Dirección</small>
          <div class="d-flex align-items-center">
            <i class="bi bi-geo-alt-fill text-primary me-1"></i>
            <button class="btn btn-link p-0 text-decoration-none">
              Casa 123 - Prueba
              <i class="bi bi-chevron-down ms-1 small"></i>
            </button>
          </div>
        </div>
        <span class="badge bg-dark text-light mt-2 mt-sm-0">
          Hola <?php echo htmlspecialchars($userName); ?>, Buenas tardes
        </span>
      </div>
    </section>

    <!-- Buscador -->
    <section class="mb-4">
      <div class="input-group input-group-lg shadow-sm">
        <span class="input-group-text bg-white border-0">
          <i class="bi bi-search text-muted"></i>
        </span>
        <input type="search" class="form-control border-0" placeholder="Buscar comidas o restaurantes...">
      </div>
    </section>

    <!-- Categorías -->
    <section class="mb-4">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Categorías</h5>
        <a href="#" class="small text-decoration-none text-muted">Ver todas</a>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <?php
        $categories = ["Todo", "Hamburguesas", "Pizzas", "Pollo", "Saludable", "Postres"];
        foreach ($categories as $index => $cat): ?>
          <button class="btn btn-sm <?php echo $index === 0 ? 'btn-primary' : 'btn-outline-secondary'; ?>">
            <?php echo htmlspecialchars($cat); ?>
          </button>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Restaurantes -->
    <section>
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Restaurantes</h5>
        <a href="#" class="small text-decoration-none text-muted">Ver todos</a>
      </div>
      <div class="row g-3">
        <!-- Card restaurante -->
        <?php for ($i = 0; $i < 4; $i++): ?>
          <div class="col-12 col-md-6 col-lg-3">
            <article class="card card-restaurant h-100 shadow-sm border-0">
              <div class="ratio ratio-16x9 bg-secondary bg-opacity-10">
                <!-- Aquí irá la imagen del restaurante -->
                <div class="d-flex justify-content-end p-2">
                  <span class="badge bg-white text-dark shadow-sm">
                    <i class="bi bi-star-fill text-warning me-1"></i>4.7
                  </span>
                </div>
              </div>
              <div class="card-body">
                <h6 class="card-title mb-1">Rose Garden Restaurant</h6>
                <p class="card-text small text-muted mb-2">Burger · Chicken · Rice · Wings</p>
                <div class="d-flex justify-content-between align-items-center small">
                  <span><i class="bi bi-bicycle me-1"></i>Envío $2.5</span>
                  <span><i class="bi bi-clock me-1"></i>20-30 min</span>
                </div>
              </div>
              <div class="card-footer bg-transparent border-0 pt-0">
                <a href="/wassifood_web/user/restaurant.php" class="btn btn-sm btn-primary w-100">Ver menú</a>
              </div>
            </article>
          </div>
        <?php endfor; ?>
      </div>
    </section>
  </div>
</main>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
