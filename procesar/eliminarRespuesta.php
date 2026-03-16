<?php
session_start();
require_once("../includes/conexion.php");

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión']);
    exit();
}

if (!isset($_POST['respuesta_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID de respuesta no especificado']);
    exit();
}

$respuesta_id = intval($_POST['respuesta_id']);

$stmt = $conn->prepare("SELECT autor_id FROM respuestas WHERE id = ?");
$stmt->bind_param("i", $respuesta_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($result['autor_id'] != $_SESSION['id']) {
    echo json_encode(['success' => false, 'message' => 'No tienes permiso para eliminar esta respuesta']);
    exit();
}

$stmt = $conn->prepare("DELETE FROM respuestas WHERE id = ?");
$stmt->bind_param("i", $respuesta_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al eliminar la respuesta']);
}

$stmt->close();
$conn->close();
?>