<?php
session_start();

if (!isset($_GET['file'])) {
    echo "Archivo no especificado.";
    exit();
}

$archivo = $_GET['file'];

$rutaArchivo = 'uploads/' . basename($archivo);

if (!file_exists($rutaArchivo)) {
    echo "Archivo no encontrado.";
    exit();
}

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . basename($rutaArchivo) . '"');
header('Content-Length: ' . filesize($rutaArchivo));

readfile($rutaArchivo);
exit();
?>