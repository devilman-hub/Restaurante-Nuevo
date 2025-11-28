<h2 style="text-align:center;">Reporte de Pedidos</h2>
<p>Desde: <?= $fecha_inicio ?> - Hasta: <?= $fecha_fin ?></p>
<table border="1" width="100%" cellspacing="0" cellpadding="5">
    <thead>
        <tr style="background-color:#f2f2f2;">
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