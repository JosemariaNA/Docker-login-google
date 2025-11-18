<?php
  session_start();
  require_once 'conexionpdo.php';

  try {
      $stmt = $pdo->query("SELECT * FROM vendedores ORDER BY ID DESC");
      $vendedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch(PDOException $e) {
      die("Error en la consulta: " . $e->getMessage());
  }
?>
<!doctype html>
<html lang="es">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE v4 | Dashboard v2 - Tablas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <link rel="preload" href="./css/adminlte.css" as="style" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="./css/adminlte.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    <style>
      /* 💠 Estilos personalizados para la tabla */
      .table-custom {
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      }
      .table thead th {
        background-color: #1d1d1dff !important; /* azul Bootstrap */
        color: white;
        text-align: center;
        vertical-align: middle;
      }
      .table tbody td {
        vertical-align: middle;
      }
      .btn-sm i {
        font-size: 1rem;
      }
      .dataTables_wrapper .dataTables_filter input {
        border-radius: 8px;
        padding: 4px 10px;
      }
    </style>
  </head>

  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">
      <!-- Navbar -->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Home</a></li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="../imagenes/foto.jpg" class="user-image rounded-circle shadow" alt="User Image"/>
                <span class="d-none d-md-inline">Bienvenido, <?php echo $_SESSION["username"]; ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img src="../imagenes/foto.jpg" class="rounded-circle shadow" alt="User Image"/>
                  <p><?php echo $_SESSION["username"]; ?><small>Member since Nov. 2023</small></p>
                </li>
                <li class="user-footer">
                  <a href="#" class="btn btn-default btn-flat">Profile</a>
                  <a href="#" class="btn btn-default btn-flat float-end">Sign out</a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>

      <!-- Sidebar -->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="./index.php" class="brand-link">
            <img
              src="./assets/img/AdminLTELogo.png"
              alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow"
            />
            <span class="brand-text fw-light"> Panel de Control </span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
            >
              <li class="nav-item menu-open">
                <a href="#" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Dashboard
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="./index.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Inicio</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./index2.php" class="nav-link active">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Vendedores Bootstrap</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./index3.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Vendedores Tailwind</p>
                    </a>
                  </li>
                  <li>
                    <a href="./tcpdf/index.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Cliente</p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </nav>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <h3 class="mb-3">Tabla de Vendedores</h3>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            <div class="card table-custom">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0">📋 Lista de Vendedores</h3>
    <div class="ms-auto">
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAgregar">
        <i class="bi bi-plus-circle"></i> Agregar Vendedor
      </button>
    </div>
  </div>

  <div class="card-body">
    <table id="tabla-vendedores" class="table table-bordered table-striped table-hover align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Dirección</th>
          <th>Fecha Venta</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($vendedores as $vendedor): ?>
        <tr>
          <td class="text-center"><?php echo htmlspecialchars($vendedor['ID']); ?></td>
          <td><?php echo htmlspecialchars($vendedor['Nombre']); ?></td>
          <td><?php echo htmlspecialchars($vendedor['Direccion']); ?></td>
          <td><?php echo htmlspecialchars($vendedor['FechaVenta']); ?></td>
          <td class="text-center">
            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#ver<?php echo $vendedor['ID']; ?>" title="Ver"><i class="bi bi-eye"></i></button>
            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editar<?php echo $vendedor['ID']; ?>" title="Editar"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#eliminar<?php echo $vendedor['ID']; ?>" title="Eliminar"><i class="bi bi-trash"></i></button>
          </td>
        </tr>

        <!-- Modal Ver -->
        <div class="modal fade" id="ver<?php echo $vendedor['ID']; ?>" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Detalles del Vendedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <p><strong>ID:</strong> <?php echo $vendedor['ID']; ?></p>
                <p><strong>Nombre:</strong> <?php echo $vendedor['Nombre']; ?></p>
                <p><strong>Dirección:</strong> <?php echo $vendedor['Direccion']; ?></p>
                <p><strong>Fecha de Venta:</strong> <?php echo $vendedor['FechaVenta']; ?></p>
              </div>
              <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Editar -->
        <div class="modal fade" id="editar<?php echo $vendedor['ID']; ?>" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">Editar Vendedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form method="POST" action="editar_vendedor.php">
                <div class="modal-body">
                  <input type="hidden" name="id" value="<?php echo $vendedor['ID']; ?>">
                  <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="<?php echo $vendedor['Nombre']; ?>" required>
                  </div>
                  <div class="mb-3">
                    <label>Dirección</label>
                    <input type="text" name="direccion" class="form-control" value="<?php echo $vendedor['Direccion']; ?>" required>
                  </div>
                  <div class="mb-3">
                    <label>Fecha de Venta</label>
                    <input type="date" name="fecha_venta" class="form-control" value="<?php echo $vendedor['FechaVenta']; ?>" required>
                  </div>
                </div>
                <div class="modal-footer">
                  <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                  <button class="btn btn-success" type="submit">Guardar Cambios</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Modal Eliminar -->
        <div class="modal fade" id="eliminar<?php echo $vendedor['ID']; ?>" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Eliminar Vendedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <form method="POST" action="eliminar_vendedor.php">
                <div class="modal-body">
                  <input type="hidden" name="id" value="<?php echo $vendedor['ID']; ?>">
                  <p>¿Seguro que deseas eliminar a <strong><?php echo $vendedor['Nombre']; ?></strong>?</p>
                </div>
                <div class="modal-footer">
                  <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                  <button class="btn btn-danger" type="submit">Eliminar</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Agregar -->
<div class="modal fade" id="modalAgregar" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Agregar Nuevo Vendedor</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" action="agregar_vendedor.php">
        <div class="modal-body">
          <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Dirección</label>
            <input type="text" name="direccion" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Fecha de Venta</label>
            <input type="date" name="fecha_venta" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button class="btn btn-primary" type="submit">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

          </div>
        </div>
      </main>

      <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <strong>Copyright &copy; 2014-2025 <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.</strong> All rights reserved.
      </footer>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>
    <script src="./js/adminlte.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
      $(document).ready(function() {
        $('#tabla-vendedores').DataTable({
          language: { url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json" },
          responsive: true,
          lengthChange: true,
          autoWidth: false,
          order: [[0, 'desc']],
          pageLength: 10
        });
      });
    </script>
  </body>
</html>
