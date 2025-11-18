<?php
session_start();
if (!isset($_SESSION["username"])) {
  header("Location: ../login.php");
  exit();
}

include_once 'database.php';
include_once 'Cliente.php';

$database = new Database();
$db = $database->getConnection();
$cliente = new Cliente($db);

$stmt = $cliente->leer();
$num = $stmt->rowCount();
$total_clientes = $cliente->contar();
?>

<!doctype html>
<html lang="es">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Panel de Control | Clientes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <link rel="preload" href="../css/adminlte.css" as="style" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/adminlte.css" />
    <style>
        .header-crud {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            margin-bottom: 30px;
            border-radius: 8px;
        }
        .btn-pdf {
            background: #dc3545;
            color: white;
            border: none;
        }
        .btn-pdf:hover {
            background: #c82333;
            color: white;
        }
        .table-actions .btn {
            margin: 2px;
            padding: 5px 10px;
        }
    </style>
  </head>

  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">

      <!-- HEADER -->
      <nav class="app-header navbar navbar-expand bg-body shadow-sm">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block"><a href="../index.php" class="nav-link">Inicio</a></li>
            <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Soporte</a></li>
          </ul>

          <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="../../imagenes/foto.jpg" class="user-image rounded-circle shadow" alt="User Image" />
                <span class="d-none d-md-inline"><?php echo $_SESSION["username"]; ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img src="../../imagenes/foto.jpg" class="rounded-circle shadow" alt="User Image" />
                  <p>
                    <?php echo $_SESSION["username"]; ?><br>
                    <small>Administrador</small>
                  </p>
                </li>
                <li class="user-footer">
                  <a href="../perfil.php" class="btn btn-default btn-flat">Perfil</a>
                  <a href="../logout.php" class="btn btn-default btn-flat float-end">Cerrar sesión</a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>

      <!-- Sidebar -->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="../index.php" class="brand-link">
            <img
              src="../assets/img/AdminLTELogo.png"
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
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Dashboard
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="../index.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Inicio</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="../index2.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Vendedores Bootstrap</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="../index3.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Vendedores Tailwind</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./index.php" class="nav-link active">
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

      <!-- CONTENIDO PRINCIPAL -->
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6"><h3 class="mb-0">Gestión de Clientes</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="../index.php">Inicio</a></li>
                  <li class="breadcrumb-item active">Clientes</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            
            <!-- Header CRUD -->
            <div class="header-crud">
              <h1 class="text-center mb-2"><i class="fas fa-users me-2"></i>Gestión de Clientes</h1>
              <p class="text-center mb-0">Sistema CRUD completo con generación de PDF</p>
            </div>

            <!-- Botones de Acción -->
            <div class="row mb-4">
              <div class="col-md-6">
                <a href="crear.php" class="btn btn-primary">
                  <i class="fas fa-plus-circle me-1"></i>Nuevo Cliente
                </a>
                <a href="generar_pdf.php" class="btn btn-pdf" target="_blank">
                  <i class="fas fa-file-pdf me-1"></i>Generar PDF
                </a>
              </div>
              <div class="col-md-6 text-end">
                <span class="badge bg-secondary fs-6">
                  <i class="fas fa-chart-bar me-1"></i>
                  Total: <?php echo $total_clientes; ?> clientes
                </span>
              </div>
            </div>

            <!-- Tabla de Clientes -->
            <div class="card">
              <div class="card-header">
                <h5 class="card-title mb-0">
                  <i class="fas fa-list me-2"></i>Lista de Clientes
                </h5>
              </div>
              <div class="card-body">
                <?php if($num > 0): ?>
                <div class="table-responsive">
                  <table class="table table-striped table-hover">
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Dirección</th>
                        <th>Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                      <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($row['direccion']); ?></td>
                        <td class="table-actions">
                          <a href="generar_pdf_individual.php?id=<?php echo $row['id']; ?>" 
                             class="btn btn-warning btn-sm" 
                             target="_blank"
                             title="Generar PDF">
                            <i class="fas fa-file-pdf"></i>
                          </a>
                          <a href="editar.php?id=<?php echo $row['id']; ?>" 
                             class="btn btn-primary btn-sm"
                             title="Editar">
                            <i class="fas fa-edit"></i>
                          </a>
                          <a href="eliminar.php?id=<?php echo $row['id']; ?>" 
                             class="btn btn-danger btn-sm"
                             onclick="return confirm('¿Estás seguro de eliminar este cliente?')"
                             title="Eliminar">
                            <i class="fas fa-trash"></i>
                          </a>
                        </td>
                      </tr>
                      <?php endwhile; ?>
                    </tbody>
                  </table>
                </div>
                <?php else: ?>
                <div class="alert alert-warning text-center">
                  <i class="fas fa-exclamation-triangle me-2"></i>No hay clientes registrados.
                </div>
                <?php endif; ?>
              </div>
            </div>

          </div>
        </div>
      </main>

      <!-- FOOTER -->
      <footer class="app-footer text-center">
        <strong>© 2025 <a href="#">Tu Empresa</a>.</strong> Todos los derechos reservados.
      </footer>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/adminlte.js"></script>
  </body>
</html>