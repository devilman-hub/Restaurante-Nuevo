<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Nuevo Plato</h2>
    <form action="index.php?c=plato&a=store" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label>Precio</label>
            <input type="number" name="precio" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Categoría</label>
            <select name="categoria" class="form-select">
                <option value="entrada">Entrada</option>
                <option value="plato fuerte">Plato Fuerte</option>
                <option value="bebida">Bebida</option>
                <option value="postre">Postre</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Disponible</label>
            <input type="checkbox" name="disponible" checked>
        </div>
        <div class="mb-3">
            <label>Imagen</label>
            <input type="file" name="imagen" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php?c=plato" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../layout/footer.php'; ?>