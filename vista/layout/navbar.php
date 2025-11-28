<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">

    <a class="navbar-brand" href="index.php?page=inicio">BounAppet</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">

      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
            <a class="nav-link" href="index.php?page=inicio">Inicio</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="index.php?page=platos">Menú</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="index.php?page=reservas">Reservas</a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="index.php?page=pedidos">Pedidos</a>
        </li>

        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
        <li class="nav-item">
            <a class="nav-link" href="index.php?page=usuarios">Usuarios</a>
        </li>
        <?php endif; ?>

        <li class="nav-item">
            <?php if (!isset($_SESSION['id'])): ?>
                <a class="nav-link" href="index.php?page=login">Login</a>
            <?php else: ?>
                <a class="nav-link text-danger" href="controlador/UsuarioController.php?action=logout">Cerrar sesión</a>
            <?php endif; ?>
        </li>

      </ul>

    </div>
  </div>
</nav>