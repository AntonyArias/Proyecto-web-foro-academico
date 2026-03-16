<?php

$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "foro_academico";

// Crear conexión
$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Opcional: definir charset para evitar problemas con tildes
$conn->set_charset("utf8mb4");

// Ya puedes usar $conn en cualquier archivo que incluya este
?>
