<?php
require_once("../includes/conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);
$rol = $_POST['rol'];
$biografia = $_POST['biografia'];

$nombreFoto = uniqid() . "_" . basename($_FILES["foto_perfil"]["name"]);
$rutaDestino = "../img/" . $nombreFoto;

echo '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="../css/background.css">
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="../css/procesarRegistro.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class = "body-registro">
    <div class="confirmation-container">
        <div class="confirmation-message">';

if (move_uploaded_file($_FILES["foto_perfil"]["tmp_name"], $rutaDestino)) {
    // Validar si correo ya existe
    $verificar = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $verificar->bind_param("s", $correo);
    $verificar->execute();
    $verificar->store_result();

    if ($verificar->num_rows > 0) {
        echo '<i class="fas fa-exclamation-circle"></i>
              <h2>Error en el registro</h2>
              <p>El correo electrónico ya está registrado en nuestro sistema.</p>
              <a href="../registro.php" class="confirmation-link">Volver al registro</a>';
    } else {
        // Insertar usuario
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, clave, rol, biografia, foto_perfil) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nombre, $correo, $clave, $rol, $biografia, $nombreFoto);

        if ($stmt->execute()) {
            echo '<i class="fas fa-check-circle"></i>
                  <h2>¡Registro exitoso!</h2>
                  <p>Tu cuenta ha sido creada correctamente. Ahora puedes iniciar sesión.</p>
                  <a href="../login.php" class="confirmation-link">Iniciar sesión</a>';
        } else {
            echo '<i class="fas fa-exclamation-circle"></i>
                  <h2>Error en el registro</h2>
                  <p>Ocurrió un error al registrar tu cuenta: ' . $stmt->error . '</p>
                  <a href="../registro.php" class="confirmation-link">Volver al registro</a>';
        }
        $stmt->close();
    }
    $verificar->close();
} else {
    echo '<i class="fas fa-exclamation-circle"></i>
          <h2>Error en la imagen</h2>
          <p>Ocurrió un error al subir tu imagen de perfil.</p>
          <a href="../registro.php" class="confirmation-link">Volver al registro</a>';
}

echo '</div>
    </div>
</body>
</html>';

$conn->close();
?>