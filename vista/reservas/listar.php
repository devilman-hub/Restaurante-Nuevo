<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Reservas <a href="index.php?c=reserva&a=create" class="btn btn-success float-end">Nueva Reserva</a></h2>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Mesa</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($reservas as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><?= $r['usuario_nombre'] ?></td>
                <td><?= $r['mesa_numero'] ?></td>
                <td><?= $r['fecha'] ?></td>
                <td><?= $r['hora'] ?></td>
                <td><?= ucfirst($r['estado']) ?></td>
                <td>
                    <a href="index.php?c=reserva&a=edit&id=<?= $r['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                    <a href="index.php?c=reserva&a=delete&id=<?= $r['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta reserva?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../layout/footer.php'; ?>