<?php
require_once 'conexionpdo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $fecha_venta = $_POST['fecha_venta'];

    try {
        $stmt = $pdo->prepare("UPDATE vendedores SET Nombre = ?, Direccion = ?, FechaVenta = ? WHERE ID = ?");
        $stmt->execute([$nombre, $direccion, $fecha_venta, $id]);

        // Redirigir a index2.php después de editar
        header("Location: index2.php");
        exit();
    } catch (PDOException $e) {
        echo "❌ Error al editar: " . $e->getMessage();
    }
}
?>
