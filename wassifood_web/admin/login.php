<?php
$pageTitle = "Login administrador";
include_once __DIR__ . "/../includes/header.php";
?>
<main class="d-flex align-items-center justify-content-center" style="min-height:100vh;background:#101018;">
  <div class="card shadow-lg border-0" style="max-width:380px;width:100%;">
    <div class="card-body p-4">
      <div class="text-center mb-3">
        <span class="logo-dot mb-2" style="width:32px;height:32px;"></span>
        <h4 class="mb-0">WassiFood Admin</h4>
        <p class="text-muted small mb-0">Panel de gestión interna</p>
      </div>
      <form>
        <div class="mb-3">
          <label class="form-label small">Usuario o correo</label>
          <input type="text" class="form-control" placeholder="admin@wassifood.com">
        </div>
        <div class="mb-2">
          <label class="form-label small">Contraseña</label>
          <input type="password" class="form-control" placeholder="********">
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check small">
            <input class="form-check-input" type="checkbox" id="remember">
            <label class="form-check-label" for="remember">Recordarme</label>
          </div>
          <a href="#" class="small">¿Olvidaste tu contraseña?</a>
        </div>
        <a href="/wassifood_web/admin/dashboard.php" class="btn btn-primary w-100">
          Ingresar
        </a>
      </form>
    </div>
  </div>
</main>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
