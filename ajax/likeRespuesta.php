<?php
session_start();
require_once("../includes/conexion.php");

header('Content-Type: application/json');

if (!isset($_SESSION['id']) || !isset($_POST['respuesta_id'])) {
    echo json_encode(['success' => false, 'error' => 'No autorizado.']);
    exit();
}

$usuario_id = $_SESSION['id'];
$respuesta_id = intval($_POST['respuesta_id']);

$temaStmt = $conn->prepare("SELECT tema_id FROM respuestas WHERE id = ?");
$temaStmt->bind_param("i", $respuesta_id);
$temaStmt->execute();
$temaResult = $temaStmt->get_result()->fetch_assoc();
$tema_id = $temaResult ? $temaResult['tema_id'] : 0;
$temaStmt->close();

$checkLikeStmt = $conn->prepare("SELECT id FROM likes_respuestas WHERE usuario_id = ? AND respuesta_id = ?");
$checkLikeStmt->bind_param("ii", $usuario_id, $respuesta_id);
$checkLikeStmt->execute();
$checkLikeStmt->store_result();

if ($checkLikeStmt->num_rows > 0) {
    echo json_encode(['success' => false, 'error' => 'Ya diste like a esta respuesta.']);
    exit();
}

$stmt = $conn->prepare("INSERT INTO likes_respuestas (usuario_id, respuesta_id) VALUES (?, ?)");
$stmt->bind_param("ii", $usuario_id, $respuesta_id);

if ($stmt->execute()) {
    $conteo = $conn->prepare("SELECT COUNT(*) AS total FROM likes_respuestas WHERE respuesta_id = ?");
    $conteo->bind_param("i", $respuesta_id);
    $conteo->execute();
    $total = $conteo->get_result()->fetch_assoc()['total'];
    $conteo->close();

    echo json_encode(['success' => true, 'total' => $total]);
} else {
    echo json_encode(['success' => false, 'error' => 'Error al dar like a la respuesta.']);
}

$stmt->close();
$conn->close();
?>