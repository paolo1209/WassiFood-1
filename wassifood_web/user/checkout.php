<?php
$pageTitle = "Método de pago";
include_once __DIR__ . "/../includes/header.php";
include_once __DIR__ . "/../includes/navbar_user.php";
?>
<main class="py-4">
  <div class="container">
    <h4 class="mb-3">Método de pago</h4>
    <div class="row g-4">
      <div class="col-lg-7">
        <!-- Métodos -->
        <div class="card border-0 shadow-sm mb-3">
          <div class="card-body">
            <div class="nav nav-pills mb-3 gap-2">
              <button class="btn btn-outline-secondary active">Efectivo</button>
              <button class="btn btn-outline-secondary">Tarjeta</button>
              <button class="btn btn-outline-secondary">Yape/Plin</button>
            </div>
            <!-- Placeholder: aquí luego podrás alternar formularios según método -->
            <p class="small text-muted mb-0">
              Por ahora esta sección es estática. Más adelante podrás validar pagos reales o registrar solo la elección.
            </p>
          </div>
        </div>

        <!-- Formulario tarjeta (visual) -->
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-transparent">
            <strong>Datos de tarjeta (opcional)</strong>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label">Nombre del titular</label>
              <input type="text" class="form-control" placeholder="Juan Pérez">
            </div>
            <div class="mb-3">
              <label class="form-label">Número de tarjeta</label>
              <input type="text" class="form-control" placeholder="1234 5678 9012 3456">
            </div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Fecha de expiración</label>
                <input type="text" class="form-control" placeholder="MM/AAAA">
              </div>
              <div class="col-md-6">
                <label class="form-label">CVC</label>
                <input type="password" class="form-control" placeholder="***">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Resumen -->
      <div class="col-lg-5">
        <div class="card shadow-sm border-0">
          <div class="card-body">
            <h6 class="mb-2">Resumen del pedido</h6>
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
            <a href="/wassifood_web/user/payment_success.php" class="btn btn-primary w-100">
              Proceder al pago
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
