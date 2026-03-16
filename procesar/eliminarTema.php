<?php
session_start();
require_once("../includes/conexion.php");

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión']);
    exit();
}

if (!isset($_POST['tema_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID de tema no especificado']);
    exit();
}

$tema_id = intval($_POST['tema_id']);

$stmt = $conn->prepare("SELECT autor_id FROM temas WHERE id = ?");
$stmt->bind_param("i", $tema_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($result['autor_id'] != $_SESSION['id']) {
    echo json_encode(['success' => false, 'message' => 'No tienes permiso para eliminar este tema']);
    exit();
}

$stmt = $conn->prepare("DELETE FROM temas WHERE id = ?");
$stmt->bind_param("i", $tema_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al eliminar el tema']);
}

$stmt->close();
$conn->close();
?>