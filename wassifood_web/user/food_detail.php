<?php
$pageTitle = "Detalle del plato";
include_once __DIR__ . "/../includes/header.php";
include_once __DIR__ . "/../includes/navbar_user.php";
?>
<main class="py-4">
  <div class="container">
    <section class="mb-3">
      <div class="row g-4">
        <div class="col-md-6">
          <div class="ratio ratio-4x3 bg-secondary bg-opacity-10 rounded-4 mb-3"></div>
        </div>
        <div class="col-md-6">
          <h2 class="mb-1">Burger Bistro</h2>
          <p class="small text-muted mb-2">Rose Garden Restaurant · <i class="bi bi-star-fill text-warning"></i> 4.8</p>
          <p class="mb-2 text-muted">
            Jugosa hamburguesa con queso, salsa especial y vegetales frescos servida en pan brioche tostado.
          </p>
          <h3 class="text-primary mb-3">$12.90</h3>

          <!-- Opciones -->
          <div class="mb-3">
            <h6>Tamaño</h6>
            <div class="btn-group" role="group">
              <input type="radio" class="btn-check" name="size" id="size-s" checked>
              <label class="btn btn-outline-secondary btn-sm" for="size-s">S</label>

              <input type="radio" class="btn-check" name="size" id="size-m">
              <label class="btn btn-outline-secondary btn-sm" for="size-m">M</label>

              <input type="radio" class="btn-check" name="size" id="size-l">
              <label class="btn btn-outline-secondary btn-sm" for="size-l">L</label>
            </div>
          </div>

          <div class="mb-3">
            <h6>Extras</h6>
            <div class="d-flex flex-wrap gap-2">
              <span class="badge badge-soft rounded-pill">Queso extra</span>
              <span class="badge badge-soft rounded-pill">Tocino</span>
              <span class="badge badge-soft rounded-pill">Papas grandes</span>
            </div>
          </div>

          <!-- Cantidad y botón -->
          <div class="d-flex align-items-center justify-content-between">
            <div class="btn-group" role="group" aria-label="Cantidad">
              <button class="btn btn-outline-secondary">-</button>
              <button class="btn btn-outline-secondary" disabled>1</button>
              <button class="btn btn-outline-secondary">+</button>
            </div>
            <a href="/wassifood_web/user/cart.php" class="btn btn-primary btn-lg">
              Añadir al carrito
            </a>
          </div>
        </div>
      </div>
    </section>
  </div>
</main>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
