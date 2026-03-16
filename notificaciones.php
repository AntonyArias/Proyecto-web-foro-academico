<?php
session_start();
require_once("includes/conexion.php");

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$conn->begin_transaction();
try {
    $update_stmt = $conn->prepare("UPDATE notificaciones SET vista = 1 
                                 WHERE usuario_id = ? AND vista = 0");
    $update_stmt->bind_param("i", $_SESSION['id']);
    $update_stmt->execute();
    $update_stmt->close();
    
    $conn->commit();
} catch (Exception $e) {
    $conn->rollback();
    error_log("Error actualizando notificaciones: " . $e->getMessage());
}

$notificaciones = [];
try {
    $stmt = $conn->prepare("
        SELECT n.*, 
               COALESCE(t.titulo, r.contenido) AS contenido_origen,
               COALESCE(t.id, r.tema_id) AS tema_id
        FROM notificaciones n
        LEFT JOIN temas t ON n.origen_tipo = 'tema' AND t.id = n.origen_id
        LEFT JOIN respuestas r ON n.origen_tipo = 'respuesta' AND r.id = n.origen_id
        WHERE n.usuario_id = ?
        ORDER BY n.fecha DESC
        LIMIT 50
    ");
    $stmt->bind_param("i", $_SESSION['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $notificaciones[] = $row;
    }
    $stmt->close();
    
} catch (Exception $e) {
    error_log("Error obteniendo notificaciones: " . $e->getMessage());
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tus Notificaciones</title>
    <link rel="stylesheet" href="css/background.css">
    <link rel="stylesheet" href="css/notificaciones.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php include("includes/header.php"); ?>
    <script src="js/theme.js" defer></script>
</head>
<body>
    <div class="container">
        <div class="header-notificaciones">
            <a href="menu.php" class="btn-regresar">
                <i class="fas fa-arrow-left"></i> Regresar
            </a>
            <h1><i class="fas fa-bell"></i> Notificaciones</h1>
        </div>
        
        <?php if (!empty($notificaciones)): ?>
            <div class="notificaciones-list">
                <?php foreach ($notificaciones as $notif): ?>
                    <div class="notificacion <?= $notif['vista'] ? 'vista' : 'no-vista' ?>">
                        <div class="notificacion-icon">
                            <?php if ($notif['tipo'] == 'mencion'): ?>
                                <i class="fas fa-at"></i>
                            <?php elseif ($notif['tipo'] == 'like'): ?>
                                <i class="fas fa-heart"></i>
                            <?php else: ?>
                                <i class="fas fa-reply"></i>
                            <?php endif; ?>
                        </div>
                        <div class="notificacion-content">
                            <p><?= htmlspecialchars($notif['mensaje']) ?></p>
                            <small><?= date('d M Y H:i', strtotime($notif['fecha'])) ?></small>
                            <?php if ($notif['tema_id']): ?>
                                <a href="verTema.php?id=<?= $notif['tema_id'] ?>" class="btn-ver">
                                    Ver <?= $notif['origen_tipo'] === 'tema' ? 'tema' : 'comentario' ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="far fa-bell-slash"></i>
                <p>No tienes notificaciones</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>