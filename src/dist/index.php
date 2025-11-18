<?php
session_start();
if (!isset($_SESSION["username"])) {
  header("Location: login.php");
  exit();
}
?>

<!doctype html>
<html lang="es">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Panel de Control | Inicio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <link rel="preload" href="./css/adminlte.css" as="style" />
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
    <link rel="stylesheet" href="./css/adminlte.css" />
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
            <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Inicio</a></li>
            <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Soporte</a></li>
          </ul>

          <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="../imagenes/foto.jpg" class="user-image rounded-circle shadow" alt="User Image" />
                <span class="d-none d-md-inline"><?php echo $_SESSION["username"]; ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img src="../imagenes/foto.jpg" class="rounded-circle shadow" alt="User Image" />
                  <p>
                    <?php echo $_SESSION["username"]; ?><br>
                    <small>Administrador</small>
                  </p>
                </li>
                <li class="user-footer">
                  <a href="perfil.php" class="btn btn-default btn-flat">Perfil</a>
                  <a href="logout.php" class="btn btn-default btn-flat float-end">Cerrar sesión</a>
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

      <!-- CONTENIDO PRINCIPAL -->
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6"><h3 class="mb-0">Bienvenido al Panel de Control</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                  <li class="breadcrumb-item active">Dashboard</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            <div class="row g-4">

              <!-- Tarjeta 1 -->
              <div class="col-md-4">
                <div class="card text-center border-0 shadow-sm rounded-4">
                  <div class="card-body">
                    <i class="bi bi-people display-4 text-primary"></i>
                    <h5 class="card-title mt-3">Vendedores</h5>
                    <p class="card-text">Gestiona los datos de todos los vendedores registrados.</p>
                    <a href="index2.php" class="btn btn-primary btn-sm">Ver módulo</a>
                  </div>
                </div>
              </div>

              <!-- Tarjeta 2 -->
              <div class="col-md-4">
                <div class="card text-center border-0 shadow-sm rounded-4">
                  <div class="card-body">
                    <i class="bi bi-box-seam display-4 text-success"></i>
                    <h5 class="card-title mt-3">Productos</h5>
                    <p class="card-text">Controla el inventario, precios y disponibilidad.</p>
                    <a href="#" class="btn btn-success btn-sm">Ver módulo</a>
                  </div>
                </div>
              </div>

              <!-- Tarjeta 3 -->
              <div class="col-md-4">
                <div class="card text-center border-0 shadow-sm rounded-4">
                  <div class="card-body">
                    <i class="bi bi-cart-check display-4 text-warning"></i>
                    <h5 class="card-title mt-3">Clientes</h5>
                    <p class="card-text">Gestiona los datos de todos los clientes registrados. </p>
                    <a href="./tcpdf/index.php" class="btn btn-warning btn-sm text-white">Ver módulo</a>
                  </div>
                </div>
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
    <script src="./js/adminlte.js"></script>
  </body>
</html>
