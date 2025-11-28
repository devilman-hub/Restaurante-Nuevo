<?php include '../layout/header.php'; ?>
<?php include '../layout/navbar.php'; ?>

<div class="container mt-5">
    <h2>Editar Plato</h2>
    <form action="index.php?c=plato&a=update&id=<?= $plato['id'] ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= $plato['nombre'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"><?= $plato['descripcion'] ?></textarea>
        </div>
        <div class="mb-3">
            <label>Precio</label>
            <input type="number" name="precio" class="form-control" value="<?= $plato['precio'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Categoría</label>
            <select name="categoria" class="form-select">
                <option value="entrada" <?= $plato['categoria']=='entrada'?'selected':'' ?>>Entrada</option>
                <option value="plato fuerte" <?= $plato['categoria']=='plato fuerte'?'selected':'' ?>>Plato Fuerte</option>
                <option value="bebida" <?= $plato['categoria']=='bebida'?'selected':'' ?>>Bebida</option>
                <option value="postre" <?= $plato['categoria']=='postre'?'selected':'' ?>>Postre</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Disponible</label>
            <input type="checkbox" name="disponible" <?= $plato['disponible']?'checked':'' ?>>
        </div>
        <div class="mb-3">
            <label>Imagen Actual</label><br>
            <?php if($plato['imagen']): ?>
                <img src="../public/uploads/<?= $plato['imagen'] ?>" width="100"><br><br>
            <?php endif; ?>
            <label>Nueva Imagen</label>
            <input type="file" name="imagen" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php?c=plato" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php include '../layout/footer.php'; ?>