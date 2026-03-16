<?php
session_start();
require_once("includes/conexion.php");


if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$idUsuario = $_SESSION['id'];

$stmt = $conn->prepare("SELECT nombre, correo, rol, biografia, foto_perfil, fecha_registro FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();
$stmt->close();

$temasStmt = $conn->prepare("SELECT id, titulo, fecha FROM temas WHERE autor_id = ? ORDER BY fecha DESC");
$temasStmt->bind_param("i", $idUsuario);
$temasStmt->execute();
$temasResult = $temasStmt->get_result();

$compartidosStmt = $conn->prepare("
    SELECT t.id, t.titulo, t.fecha, u.nombre AS autor 
    FROM compartidos c
    JOIN temas t ON c.tema_id = t.id
    JOIN usuarios u ON t.autor_id = u.id
    WHERE c.usuario_id = ?
    ORDER BY c.fecha DESC
");
$compartidosStmt->bind_param("i", $idUsuario);
$compartidosStmt->execute();
$compartidosResult = $compartidosStmt->get_result();

$hilosQuery = $conn->prepare("SELECT COUNT(*) AS total_hilos FROM temas WHERE autor_id = ?");
$hilosQuery->bind_param("i", $idUsuario);
$hilosQuery->execute();
$hilosResult = $hilosQuery->get_result()->fetch_assoc();
$hilosQuery->close();

$respuestasQuery = $conn->prepare("SELECT COUNT(*) AS total_respuestas FROM respuestas WHERE autor_id = ?");
$respuestasQuery->bind_param("i", $idUsuario);
$respuestasQuery->execute();
$respuestasResult = $respuestasQuery->get_result()->fetch_assoc();
$respuestasQuery->close();


$likesQuery = $conn->prepare("
    SELECT COUNT(*) AS total_likes 
    FROM likes 
    WHERE tema_id IN (SELECT id FROM temas WHERE autor_id = ?)
");
$likesQuery->bind_param("i", $idUsuario);
$likesQuery->execute();
$likesResult = $likesQuery->get_result()->fetch_assoc();
$likesQuery->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil de <?php echo htmlspecialchars($usuario['nombre']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/perfil.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include("includes/header.php"); ?>

    <div class="profile-expanded">
        <div class="profile-top">
            <div class="profile-main">
                <img src="img/<?php echo htmlspecialchars($usuario['foto_perfil']); ?>" 
                     alt="Foto de perfil" 
                     class="profile-photo">
                
                <div class="profile-basic">
                    <h1><?php echo htmlspecialchars($usuario['nombre']); ?></h1>
                    <p class="role-badge"><?php echo htmlspecialchars($usuario['rol']); ?></p>
                    <p class="bio-text"><?php echo nl2br(htmlspecialchars($usuario['biografia'])); ?></p>
                </div>
            </div>
            
            <div class="profile-meta">
                <div class="meta-item">
                    <i class="fas fa-envelope"></i>
                    <span><?php echo htmlspecialchars($usuario['correo']); ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Miembro desde <?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></span>
                </div>
                <a href="editarPerfil.php" class="edit-btn">
                    <i class="fas fa-pencil-alt"></i> Editar perfil
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $hilosResult['total_hilos']; ?></div>
                <div class="stat-label">Hilos creados</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $respuestasResult['total_respuestas']; ?></div>
                <div class="stat-label">Respuestas</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $likesResult['total_likes']; ?></div>
                <div class="stat-label">Me gusta</div>
            </div>
        </div>

        <div class="content-columns">
            <div class="content-col">
                <h2 class="section-title">
                    <i class="fas fa-file-alt"></i> Temas creados
                </h2>
                
                <?php if ($temasResult->num_rows > 0): ?>
                    <div class="topic-container">
                        <?php while ($tema = $temasResult->fetch_assoc()): ?>
                            <div class="topic-card">
                                <h3>
                                    <a href="verTema.php?id=<?php echo $tema['id']; ?>">
                                        <?php echo htmlspecialchars($tema['titulo']); ?>
                                    </a>
                                </h3>
                                <div class="topic-date">
                                    <?php echo date('d M Y H:i', strtotime($tema['fecha'])); ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-message">
                        <i class="far fa-folder-open"></i>
                        <p>No has creado temas aún</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="content-col">
                <h2 class="section-title">
                    <i class="fas fa-share-alt"></i> Temas compartidos
                </h2>
                
                <?php if ($compartidosResult->num_rows > 0): ?>
                    <div class="topic-container">
                        <?php while ($comp = $compartidosResult->fetch_assoc()): ?>
                            <div class="topic-card">
                                <h3>
                                    <a href="verTema.php?id=<?php echo $comp['id']; ?>">
                                        <?php echo htmlspecialchars($comp['titulo']); ?>
                                    </a>
                                </h3>
                                <div class="topic-meta">
                                    <span><?php echo date('d M Y', strtotime($comp['fecha'])); ?></span>
                                    <span>| por <?php echo htmlspecialchars($comp['autor']); ?></span>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-message">
                        <i class="far fa-folder-open"></i>
                        <p>No hay temas compartidos</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-actions">
            <a href="menu.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Volver al menú principal
            </a>
        </div>
    </div>
    <script src="js/theme.js" defer></script>
</body>
</html>