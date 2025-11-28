<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Detalle del Pedido #<?= $pedido['id'] ?></h2>
    <p>Usuario: <?= $pedido['usuario_id'] ?></p>
    <p>Mesa: <?= $pedido['mesa_id'] ?></p>
    <p>Total: $<?= number_format($pedido['total'], 2) ?></p>
    <p>Estado: <?= ucfirst($pedido['estado']) ?></p>

    <h4>Platos</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Plato</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($detalles as $d): ?>
            <tr>
                <td><?= $d['nombre'] ?></td>
                <td><?= $d['cantidad'] ?></td>
                <td>$<?= number_format($d['precio'],2) ?></td>
                <td>$<?= number_format($d['cantidad']*$d['precio'],2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="index.php?c=pedido" class="btn btn-secondary">Volver</a>
</div>

<?php include '../layout/footer.php'; ?>