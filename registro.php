<?php include("includes/conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foro Educativo - Registro</title>
    <link rel="stylesheet" href="css/background.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/login.css"> 
</head>
<body class="body-autenticacion">
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-graduation-cap"></i> Foro Educativo</h1>
            <h2>Crear cuenta</h2>
        </div>

        <form action="procesar/procesarRegistro.php" method="POST" enctype="multipart/form-data" class="login-form">
            <div class="form-group">
                <label for="nombre"><i class="fas fa-user"></i> Nombre completo</label>
                <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>
            </div>

            <div class="form-group">
                <label for="correo"><i class="fas fa-envelope"></i> Correo electrónico</label>
                <input type="email" id="correo" name="correo" placeholder="tucorreo@ucr.ac.cr" required>
            </div>

            <div class="form-group">
                <label for="clave"><i class="fas fa-lock"></i> Contraseña</label>
                <div class="password-input">
                    <input type="password" id="clave" name="clave" placeholder="••••••••" required>
                    <button type="button" class="toggle-password" aria-label="Mostrar contraseña">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="rol"><i class="fas fa-user-tag"></i> Rol</label>
                <select id="rol" name="rol" class="form-select" required>
                    <option value="" disabled selected>Selecciona tu rol</option>
                    <option value="estudiante">Estudiante</option>
                    <option value="docente">Docente</option>
                    <option value="invitado">Invitado</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label for="biografia"><i class="fas fa-book-open"></i> Biografía</label>
                <textarea id="biografia" name="biografia" rows="4" placeholder="Cuéntanos sobre ti..." required></textarea>
            </div>

            <div class="form-group">
                <label for="foto_perfil"><i class="fas fa-camera"></i> Foto de perfil</label>
                <div class="file-input-container">
                    <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*" required>
                    <label for="foto_perfil" class="file-input-label">Seleccionar archivo</label>
                </div>
            </div>

            <button type="submit" class="login-btn">
                <i class="fas fa-user-plus"></i> Registrarse
            </button>
        </form>

        <div class="login-footer">
            <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </div>
    </div>

    <script src="js/theme.js" defer></script>
    <script src="js/contraseña.js" defer></script>
    <script src="js/archivo.js" defer></script>
</body>
</html>