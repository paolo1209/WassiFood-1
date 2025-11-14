<?php
$pageTitle = "Carrito";
include_once __DIR__ . "/../includes/header.php";
include_once __DIR__ . "/../includes/navbar_user.php";
?>
<main class="py-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <h4 class="mb-3">Tu carrito</h4>
        <!-- Items del carrito -->
        <div class="list-group mb-3">
          <?php for ($i = 0; $i < 2; $i++): ?>
          <div class="list-group-item d-flex align-items-center">
            <div class="flex-grow-1">
              <h6 class="mb-1">Pizza Calzone European</h6>
              <div class="small text-muted">$32 · Tamaño 14"</div>
            </div>
            <div class="d-flex align-items-center me-3">
              <button class="btn btn-sm btn-outline-secondary">-</button>
              <span class="mx-2">1</span>
              <button class="btn btn-sm btn-outline-secondary">+</button>
            </div>
            <div class="fw-semibold me-3">$32</div>
            <button class="btn btn-sm btn-link text-danger">
              <i class="bi bi-trash"></i>
            </button>
          </div>
          <?php endfor; ?>
        </div>

        <a href="/wassifood_web/user/home.php" class="btn btn-link px-0">
          ← Seguir explorando restaurantes
        </a>
      </div>

      <!-- Resumen -->
      <div class="col-lg-4">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h6 class="mb-2">Dirección de entrega</h6>
            <p class="small mb-1">211B Thornridge Cir. Syracuse</p>
            <button class="btn btn-sm btn-outline-secondary mb-3">Editar dirección</button>

            <h6 class="mb-2">Resumen</h6>
            <div class="d-flex justify-content-between small mb-1">
              <span>Subtotal</span><span>$64</span>
            </div>
            <div class="d-flex justify-content-between small mb-1">
              <span>Envío</span><span>$4</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between fw-semibold mb-3">
              <span>Total</span><span>$68</span>
            </div>
            <a href="/wassifood_web/user/checkout.php" class="btn btn-primary w-100">
              Realizar pedido
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
