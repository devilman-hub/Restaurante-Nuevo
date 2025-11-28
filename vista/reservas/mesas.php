<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Mesas <a href="index.php?c=reserva&a=createMesa" class="btn btn-success float-end">Nueva Mesa</a></h2>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Número</th>
                <th>Capacidad</th>
                <th>Ubicación</th>
                <th>Disponible</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($mesas as $m): ?>
            <tr>
                <td><?= $m['id'] ?></td>
                <td><?= $m['numero'] ?></td>
                <td><?= $m['capacidad'] ?></td>
                <td><?= $m['ubicacion'] ?></td>
                <td><?= $m['disponible'] ? 'Sí' : 'No' ?></td>
                <td>
                    <a href="index.php?c=reserva&a=editMesa&id=<?= $m['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                    <a href="index.php?c=reserva&a=deleteMesa&id=<?= $m['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta mesa?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../layout/footer.php'; ?>