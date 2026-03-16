<?php
require_once("includes/conexion.php");

header('Content-Type: application/json');

if (!isset($_GET['nombre'])) {
    echo json_encode(['error' => 'Nombre no proporcionado']);
    exit();
}

$nombre = trim($_GET['nombre']);

$stmt = $conn->prepare("SELECT id FROM usuarios WHERE nombre = ?");
$stmt->bind_param("s", $nombre);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode(['error' => 'Usuario no encontrado']);
}

$stmt->close();
$conn->close();
?>