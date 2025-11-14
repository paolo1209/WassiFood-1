<?php
// includes/navbar_user.php
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-primary" href="/wassifood_web/user/home.php">
      <span class="logo-dot me-1"></span>WassiFood
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser"
            aria-controls="navbarUser" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarUser">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
        <li class="nav-item me-3">
          <a class="nav-link" href="/wassifood_web/user/home.php">Inicio</a>
        </li>
        <li class="nav-item me-3">
          <a class="nav-link" href="/wassifood_web/user/orders.php">Mis pedidos</a>
        </li>
        <li class="nav-item me-3">
          <a class="nav-link position-relative" href="/wassifood_web/user/cart.php">
            <i class="bi bi-bag"></i> Carrito
            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle small">2</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="btn btn-outline-primary btn-sm" href="/wassifood_web/user/profile.php">
            <i class="bi bi-person-circle me-1"></i> Perfil
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
