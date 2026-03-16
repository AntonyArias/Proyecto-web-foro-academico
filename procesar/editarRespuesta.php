<?php
session_start();
require_once("../includes/conexion.php");

if (isset($_POST['id_respuesta']) && isset($_POST['nuevo_contenido'])) {
    $idRespuesta = intval($_POST['id_respuesta']);
    $nuevoContenido = trim($_POST['nuevo_contenido']);

    $stmt = $conn->prepare("SELECT autor_id FROM respuestas WHERE id = ?");
    $stmt->bind_param("i", $idRespuesta);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $respuesta = $result->fetch_assoc();
        if ($respuesta['autor_id'] == $_SESSION['id']) {
            $updateStmt = $conn->prepare("UPDATE respuestas SET contenido = ? WHERE id = ?");
            $updateStmt->bind_param("si", $nuevoContenido, $idRespuesta);
            
            if ($updateStmt->execute()) {
                echo "ok";
            } else {
                echo "error: no se pudo actualizar";
            }
        } else {
            echo "error: no autorizado";
        }
    } else {
        echo "error: respuesta no encontrada";
    }
} else {
    echo "error: datos incompletos";
}
?>