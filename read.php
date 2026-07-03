<?php
header("Content-Type: application/json");
require_once "../config.php";

$sql = "SELECT id, nombre, email, telefono, fecha_registro FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);

$usuarios = [];
while ($fila = $result->fetch_assoc()) {
    $usuarios[] = $fila;
}

echo json_encode($usuarios);
$conn->close();
?>
