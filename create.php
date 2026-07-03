<?php
header("Content-Type: application/json");
require_once "../config.php";

$data = json_decode(file_get_contents("php://input"), true);

$nombre = $conn->real_escape_string(trim($data["nombre"] ?? ""));
$email = $conn->real_escape_string(trim($data["email"] ?? ""));
$telefono = $conn->real_escape_string(trim($data["telefono"] ?? ""));

if ($nombre === "" || $email === "") {
    http_response_code(400);
    echo json_encode(["error" => "Nombre y email son obligatorios"]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, telefono) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $email, $telefono);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "id" => $stmt->insert_id]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al crear: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
