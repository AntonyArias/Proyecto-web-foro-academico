<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
   
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foro Academico - Iniciar Sesión</title>
    <link rel="stylesheet" href="css/background.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body class = "body-autenticacion">
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-graduation-cap"></i> Foro Academico</h1>
            <h2>Iniciar sesión</h2>
        </div>
        <form action="procesar/validarLogin.php" method="POST" class="login-form">
            <div class="form-group">
                <label for="correo"><i class="fas fa-envelope"></i> Correo electrónico</label>
                <input type="email" id="correo" name="correo" placeholder="TUCORREO@UCR.AC.CR" required>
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

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember"> Recordar sesión
                </label>
                <a href="registro.php" class="forgot-password">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit" class="login-btn">
                <i class="fas fa-sign-in-alt"></i> Acceder
            </button>
        </form>

        <div class="login-footer">
            <p>¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a></p>
        </div>
    </div>
  <script src="js/contraseña.js" defer></script>
</body>
</html>