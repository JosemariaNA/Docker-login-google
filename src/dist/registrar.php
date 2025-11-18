<?php
require 'conexionpdo.php';

$registro_exitoso = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["username"])) {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    if ($stmt->execute([$username, $password])) {
        $registro_exitoso = true;
    } else {
        echo "Error al registrar usuario.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <style>
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('../imagenes/nasa_wallpaper.jpg') center/cover no-repeat;
            font-family: 'Poppins', sans-serif;
        }
        form {
            width: 400px;
            background: rgba(255, 255, 255, 0.13);
            border-radius: 10px;
            padding: 50px 35px;
            box-shadow: 0 0 40px rgba(8,7,16,0.6);
        }
        form h3 { color: #fff; text-align: center; font-size: 28px; }
        label { color: #fff; display: block; margin-top: 20px; }
        input { width: 100%; padding: 10px; border-radius: 4px; margin-top: 8px; border: none; }
        button { margin-top: 30px; width: 100%; padding: 12px; border: none; background: white; font-weight: 600; cursor: pointer; }
        .login-link { text-align: center; color: #fff; margin-top: 10px; }
        .google-btn { margin-top: 20px; display: flex; justify-content: center; }
    </style>
</head>
<body>
    <form method="POST">
        <h3>Registro</h3>

        <label>Usuario</label>
        <input type="text" name="username" placeholder="Nombre de Usuario" required>

        <label>Contraseña</label>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Registrar</button>

        <!-- Botón de registro con Google -->
        <div class="google-btn">
            <div id="g_id_onload"
                data-client_id="1056854769859-ib77s76204r5nkb3a958mpif14m8fp1i.apps.googleusercontent.com"
                data-context="signup"
                data-ux_mode="popup"
                data-login_uri="http://localhost:8080/dist/google_callback.php"
                data-auto_prompt="false">
            </div>

            <div class="g_id_signin"
                data-type="standard"
                data-shape="rectangular"
                data-theme="filled_blue"
                data-text="signup_with"
                data-size="large"
                data-logo_alignment="left">
            </div>
        </div>

        <p class="login-link">¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a></p>
    </form>

    <?php if ($registro_exitoso): ?>
        <script>
            alert("✅ ¡Registrado exitosamente!");
            window.location.href = "login.php";
        </script>
    <?php endif; ?>
</body>
</html>
