<?php
session_start();
require 'conexionpdo.php';

// 👉 Reemplaza por tu Client ID de Google
$CLIENT_ID = "1056854769859-ib77s76204r5nkb3a958mpif14m8fp1i.apps.googleusercontent.com";

// Verificar que se haya recibido el token del cliente
if (!isset($_POST['credential'])) {
    echo "Error: No se recibió la credencial de Google.";
    exit;
}

$id_token = $_POST['credential'];

// Verificar el token con los servidores de Google
$verify_url = "https://oauth2.googleapis.com/tokeninfo?id_token=" . $id_token;
$response = file_get_contents($verify_url);
$payload = json_decode($response, true);

// Validar que la respuesta sea correcta
if (!isset($payload['aud']) || $payload['aud'] !== $CLIENT_ID) {
    echo "Error: Token no válido o CLIENT_ID incorrecto.";
    exit;
}

// Extraer información básica del usuario de Google
$google_email = $payload["email"];
$google_name  = $payload["name"];
$google_id    = $payload["sub"];

// Buscar si el usuario ya existe en la base de datos
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$google_email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Si no existe, se registra automáticamente
if (!$user) {
    // Generamos una contraseña aleatoria (por si el usuario luego quiere usar login manual)
    $random_pass = password_hash(bin2hex(random_bytes(8)), PASSWORD_BCRYPT);

    // Registrar nuevo usuario
    $insert = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $insert->execute([$google_name, $google_email, $random_pass]);

    // Obtener el nuevo usuario recién creado
    $stmt->execute([$google_email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Crear la sesión igual que en login.php
$_SESSION["user_id"] = $user["id"];
$_SESSION["username"] = $user["username"];
$_SESSION["user_email"] = $user["email"];

// Redirigir al inicio
header("Location: index.php");
exit;
?>
