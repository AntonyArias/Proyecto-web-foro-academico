<?php
session_start();
require_once("../includes/conexion.php");
require_once("../procesar/menciones.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

$contenido = trim($_POST['contenido']);
$tema_id = intval($_POST['tema_id']);
$autor_id = $_SESSION['id'];
$respuesta_a = isset($_POST['respuesta_a']) ? intval($_POST['respuesta_a']) : NULL;

if (empty($contenido) || strlen($contenido) > 1000) {
    die("Contenido inválido");
}

$stmt = $conn->prepare("INSERT INTO respuestas (tema_id, autor_id, contenido, respuesta_a) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iisi", $tema_id, $autor_id, $contenido, $respuesta_a);

if (!$stmt->execute()) {
    die("Error al responder: " . $stmt->error);
}

$respuesta_id = $stmt->insert_id;
$stmt->close();

$contenido = procesarMenciones($contenido, $tema_id, $autor_id, $conn, true, $respuesta_id);
$stmt = $conn->prepare("UPDATE respuestas SET contenido = ? WHERE id = ?");
$stmt->bind_param("si", $contenido, $respuesta_id);
$stmt->execute();
$stmt->close();

header("Location: ../verTema.php?id=" . $tema_id);
exit();
?>