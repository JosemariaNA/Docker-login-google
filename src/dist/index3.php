<?php
  session_start();
  
  // Incluir el archivo de conexión existente
  require_once 'conexionpdo.php';
  
  // Consulta para obtener vendedores
  try {
      $stmt = $pdo->query("SELECT * FROM vendedores ORDER BY ID DESC");
      $vendedores = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch(PDOException $e) {
      die("Error en la consulta: " . $e->getMessage());
  }
?>

<!doctype html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE v4 | Tablas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <link rel="preload" href="./css/adminlte.css" as="style" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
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
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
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
                  <img src="../imagenes/foto.jpg" class="rounded-circle shadow display flex" alt="User Image" />
                  <p>
                    <?php echo $_SESSION["username"]; ?><br>
                    <small>Administrador del sistema</small>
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
      
      <!-- Main Content -->
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">Tablas de Base de Datos</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Tablas de Base de Datos</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        
      <!-- Main Content -->
      <main class="app-main">
        <div class="app-content-header">
          <div class="container-fluid">
            <h3 class="mb-0 text-2xl font-bold text-gray-800">📋 Tabla de Vendedores</h3>
          </div>
        </div>

        <div class="app-content">
          <div class="container-fluid">
            <!-- Card con Tailwind -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
              <!-- Header -->
              <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 flex justify-between items-center">
                <h3 class="text-xl font-semibold text-white mb-0">📋 Lista de Vendedores</h3>
                <button 
                  type="button" 
                  class="bg-white text-blue-600 hover:bg-blue-50 font-medium py-2 px-4 rounded-lg transition duration-200 flex items-center gap-2 shadow-md" 
                  data-bs-toggle="modal" 
                  data-bs-target="#modalAgregar"
                >
                  <i class="bi bi-plus-circle"></i>
                  <span>Agregar Vendedor</span>
                </button>
              </div>

              <!-- Body con tabla -->
              <div class="p-6">
                <div class="overflow-x-auto">
                  <table id="tabla-vendedores" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                      <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dirección</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Venta</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                      </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                      <?php foreach($vendedores as $vendedor): ?>
                      <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-center">
                          <?php echo htmlspecialchars($vendedor['ID']); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                          <?php echo htmlspecialchars($vendedor['Nombre']); ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                          <?php echo htmlspecialchars($vendedor['Direccion']); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                          <?php echo htmlspecialchars($vendedor['FechaVenta']); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                          <div class="flex justify-center gap-2">
                            <button 
                              class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg transition duration-200 shadow-sm" 
                              data-bs-toggle="modal" 
                              data-bs-target="#ver<?php echo $vendedor['ID']; ?>" 
                              title="Ver"
                            >
                              <i class="bi bi-eye"></i>
                            </button>
                            <button 
                              class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg transition duration-200 shadow-sm" 
                              data-bs-toggle="modal" 
                              data-bs-target="#editar<?php echo $vendedor['ID']; ?>" 
                              title="Editar"
                            >
                              <i class="bi bi-pencil"></i>
                            </button>
                            <button 
                              class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition duration-200 shadow-sm" 
                              data-bs-toggle="modal" 
                              data-bs-target="#eliminar<?php echo $vendedor['ID']; ?>" 
                              title="Eliminar"
                            >
                              <i class="bi bi-trash"></i>
                            </button>
                          </div>
                        </td>
                      </tr>

                      <!-- Modal Ver -->
                      <div class="modal fade" id="ver<?php echo $vendedor['ID']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                          <div class="modal-content rounded-lg overflow-hidden">
                            <div class="bg-blue-500 text-white px-6 py-4 flex justify-between items-center">
                              <h5 class="text-xl font-semibold mb-0">Detalles del Vendedor</h5>
                              <button type="button" class="text-white hover:text-gray-200" data-bs-dismiss="modal">
                                <i class="bi bi-x-lg text-2xl"></i>
                              </button>
                            </div>
                            <div class="p-6 space-y-4">
                              <div class="flex gap-2">
                                <span class="font-semibold text-gray-700">ID:</span>
                                <span class="text-gray-600"><?php echo $vendedor['ID']; ?></span>
                              </div>
                              <div class="flex gap-2">
                                <span class="font-semibold text-gray-700">Nombre:</span>
                                <span class="text-gray-600"><?php echo $vendedor['Nombre']; ?></span>
                              </div>
                              <div class="flex gap-2">
                                <span class="font-semibold text-gray-700">Dirección:</span>
                                <span class="text-gray-600"><?php echo $vendedor['Direccion']; ?></span>
                              </div>
                              <div class="flex gap-2">
                                <span class="font-semibold text-gray-700">Fecha de Venta:</span>
                                <span class="text-gray-600"><?php echo $vendedor['FechaVenta']; ?></span>
                              </div>
                            </div>
                            <div class="bg-gray-50 px-6 py-4 flex justify-end">
                              <button class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200" data-bs-dismiss="modal">
                                Cerrar
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Modal Editar -->
                      <div class="modal fade" id="editar<?php echo $vendedor['ID']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                          <div class="modal-content rounded-lg overflow-hidden">
                            <div class="bg-yellow-500 text-white px-6 py-4 flex justify-between items-center">
                              <h5 class="text-xl font-semibold mb-0">Editar Vendedor</h5>
                              <button type="button" class="text-white hover:text-gray-200" data-bs-dismiss="modal">
                                <i class="bi bi-x-lg text-2xl"></i>
                              </button>
                            </div>
                            <form method="POST" action="editar_vendedor.php">
                              <div class="p-6 space-y-4">
                                <input type="hidden" name="id" value="<?php echo $vendedor['ID']; ?>">
                                <div>
                                  <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                                  <input 
                                    type="text" 
                                    name="nombre" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent text-gray-900 bg-white" 
                                    value="<?php echo $vendedor['Nombre']; ?>" 
                                    required
                                  >
                                </div>
                                <div>
                                  <label class="block text-sm font-medium text-gray-700 mb-2">Dirección</label>
                                  <input 
                                    type="text" 
                                    name="direccion" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent text-gray-900 bg-white" 
                                    value="<?php echo $vendedor['Direccion']; ?>" 
                                    required
                                  >
                                </div>
                                <div>
                                  <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Venta</label>
                                  <input 
                                    type="date" 
                                    name="fecha_venta" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent text-gray-900 bg-white" 
                                    value="<?php echo $vendedor['FechaVenta']; ?>" 
                                    required
                                  >
                                </div>
                              </div>
                              <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                                <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200" data-bs-dismiss="modal">
                                  Cancelar
                                </button>
                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition duration-200">
                                  Guardar Cambios
                                </button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>

                      <!-- Modal Eliminar -->
                      <div class="modal fade" id="eliminar<?php echo $vendedor['ID']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                          <div class="modal-content rounded-lg overflow-hidden">
                            <div class="bg-red-500 text-white px-6 py-4 flex justify-between items-center">
                              <h5 class="text-xl font-semibold mb-0">Eliminar Vendedor</h5>
                              <button type="button" class="text-white hover:text-gray-200" data-bs-dismiss="modal">
                                <i class="bi bi-x-lg text-2xl"></i>
                              </button>
                            </div>
                            <form method="POST" action="eliminar_vendedor.php">
                              <div class="p-6">
                                <input type="hidden" name="id" value="<?php echo $vendedor['ID']; ?>">
                                <p class="text-gray-700">
                                  ¿Seguro que deseas eliminar a <strong class="text-red-600"><?php echo $vendedor['Nombre']; ?></strong>?
                                </p>
                              </div>
                              <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                                <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200" data-bs-dismiss="modal">
                                  Cancelar
                                </button>
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition duration-200">
                                  Eliminar
                                </button>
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
            </div>

            <!-- Modal Agregar -->
            <div class="modal fade" id="modalAgregar" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content rounded-lg overflow-hidden">
                  <div class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center">
                    <h5 class="text-xl font-semibold mb-0">Agregar Nuevo Vendedor</h5>
                    <button type="button" class="text-white hover:text-gray-200" data-bs-dismiss="modal">
                      <i class="bi bi-x-lg text-2xl"></i>
                    </button>
                  </div>
                  <form method="POST" action="agregar_vendedor.php">
                    <div class="p-6 space-y-4">
                      <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label>
                        <input 
                          type="text" 
                          name="nombre" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 bg-white" 
                          placeholder="Ingrese el nombre"
                          required
                        >
                      </div>
                      <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Dirección</label>
                        <input 
                          type="text" 
                          name="direccion" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 bg-white" 
                          placeholder="Ingrese la dirección"
                          required
                        >
                      </div>
                      <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fecha de Venta</label>
                        <input 
                          type="date" 
                          name="fecha_venta" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-900 bg-white" 
                          required
                        >
                      </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3">
                      <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200" data-bs-dismiss="modal">
                        Cancelar
                      </button>
                      <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                        Guardar
                      </button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

          </div>
        </div>
      </main>
      </main>
      
      <!-- Footer -->
      <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <strong>
          Copyright &copy; 2014-2025&nbsp;
          <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
        </strong>
        All rights reserved.
      </footer>
    </div>
    
    <!-- Scripts -->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="./js/adminlte.js"></script>
    
    <!-- jQuery (necesario para DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
      
      // Inicializar DataTables
      $(document).ready(function() {
        $('#tabla-vendedores').DataTable({
          "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json"
          },
          "responsive": true,
          "lengthChange": true,
          "autoWidth": false,
          "order": [[0, 'desc']], // Ordenar por ID descendente
          "pageLength": 25 // Mostrar 25 registros por página
        });
      });
    </script>
  </body>
</html>