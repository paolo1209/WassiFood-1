<?php
// config/db.php
// Aquí más adelante podrás configurar la conexión a MySQL con XAMPP.

$host = "localhost";
$dbname = "wassifood";
$username = "root";
$password = "";

// Ejemplo de conexión (comentado para que no genere error si aún no existe la BD):
/*
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
*/
?>
