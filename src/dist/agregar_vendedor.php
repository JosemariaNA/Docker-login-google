<?php
require_once 'conexionpdo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $fecha_venta = $_POST['fecha_venta'];

    try {
        $stmt = $pdo->prepare("INSERT INTO vendedores (Nombre, Direccion, FechaVenta) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $direccion, $fecha_venta]);

        // 🔁 Redirigir automáticamente a index2.php después de agregar
        header("Location: index2.php");
        exit();
    } catch (PDOException $e) {
        // Si hay error, mostrar mensaje sin interrumpir el flujo
        echo "❌ Error: " . $e->getMessage();
    }
}
?>
