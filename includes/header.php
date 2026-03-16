<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Foro Académico</title>
    <link rel="stylesheet" href="css/variables.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div style="position: absolute; top: 20px; right: 20px;">
        <button id="themeToggle" class="theme-toggle-btn">
            <i class="fas fa-moon"></i> Modo Oscuro
        </button>
    </div>
