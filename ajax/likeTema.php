<?php
session_start();
require_once("../includes/conexion.php");

header('Content-Type: application/json');

if (!isset($_SESSION['id']) || !isset($_GET['tema_id'])) {
    echo json_encode(['success' => false, 'error' => 'No autorizado.']);
    exit();
}

$usuario_id = $_SESSION['id'];
$tema_id = intval($_GET['tema_id']);

$verificaStmt = $conn->prepare("SELECT id FROM likes WHERE usuario_id = ? AND tema_id = ?");
$verificaStmt->bind_param("ii", $usuario_id, $tema_id);
$verificaStmt->execute();
$verificaStmt->store_result();

if ($verificaStmt->num_rows > 0) {

    echo json_encode(['success' => false, 'error' => 'Ya diste like a este tema.']);
    $verificaStmt->close();
    $conn->close();
    exit();
}

$verificaStmt->close();

$stmt = $conn->prepare("INSERT INTO likes (usuario_id, tema_id) VALUES (?, ?)");
$stmt->bind_param("ii", $usuario_id, $tema_id);

if ($stmt->execute()) {

    $conteo = $conn->prepare("SELECT COUNT(*) AS total FROM likes WHERE tema_id = ?");
    $conteo->bind_param("i", $tema_id);
    $conteo->execute();
    $total = $conteo->get_result()->fetch_assoc()['total'];
    $conteo->close();

    $usuariosStmt = $conn->prepare("SELECT u.nombre FROM likes l JOIN usuarios u ON l.usuario_id = u.id WHERE l.tema_id = ?");
    $usuariosStmt->bind_param("i", $tema_id);
    $usuariosStmt->execute();
    $usuariosResult = $usuariosStmt->get_result();
    $usuarios = [];
    while ($usuario = $usuariosResult->fetch_assoc()) {
        $usuarios[] = $usuario['nombre'];
    }
    $usuariosStmt->close();

    echo json_encode(['success' => true, 'total' => $total, 'usuarios' => $usuarios]);
} else {
    echo json_encode(['success' => false, 'error' => 'Error al dar like.']);
}

$stmt->close();
$conn->close();
?>