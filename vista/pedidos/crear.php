<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Nuevo Pedido</h2>
    <form method="POST" action="index.php?c=pedido&a=store">
        <input type="hidden" name="usuario_id" value="1"> <!-- cambiar según sesión -->

        <div class="mb-3">
            <label>Mesa</label>
            <select name="mesa_id" class="form-select" required>
                <?php foreach($mesas as $m): ?>
                <option value="<?= $m['id'] ?>"><?= $m['numero'] ?> - <?= $m['ubicacion'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <h5>Platos</h5>
        <?php foreach($platos as $pl): ?>
        <div class="mb-2 row">
            <div class="col-md-6">
                <input type="checkbox" name="plato_id[]" value="<?= $pl['id'] ?>"> <?= $pl['nombre'] ?> ($<?= $pl['precio'] ?>)
            </div>
            <div class="col-md-2">
                <input type="number" name="cantidad[]" value="1" min="1" class="form-control">
            </div>
        </div>
        <?php endforeach; ?>

        <div class="mb-3">
            <label>Total</label>
            <input type="number" name="total" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php?c=pedido" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../layout/footer.php'; ?>