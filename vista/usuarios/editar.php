<?php include "../layout/header.php"; ?>
<?php include "../layout/navbar.php"; ?>

<div class="container mt-4">

<h3>Editar Usuario</h3>

<form action="UsuarioController.php?action=actualizar" method="POST" class="mt-3">

    <input type="hidden" name="id" value="<?= $data["id"] ?>">

    <div class="mb-3">
        <label>Nombre:</label>
        <input type="text" class="form-control" name="nombre" value="<?= $data["nombre"] ?>" required>
    </div>

    <div class="mb-3">
        <label>Correo:</label>
        <input type="email" class="form-control" name="correo" value="<?= $data["correo"] ?>" required>
    </div>

    <div class="mb-3">
        <label>Rol:</label>
        <select name="rol" class="form-select">
            <option value="admin" <?= $data["rol"]=="admin"?"selected":"" ?>>Administrador</option>
            <option value="usuario" <?= $data["rol"]=="usuario"?"selected":"" ?>>Usuario</option>
        </select>
    </div>

    <button class="btn btn-warning">Actualizar</button>
    <a href="UsuarioController.php?action=listar" class="btn btn-secondary">Cancelar</a>

</form>

</div>

<?php include "../layout/footer.php"; ?>