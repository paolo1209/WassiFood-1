<?php
// includes/header.php
// Cabecera HTML común para todas las vistas.
if (!isset($pageTitle)) {
    $pageTitle = "WassiFood";
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?php echo htmlspecialchars($pageTitle); ?> | WassiFood</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Estilos propios -->
    <link rel="stylesheet" href="/wassifood_web/assets/css/style.css">
</head>
<body class="bg-light">
