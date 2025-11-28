<?php include "../layout/header.php"; ?>
<?php include "../layout/navbar.php"; ?>

<div class="container mt-4">

<h3>Crear Usuario</h3>

<form action="UsuarioController.php?action=guardar" method="POST" class="mt-3">

    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" class="form-control" name="nombre" required>
    </div>

    <div class="mb-3">
        <label>Correo:</label>
        <input type="email" class="form-control" name="correo" required>
    </div>

    <div class="mb-3">
        <label>Contraseña:</label>
        <input type="password" class="form-control" name="password" required>
    </div>

    <div class="mb-3">
        <label>Rol:</label>
        <select name="rol" class="form-select">
            <option value="admin">Administrador</option>
            <option value="usuario">Usuario</option>
        </select>
    </div>

    <button class="btn btn-success">Guardar</button>
    <a href="UsuarioController.php?action=listar" class="btn btn-secondary">Cancelar</a>
</form>

</div>

<?php include "../layout/footer.php"; ?>