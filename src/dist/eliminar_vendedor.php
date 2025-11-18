<?php
session_start();

// Incluir el archivo de conexión
require_once 'conexionpdo.php';

// Verificar que se recibió el ID
if(isset($_POST['id'])) {
    $id = $_POST['id'];
    
    try {
        // Preparar la consulta para eliminar
        $stmt = $pdo->prepare("DELETE FROM vendedores WHERE ID = ?");
        $stmt->execute([$id]);
        
        // Mensaje de éxito
        $_SESSION['mensaje'] = "Vendedor eliminado correctamente";
        $_SESSION['tipo_mensaje'] = "success";
        
    } catch(PDOException $e) {
        // Mensaje de error
        $_SESSION['mensaje'] = "Error al eliminar: " . $e->getMessage();
        $_SESSION['tipo_mensaje'] = "error";
    }
}

// Redirigir a index2.php
header("Location: index2.php");
exit();
?>