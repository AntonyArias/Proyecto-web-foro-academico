<?php
session_start();
require_once("includes/conexion.php"); 

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("SELECT foto_perfil FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();

$_SESSION['foto_perfil'] = $usuario['foto_perfil'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Académico | <?php echo htmlspecialchars($_SESSION['nombre']); ?></title>
    <link rel="stylesheet" href="css/background.css">
    <link rel="stylesheet" href="css/global.css">
    <link rel="stylesheet" href="css/menu.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="body-menu">
    <div class="dashboard-container">
        <div class="profile-corner">
            <div class="notification-wrapper">
                <?php
                $num_notificaciones = $conn->query("SELECT COUNT(*) FROM notificaciones 
                                                  WHERE usuario_id = {$_SESSION['id']} AND vista = 0")->fetch_row()[0];
                ?>
                <a href="notificaciones.php" class="notificacion-badge">
                    <i class="fas fa-bell"></i>
                    <?php if ($num_notificaciones > 0): ?>
                        <span class="notificacion-contador"><?php echo $num_notificaciones; ?></span>
                    <?php endif; ?>
                </a>
            </div>
            <button id="themeToggle" class="theme-toggle-btn">
                <i class="fas fa-moon"></i>
            </button>
            <a href="perfil.php" class="profile-link">
                <img src="<?php 
                    $ruta_imagen = 'img/' . htmlspecialchars($usuario['foto_perfil']);
                    echo (file_exists($ruta_imagen) && !empty($usuario['foto_perfil'])) ? $ruta_imagen : 'img/default-avatar.jpg';
                ?>" alt="Foto de perfil" class="profile-avatar">
                <span><?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
            </a>
            <a href="procesar/logout.php" class="logout-button">Salir</a>
        </div>

        <main class="dashboard-content">
            <h1>Bienvenido al <span class="highlight">Foro Académico</span></h1>
            
            <section class="quick-actions">
                <div class="action-grid">
                    <a href="foro.php" class="action-card">
                        <div class="action-icon"><i class="fas fa-comments"></i></div>
                        <h3>Explorar Foro</h3>
                        <p>Participa en discusiones</p>
                    </a>
                    
                    <a href="nuevoTema.php" class="action-card">
                        <div class="action-icon"><i class="fas fa-pen"></i></div>
                        <h3>Crear Tema</h3>
                        <p>Comparte tus ideas</p>
                    </a>

                   
                    </a>
                </div>
            </section>
        </main>
    </div>
 <script src="js/theme.js" defer></script>
</body>
</html>