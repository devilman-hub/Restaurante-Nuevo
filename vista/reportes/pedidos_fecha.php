<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Generar Reporte de Pedidos</h2>
    <form method="POST" action="index.php?c=reporte&a=generar">
        <div class="mb-3">
            <label>Fecha Inicio</label>
            <input type="date" name="fecha_inicio" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Fecha Fin</label>
            <input type="date" name="fecha_fin" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Generar</button>
    </form>
</div>

<?php include '../layout/footer.php'; ?>