<?php
// includes/navbar_admin.php
?>
<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold" href="/wassifood_web/admin/dashboard.php">
      WassiFood Admin
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin"
            aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarAdmin">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/wassifood_web/admin/restaurants.php">Restaurantes</a></li>
        <li class="nav-item"><a class="nav-link" href="/wassifood_web/admin/dishes.php">Platos</a></li>
        <li class="nav-item"><a class="nav-link" href="/wassifood_web/admin/orders.php">Pedidos</a></li>
        <li class="nav-item"><a class="nav-link" href="/wassifood_web/admin/reports.php">Reportes</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="/wassifood_web/admin/logout.php">Salir</a></li>
      </ul>
    </div>
  </div>
</nav>
