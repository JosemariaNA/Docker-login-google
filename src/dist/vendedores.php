<?php
require 'conexionpdo.php';
$stmt = $pdo->query("SELECT * FROM vendedores");
$vendedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="p-6 bg-white rounded-lg shadow-lg mt-4 mx-6">
  <h2 class="text-xl font-semibold mb-4 text-gray-800">Lista de Vendedores</h2>
  <table class="table table-bordered table-striped">
    <thead class="bg-gray-700 text-white">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Teléfono</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($vendedores as $v): ?>
      <tr>
        <td><?= htmlspecialchars($v['id']) ?></td>
        <td><?= htmlspecialchars($v['nombre']) ?></td>
        <td><?= htmlspecialchars($v['correo']) ?></td>
        <td><?= htmlspecialchars($v['telefono']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
