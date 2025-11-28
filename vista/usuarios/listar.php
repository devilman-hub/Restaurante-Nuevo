<?php include "../layout/header.php"; ?>
<?php include "../layout/navbar.php"; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Usuarios</h3>
        <a href="UsuarioController.php?action=crear" class="btn btn-primary">Nuevo Usuario</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= $u["id"] ?></td>
                    <td><?= $u["nombre"] ?></td>
                    <td><?= $u["correo"] ?></td>
                    <td><?= ucfirst($u["rol"]) ?></td>

                    <td>
                        <a href="UsuarioController.php?action=editar&id=<?= $u["id"] ?>" 
                           class="btn btn-warning btn-sm">Editar</a>

                        <a onclick="return confirm('¿Eliminar este usuario?')" 
                           href="UsuarioController.php?action=eliminar&id=<?= $u["id"] ?>" 
                           class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>

<?php include "../layout/footer.php"; ?>