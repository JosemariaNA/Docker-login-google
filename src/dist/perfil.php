<?php
session_start();
if (!isset($_SESSION["username"])) {
  header("Location: login.php");
  exit();
}

// Datos de ejemplo (puedes obtenerlos de tu base de datos luego)
$usuario = [
  "nombre" => $_SESSION["username"],
  "imagen" => "./assets/img/user2-160x160.jpg",
  "portada" => "./assets/img/cover-bg.jpg",
  "rol" => "Administrador del sistema",
  "ubicacion" => "Lima, Perú",
  "miembroDesde" => "Noviembre 2023",
  "seguidores" => 245,
  "siguiendo" => 180,
  "publicaciones" => 36
];
?>

<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Perfil de Usuario</title>
    <link rel="stylesheet" href="./css/adminlte.css" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    />
    <style>
      .cover-photo {
        background-image: url('<?php echo $usuario["portada"]; ?>');
        background-size: cover;
        background-position: center;
        height: 250px;
        position: relative;
      }
      .profile-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid #fff;
        position: absolute;
        bottom: -60px;
        left: 40px;
        object-fit: cover;
      }
      .profile-info {
        margin-top: 70px;
      }
      .card-post {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        margin-bottom: 20px;
      }
      .card-post .card-header {
        background: none;
        border-bottom: none;
      }
    </style>
  </head>

  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">

      <!-- Navbar -->
      <nav class="app-header navbar navbar-expand bg-body shadow-sm">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block"><a href="inicio.php" class="nav-link">Inicio</a></li>
          </ul>

          <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="<?php echo $usuario["imagen"]; ?>" class="user-image rounded-circle shadow" />
                <span class="d-none d-md-inline"><?php echo $usuario["nombre"]; ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img src="<?php echo $usuario["imagen"]; ?>" class="rounded-circle shadow" />
                  <p>
                    <?php echo $usuario["nombre"]; ?><br />
                    <small><?php echo $usuario["rol"]; ?></small>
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
                      <p>Bootstrap</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./index3.php" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Tailwind</p>
                    </a>
                  </li>
                </ul>
              </li>
            </ul>
          </nav>
        </div>
      </aside>

      <!-- CONTENIDO -->
      <main class="app-main">
        <div class="app-content">
          <div class="cover-photo">
            <img src="<?php echo $usuario["imagen"]; ?>" class="profile-photo shadow" alt="Foto de perfil" />
          </div>

          <div class="container-fluid profile-info">
            <div class="row">
              <!-- Columna izquierda -->
              <div class="col-md-4">
                <div class="card shadow-sm">
                  <div class="card-body text-center">
                    <h4 class="fw-bold mb-0"><?php echo $usuario["nombre"]; ?></h4>
                    <p class="text-muted"><?php echo $usuario["rol"]; ?></p>
                    <p><i class="bi bi-geo-alt"></i> <?php echo $usuario["ubicacion"]; ?></p>
                    <p><i class="bi bi-calendar3"></i> Miembro desde <?php echo $usuario["miembroDesde"]; ?></p>
                    <div class="d-flex justify-content-around mt-3">
                      <div><strong><?php echo $usuario["seguidores"]; ?></strong><br><small>Seguidores</small></div>
                      <div><strong><?php echo $usuario["siguiendo"]; ?></strong><br><small>Siguiendo</small></div>
                      <div><strong><?php echo $usuario["publicaciones"]; ?></strong><br><small>Posts</small></div>
                    </div>
                    <a href="#" class="btn btn-primary mt-3 btn-sm">
                      <i class="bi bi-pencil"></i> Editar perfil
                    </a>
                  </div>
                </div>

                <div class="card mt-3 shadow-sm">
                  <div class="card-header fw-bold"><i class="bi bi-info-circle"></i> Acerca de mí</div>
                  <div class="card-body">
                    <p>👋 ¡Hola! Soy un apasionado de la tecnología, la programación y el diseño de interfaces web. Me gusta aprender cosas nuevas y compartir conocimientos.</p>
                  </div>
                </div>
              </div>

              <!-- Columna derecha -->
              <div class="col-md-8">
                <div class="card card-post shadow-sm">
                  <div class="card-header d-flex align-items-center">
                    <img src="<?php echo $usuario["imagen"]; ?>" class="rounded-circle me-2" width="45" height="45">
                    <div>
                      <strong><?php echo $usuario["nombre"]; ?></strong><br>
                      <small class="text-muted">Publicado hace 2 horas</small>
                    </div>
                  </div>
                  <div class="card-body">
                    <p>Hoy he estado mejorando el panel de control con AdminLTE 4 🚀 ¡Se ve increíble!</p>
                    <img src="../imagenes/nasa_wallpaper.jpg" class="img-fluid rounded">
                  </div>
                  <div class="card-footer d-flex justify-content-between">
                    <button class="btn btn-light btn-sm"><i class="bi bi-hand-thumbs-up"></i> Me gusta</button>
                    <button class="btn btn-light btn-sm"><i class="bi bi-chat"></i> Comentar</button>
                    <button class="btn btn-light btn-sm"><i class="bi bi-share"></i> Compartir</button>
                  </div>
                </div>

                <div class="card card-post shadow-sm">
                  <div class="card-header d-flex align-items-center">
                    <img src="<?php echo $usuario["imagen"]; ?>" class="rounded-circle me-2" width="45" height="45">
                    <div>
                      <strong><?php echo $usuario["nombre"]; ?></strong><br>
                      <small class="text-muted">Publicado ayer</small>
                    </div>
                  </div>
                  <div class="card-body">
                    <p>Probando nuevas funciones en PHP y MySQL 🔥 #DevLife</p>
                  </div>
                  <div class="card-footer d-flex justify-content-between">
                    <button class="btn btn-light btn-sm"><i class="bi bi-hand-thumbs-up"></i> Me gusta</button>
                    <button class="btn btn-light btn-sm"><i class="bi bi-chat"></i> Comentar</button>
                    <button class="btn btn-light btn-sm"><i class="bi bi-share"></i> Compartir</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>

      <!-- Footer -->
      <footer class="app-footer text-center">
        <strong>© 2025 Red Social AdminLTE</strong> — Desarrollado por <a href="#">Tu Nombre</a>.
      </footer>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./js/adminlte.js"></script>
  </body>
</html>
