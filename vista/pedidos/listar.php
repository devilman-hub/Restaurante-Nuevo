<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Pedidos <a href="index.php?c=pedido&a=create" class="btn btn-success float-end">Nuevo Pedido</a></h2>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Mesa</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($pedidos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['usuario_nombre'] ?></td>
                <td><?= $p['mesa_id'] ?></td>
                <td>$<?= number_format($p['total'], 2) ?></td>
                <td><?= ucfirst($p['estado']) ?></td>
                <td><?= $p['fecha'] ?></td>
                <td>
                    <a href="index.php?c=pedido&a=detalle&id=<?= $p['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                    <form style="display:inline;" method="POST" action="index.php?c=pedido&a=changeEstado&id=<?= $p['id'] ?>">
                        <select name="estado" onchange="this.form.submit()" class="form-select form-select-sm">
                            <option value="pendiente" <?= $p['estado']=='pendiente'?'selected':'' ?>>Pendiente</option>
                            <option value="en preparación" <?= $p['estado']=='en preparación'?'selected':'' ?>>En preparación</option>
                            <option value="entregado" <?= $p['estado']=='entregado'?'selected':'' ?>>Entregado</option>
                            <option value="cancelado" <?= $p['estado']=='cancelado'?'selected':'' ?>>Cancelado</option>
                        </select>
                    </form>
                    <a href="index.php?c=pedido&a=delete&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este pedido?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../layout/footer.php'; ?>