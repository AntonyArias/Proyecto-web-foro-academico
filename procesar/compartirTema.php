<?php
session_start();
require_once("../includes/conexion.php");

header('Content-Type: application/json');

if (!isset($_SESSION['id']) || !isset($_POST['tema_id'])) {
    echo json_encode(['success' => false, 'error' => 'No autorizado.']);
    exit();
}

$usuario_id = $_SESSION['id'];
$tema_id = intval($_POST['tema_id']);

$stmt = $conn->prepare("INSERT IGNORE INTO compartidos (usuario_id, tema_id) VALUES (?, ?)");
$stmt->bind_param("ii", $usuario_id, $tema_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Error al compartir el tema.']);
}

$stmt->close();
$conn->close();
?>