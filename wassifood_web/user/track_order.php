<?php
$pageTitle = "Seguimiento del pedido";
include_once __DIR__ . "/../includes/header.php";
include_once __DIR__ . "/../includes/navbar_user.php";
?>
<main class="py-4">
  <div class="container">
    <section class="mb-3">
      <h4 class="mb-1">Track Order</h4>
      <p class="small text-muted mb-0">Uttora Coffee House · Pedido #WF-00045</p>
    </section>

    <section class="mb-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
              <div class="small text-muted">Tiempo estimado de entrega</div>
              <h3 class="mb-0">20 min</h3>
            </div>
            <span class="badge bg-success">En camino</span>
          </div>
          <p class="small text-muted mb-0">Tu pedido ha salido del restaurante y va hacia tu dirección.</p>
        </div>
      </div>
    </section>

    <!-- Timeline -->
    <section class="mb-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="timeline-step completed mb-3">
            <div class="timeline-badge"></div>
            <div class="timeline-title">Tu orden fue recibida</div>
            <p class="small text-muted ms-4 mb-0">El restaurante está confirmando los detalles del pedido.</p>
          </div>
          <div class="timeline-step completed mb-3">
            <div class="timeline-badge"></div>
            <div class="timeline-title">El restaurante está preparando tu pedido</div>
            <p class="small text-muted ms-4 mb-0">Los platos están casi listos.</p>
          </div>
          <div class="timeline-step completed mb-3">
            <div class="timeline-badge"></div>
            <div class="timeline-title">El delivery retiró tu pedido</div>
            <p class="small text-muted ms-4 mb-0">El repartidor está de camino.</p>
          </div>
          <div class="timeline-step mb-1">
            <div class="timeline-badge"></div>
            <div class="timeline-title">Pedido entregado</div>
            <p class="small text-muted ms-4 mb-0">Gracias por usar WassiFood.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Repartidor -->
    <section>
      <div class="card border-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div class="d-flex align-items-center">
            <div class="me-3">
              <div class="rounded-circle bg-secondary bg-opacity-25" style="width:48px;height:48px;"></div>
            </div>
            <div>
              <div class="fw-semibold">Robert F.</div>
              <div class="small text-muted">Repartidor asignado</div>
            </div>
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary btn-sm">
              <i class="bi bi-telephone"></i>
            </button>
            <button class="btn btn-primary btn-sm">
              <i class="bi bi-chat-dots"></i>
            </button>
          </div>
        </div>
      </div>
    </section>
  </div>
</main>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
