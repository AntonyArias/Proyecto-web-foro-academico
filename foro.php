<?php
session_start();
require_once("includes/conexion.php");

$resultado = $conn->query("
    SELECT t.id, t.titulo, t.area, t.fecha, u.nombre, u.foto_perfil,
           (SELECT COUNT(*) FROM likes WHERE tema_id = t.id) AS total_likes,
           (SELECT COUNT(*) FROM respuestas WHERE tema_id = t.id) AS total_comentarios
    FROM temas t
    JOIN usuarios u ON t.autor_id = u.id
    ORDER BY t.fecha DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <?php include("includes/header.php"); ?>
    <title>Foro Académico</title>
    <link rel="stylesheet" href="css/background.css">
    <link rel="stylesheet" href="css/foro.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class = "body-foro">
    <h2>Temas del Foro</h2>
    <a href="menu.php" class="btn-volver"><i class="fas fa-arrow-left"></i> Volver al menú</a>

    <?php while ($fila = $resultado->fetch_assoc()): ?>
        <div class="tema-container">
            <h3 class="tema-titulo"><a href="verTema.php?id=<?php echo $fila['id']; ?>"><?php echo htmlspecialchars($fila['titulo']); ?></a></h3>
            
            <div class="tema-meta">
                <div class="tema-autor">
                    <?php
                    // Construir ruta segura con validación (igual que en menu.php)
                    $ruta_imagen = 'img/' . htmlspecialchars($fila['foto_perfil']);
                    $imagen_final = (file_exists($ruta_imagen) && !empty($fila['foto_perfil'])) ? $ruta_imagen : 'img/default-avatar.jpg';
                    ?>
                    <img src="<?php echo $imagen_final; ?>" alt="Foto de perfil" class="foto-perfil">
                    <span><?php echo $fila['nombre']; ?></span>
                </div>
                <br>
                
                <div class="tema-area">
                    <i class="fas fa-tag"></i> <?php echo $fila['area']; ?>
                </div>
                <div class="tema-fecha">
                    <i class="far fa-calendar-alt"></i> <?php echo $fila['fecha']; ?>
                </div>
            </div>
            
            <div class="tema-stats">
                <div class="tema-stat">
                    <i class="fas fa-thumbs-up"></i> <?php echo $fila['total_likes']; ?> Likes
                </div>
                <div class="tema-stat">
                    <i class="fas fa-comments"></i> <?php echo $fila['total_comentarios']; ?> Comentarios
                </div>
            </div>
        </div>
    <?php endwhile; ?>
  <script src="js/theme.js" defer></script>
</body>
</html>