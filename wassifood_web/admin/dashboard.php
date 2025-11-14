<?php
$pageTitle = "Dashboard";
include_once __DIR__ . "/../includes/header.php";
include_once __DIR__ . "/../includes/navbar_admin.php";
?>
<main class="py-4">
  <div class="container-fluid">
    <h3 class="mb-4">Resumen general</h3>
    <!-- KPIs -->
    <div class="row g-3 mb-4">
      <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="text-muted small mb-1">Pedidos de hoy</div>
            <div class="h3 mb-0">24</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="text-muted small mb-1">Pendientes</div>
            <div class="h3 mb-0">6</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="text-muted small mb-1">En reparto</div>
            <div class="h3 mb-0">4</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="text-muted small mb-1">Entregados</div>
            <div class="h3 mb-0">14</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Grillas -->
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <strong>Top restaurantes</strong>
            <span class="small text-muted">Esta semana</span>
          </div>
          <div class="card-body">
            <table class="table table-sm align-middle mb-0">
              <thead>
                <tr>
                  <th>Restaurante</th>
                  <th>Pedidos</th>
                  <th>Ingresos</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Spicy Restaurant</td>
                  <td>32</td>
                  <td>$640</td>
                </tr>
                <tr>
                  <td>Rose Garden</td>
                  <td>21</td>
                  <td>$420</td>
                </tr>
                <tr>
                  <td>Burger Bistro</td>
                  <td>18</td>
                  <td>$360</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
            <strong>Pedidos recientes</strong>
            <span class="small text-muted">Últimas 10 órdenes</span>
          </div>
          <div class="card-body">
            <table class="table table-sm align-middle mb-0">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Cliente</th>
                  <th>Restaurante</th>
                  <th>Total</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>#WF-00045</td>
                  <td>Raúl O.</td>
                  <td>Uttora Coffee House</td>
                  <td>$18.50</td>
                  <td><span class="badge bg-warning text-dark">En reparto</span></td>
                </tr>
                <tr>
                  <td>#WF-00044</td>
                  <td>María L.</td>
                  <td>Spicy Restaurant</td>
                  <td>$26.00</td>
                  <td><span class="badge bg-success">Entregado</span></td>
                </tr>
                <tr>
                  <td>#WF-00043</td>
                  <td>Pedro P.</td>
                  <td>Burger Bistro</td>
                  <td>$12.90</td>
                  <td><span class="badge bg-secondary">Pendiente</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
