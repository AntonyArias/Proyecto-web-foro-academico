<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <?php include("includes/header.php"); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar Tema</title>
    <script src="js/menciones.js"></script>
    <link rel="stylesheet" href="css/background.css">
    <link rel="stylesheet" href="css/nuevoTema.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="body-nuevo-tema">
    <div class="form-container">
        <h2>Crear nuevo tema</h2>
        <form action="procesar/crearTema.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" placeholder="Escribe un título descriptivo" required>
            </div>

            <div class="form-group">
                <label for="area">Área:</label>
                <input type="text" id="area" name="area" placeholder="Ej: Programación, Cálculo, etc." required>
            </div>

            <div class="form-group">
                <label for="contenido">Contenido:</label>
                <textarea id="contenido" name="contenido" placeholder="Hola a todos..." required></textarea>
            </div>

            <div class="form-group">
                <label>Archivos adjuntos (opcional, máximo 5):</label>
                <div class="file-input-container">
                    <label for="archivo" class="file-input-label">
                        <i class="fas fa-paperclip"></i>
                        <span>Seleccionar archivos</span>
                    </label>
                    <input type="file" id="archivo" name="archivo[]" multiple style="display: none;" accept=".pdf,.jpg,.jpeg,.png,.gif,.mp4,.webm">
                    <div class="file-name" id="fileName"></div>
                </div>
            </div>

            <div class="form-actions">
                <a href="menu.php" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i>
                    Regresar
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i>
                    Publicar
                </button>
            </div>
        </form>
    </div>

    <script src="js/theme.js" defer></script>
    <script src="js/nuevoTema.js" defer></script>
</body>
</html>