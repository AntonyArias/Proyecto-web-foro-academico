<?php
session_start();
require_once("../includes/conexion.php");

if (!isset($_SESSION['id']) || !isset($_POST['tema_id']) || empty($_POST['nuevo_contenido'])) {
    die("error: datos incompletos");
}

$temaId = intval($_POST['tema_id']);
$nuevoContenido = trim($_POST['nuevo_contenido']);

$stmt = $conn->prepare("SELECT autor_id FROM temas WHERE id = ?");
$stmt->bind_param("i", $temaId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $tema = $result->fetch_assoc();
    if ($tema['autor_id'] == $_SESSION['id']) {
        $update = $conn->prepare("UPDATE temas SET contenido = ? WHERE id = ?");
        $update->bind_param("si", $nuevoContenido, $temaId);
        $update->execute();
        echo "ok";
    } else {
        echo "error: no autorizado";
    }
} else {
    echo "error: tema no encontrado";
}
?>