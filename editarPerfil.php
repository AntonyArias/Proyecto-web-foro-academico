<?php
session_start();
require_once("includes/conexion.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$idUsuario = $_SESSION['id'];

$stmt = $conn->prepare("SELECT nombre, correo, rol, biografia, foto_perfil FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $biografia = $_POST['biografia'];
    
    if ($_FILES['foto_perfil']['name'] != "") {
        $foto = $_FILES['foto_perfil']['name'];
        $ruta = "img/" . $foto;
        move_uploaded_file($_FILES['foto_perfil']['tmp_name'], $ruta);
    } else {
        $foto = $usuario['foto_perfil']; 
    }

    $updateStmt = $conn->prepare("UPDATE usuarios SET nombre = ?, correo = ?, biografia = ?, foto_perfil = ? WHERE id = ?");
    $updateStmt->bind_param("ssssi", $nombre, $correo, $biografia, $foto, $idUsuario);

    if ($updateStmt->execute()) {
        header("Location: perfil.php");
        exit();
    } else {
        echo "Error al actualizar el perfil.";
    }
    $updateStmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <?php include("includes/header.php"); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/perfil.css">
</head>
<body>
    <div class="edit-profile-container">
        <div class="edit-profile-header">
            <h1><i class="fas fa-user-edit"></i> Editar Perfil</h1>
            <a href="perfil.php" class="back-link"><i class="fas fa-arrow-left"></i> Volver al perfil</a>
        </div>

        <div class="edit-profile-content">
            <form action="editarPerfil.php" method="POST" enctype="multipart/form-data" class="profile-form">
                <div class="form-grid">
                    <div class="form-column photo-column">
                        <div class="photo-upload">
                            <div class="current-photo">
                                <img src="img/<?php echo htmlspecialchars($usuario['foto_perfil']); ?>" 
                                     alt="Foto actual" 
                                     class="profile-photo-preview">
                                <div class="photo-overlay">
                                    <i class="fas fa-camera"></i>
                                    <span>Cambiar foto</span>
                                </div>
                            </div>
                            <input type="file" id="foto_perfil" name="foto_perfil" class="file-input" accept="image/*">
                        </div>

                        <div class="form-group">
                            <label for="nombre"><i class="fas fa-user"></i> Nombre</label>
                            <input type="text" id="nombre" name="nombre" 
                                   value="<?php echo htmlspecialchars($usuario['nombre']); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="correo"><i class="fas fa-envelope"></i> Correo electrónico</label>
                            <input type="email" id="correo" name="correo" 
                                   value="<?php echo htmlspecialchars($usuario['correo']); ?>" 
                                   required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-shield-alt"></i> Rol</label>
                            <div class="role-display"><?php echo htmlspecialchars($usuario['rol']); ?></div>
                        </div>
                    </div>
                    <div class="form-column bio-column">
                        <div class="form-group">
                            <label for="biografia"><i class="fas fa-book-open"></i> Biografía</label>
                            <textarea id="biografia" name="biografia" rows="6"><?php echo htmlspecialchars($usuario['biografia']); ?></textarea>
                            <div class="char-counter"><span id="bio-counter">0</span>/500 caracteres</div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="save-btn">
                                <i class="fas fa-save"></i> Guardar cambios
                            </button>
                            <button type="reset" class="cancel-btn">
                                <i class="fas fa-undo"></i> Restablecer
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script src="js/theme.js" defer></script>
    <script src="js/archivo.js" defer></script>
</body>
</html>