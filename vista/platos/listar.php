<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">Lista de Platos <a href="index.php?c=plato&a=create" class="btn btn-success float-end">Nuevo Plato</a></h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoria</th>
                <th>Precio</th>
                <th>Disponible</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($platos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['nombre'] ?></td>
                <td><?= $p['categoria'] ?></td>
                <td>$<?= number_format($p['precio'],0) ?></td>
                <td><?= $p['disponible'] ? 'Sí' : 'No' ?></td>
                <td>
                    <?php if($p['imagen']): ?>
                        <img src="../public/uploads/<?= $p['imagen'] ?>" width="60">
                    <?php endif; ?>
                </td>
                <td>
                    <a href="index.php?c=plato&a=edit&id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                    <a href="index.php?c=plato&a=delete&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este plato?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../layout/footer.php';


?>