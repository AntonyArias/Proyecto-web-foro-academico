<?php
session_start();
require_once("../includes/conexion.php");

$correo = $_POST['correo'];
$claveIngresada = $_POST['clave'];

$stmt = $conn->prepare("SELECT id, nombre, clave, rol FROM usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();

    if (password_verify($claveIngresada, $usuario['clave'])) {
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];
        header("Location: ../menu.php");
        exit();
    } else {
        echo '<!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Error de inicio de sesión</title>
            <link rel="stylesheet" href="../css/background.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
            <link rel="stylesheet" href="../css/error-login.css">
        </head>
        <body class="body-error">
            <div class="error-container">
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h2>Error de autenticación</h2>
                    <p>Contraseña incorrecta. Por favor verifica tus credenciales.</p>
                    <a href="../login.php" class="error-link">Volver a intentar</a>
                </div>
            </div>
        </body>
        </html>';
    }
} else {
    echo '<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error de inicio de sesión</title>
        <link rel="stylesheet" href="../css/background.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <link rel="stylesheet" href="../css/error-login.css">
    </head>
    <body class="body-error">
        <div class="error-container">
            <div class="error-message">
                <i class="fas fa-user-times"></i>
                <h2>Cuenta no encontrada</h2>
                <p>El correo electrónico no está registrado en nuestro sistema.</p>
                <a href="../login.php" class="error-link">Volver a intentar</a>
            </div>
        </div>
    </body>
    </html>';
}
$stmt->close();
$conn->close();
?>