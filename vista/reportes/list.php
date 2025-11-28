<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Reporte de Pedidos</h2>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Mesa</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($pedidos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['usuario_nombre'] ?></td>
                <td><?= $p['mesa_numero'] ?></td>
                <td>$<?= number_format($p['total'],2) ?></td>
                <td><?= ucfirst($p['estado']) ?></td>
                <td><?= $p['fecha'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <form method="POST" action="index.php?c=reporte&a=exportCSV" class="d-inline">
        <input type="hidden" name="fecha_inicio" value="<?= $_POST['fecha_inicio'] ?>">
        <input type="hidden" name="fecha_fin" value="<?= $_POST['fecha_fin'] ?>">
        <button class="btn btn-success">Exportar CSV</button>
    </form>

    <form method="POST" action="index.php?c=reporte&a=exportPDF" class="d-inline">
        <input type="hidden" name="fecha_inicio" value="<?= $_POST['fecha_inicio'] ?>">
        <input type="hidden" name="fecha_fin" value="<?= $_POST['fecha_fin'] ?>">
        <button class="btn btn-danger">Exportar PDF</button>
    </form>

    <a href="index.php?c=reporte" class="btn btn-secondary">Volver</a>
</div>

<?php include '../layout/footer.php'; ?>