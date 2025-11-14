<?php
$pageTitle = "Pago exitoso";
include_once __DIR__ . "/../includes/header.php";
include_once __DIR__ . "/../includes/navbar_user.php";
?>
<main class="py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card border-0 shadow-sm text-center p-4">
          <div class="card-body">
            <div class="mb-3">
              <span class="logo-dot" style="width:40px;height:40px;"></span>
            </div>
            <h3 class="mb-2">¡Tu pago se ha realizado correctamente!</h3>
            <p class="text-muted mb-4">
              Disfruta de nuestro servicio. Te avisaremos cuando tu pedido esté en camino.
            </p>
            <a href="/wassifood_web/user/track_order.php" class="btn btn-primary mb-2">
              Ver seguimiento del pedido
            </a>
            <div>
              <a href="/wassifood_web/user/home.php" class="small">Volver al inicio</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
