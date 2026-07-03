<?php
header("Content-Type: application/json");
require_once "../config.php";

$data = json_decode(file_get_contents("php://input"), true);

$id = intval($data["id"] ?? 0);
$nombre = $conn->real_escape_string(trim($data["nombre"] ?? ""));
$email = $conn->real_escape_string(trim($data["email"] ?? ""));
$telefono = $conn->real_escape_string(trim($data["telefono"] ?? ""));

if ($id <= 0 || $nombre === "" || $email === "") {
    http_response_code(400);
    echo json_encode(["error" => "Datos incompletos"]);
    exit;
}

$stmt = $conn->prepare("UPDATE usuarios SET nombre=?, email=?, telefono=? WHERE id=?");
$stmt->bind_param("sssi", $nombre, $email, $telefono, $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al actualizar: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
