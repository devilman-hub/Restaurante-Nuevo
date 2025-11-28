<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Nueva Mesa</h2>
    <form action="index.php?c=reserva&a=storeMesa" method="POST">
        <div class="mb-3">
            <label>Número</label>
            <input type="number" name="numero" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Capacidad</label>
            <input type="number" name="capacidad" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Ubicación</label>
            <input type="text" name="ubicacion" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Disponible</label>
            <input type="checkbox" name="disponible" checked>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php?c=reserva&a=mesas" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../layout/footer.php'; ?><?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Nueva Mesa</h2>
    <form action="index.php?c=reserva&a=storeMesa" method="POST">
        <div class="mb-3">
            <label>Número</label>
            <input type="number" name="numero" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Capacidad</label>
            <input type="number" name="capacidad" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Ubicación</label>
            <input type="text" name="ubicacion" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Disponible</label>
            <input type="checkbox" name="disponible" checked>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php?c=reserva&a=mesas" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../layout/footer.php'; ?>