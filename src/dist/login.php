<?php
require 'conexionpdo.php';
session_start();

// LOGIN NORMAL (usuario y contraseña)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Usuario o contraseña incorrectos.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <style>
      *{padding:0;margin:0;box-sizing:border-box;}
      body{
          min-height:100vh;
          display:flex;
          justify-content:center;
          align-items:center;
          background-image:url('../imagenes/nasa_wallpaper.jpg');
          background-size:cover;
          font-family:'Poppins',sans-serif;
      }
      form{
          width:400px;
          background-color:rgba(255,255,255,0.13);
          border-radius:10px;
          backdrop-filter:blur(10px);
          border:2px solid rgba(255,255,255,0.1);
          box-shadow:0 0 40px rgba(8,7,16,0.6);
          padding:50px 35px;
          z-index:2;
      }
      form *{color:#fff;outline:none;border:none;}
      form h3{text-align:center;font-size:32px;font-weight:500;}
      label{display:block;margin-top:30px;font-size:16px;}
      input{
          width:100%;height:50px;background-color:rgba(255,255,255,0.07);
          border-radius:3px;padding:0 10px;margin-top:8px;font-size:14px;color:#fff;
      }
      button{
          margin-top:40px;width:100%;background:#fff;color:#000;
          padding:15px 0;font-size:18px;font-weight:600;border-radius:5px;
          cursor:pointer;transition:background 0.3s;
      }
      button:hover{background:#eaeaea;}
      .overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.4);z-index:0;}
      .register-link{text-align:center;font-size:14px;color:#ffffffcc;margin-top:12px;}
      .register-link a{color:#fff;font-weight:600;text-decoration:none;}
      .register-link a:hover{color:#00bcd4;}
      .google-btn{margin-top:25px;display:flex;justify-content:center;}
    </style>
</head>
<body>
    <div class="overlay"></div>
    <form method="POST">
        <h3>Iniciar Sesión</h3>

        <label for="username">Usuario</label>
        <input type="text" name="username" placeholder="Nombre de Usuario" required>

        <label for="password">Contraseña</label>
        <input type="password" name="password" placeholder="Contraseña" required>

        <p class="register-link">¿No tienes una cuenta? <a href="registrar.php">Regístrate</a></p>

        <button type="submit">Iniciar Sesión</button>

        <!-- ======= Inicio de sesión con Google ======= -->
        <div class="google-btn">
            <div id="g_id_onload"
                data-client_id="1056854769859-ib77s76204r5nkb3a958mpif14m8fp1i.apps.googleusercontent.com"
                data-context="signin"
                data-ux_mode="redirect"
                data-login_uri="http://localhost:8080/dist/google-callback.php"
                data-auto_prompt="false">
            </div>

            <div class="g_id_signin"
                data-type="standard"
                data-shape="rectangular"
                data-theme="filled_blue"
                data-text="signin_with"
                data-size="large"
                data-logo_alignment="left">
            </div>
        </div>
        <!-- ========================================== -->
    </form>
</body>
</html>
