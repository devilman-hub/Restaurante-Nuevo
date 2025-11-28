<?php
require_once __DIR__ . '/../modelo/plato.php';

class PlatoController {
    private $model;

    public function __construct() {
        $this->model = new Plato();
    }

    // Lista de platos
    public function index() {
        $platos = $this->model->getAll();
        require __DIR__ . '/../vista/platos/list.php';
    }

    // Formulario crear
    public function create() {
        require __DIR__ . '/../vista/platos/create.php';
    }

    // Guardar nuevo plato
    public function store() {
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $categoria = $_POST['categoria'];
        $disponible = isset($_POST['disponible']) ? 1 : 0;

        // Subida de imagen
        if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
            $imgNombre = time() . '_' . $_FILES['imagen']['name'];
            $imgDestino = __DIR__ . '/../public/uploads/' . $imgNombre;
            move_uploaded_file($_FILES['imagen']['tmp_name'], $imgDestino);
        } else {
            $imgNombre = null;
        }

        $this->model->create([
            'nombre'=>$nombre,
            'descripcion'=>$descripcion,
            'precio'=>$precio,
            'categoria'=>$categoria,
            'disponible'=>$disponible
        ], $imgNombre);

        header("Location: index.php?c=plato");
    }

    // Formulario editar
    public function edit($id) {
        $plato = $this->model->getById($id);
        require __DIR__ . '/../vista/platos/edit.php';
    }

    // Actualizar plato
    public function update($id) {
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $categoria = $_POST['categoria'];
        $disponible = isset($_POST['disponible']) ? 1 : 0;

        if(isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
            $imgNombre = time() . '_' . $_FILES['imagen']['name'];
            $imgDestino = __DIR__ . '/../public/uploads/' . $imgNombre;
            move_uploaded_file($_FILES['imagen']['tmp_name'], $imgDestino);
        } else {
            $imgNombre = null;
        }

        $this->model->update($id, [
            'nombre'=>$nombre,
            'descripcion'=>$descripcion,
            'precio'=>$precio,
            'categoria'=>$categoria,
            'disponible'=>$disponible
        ], $imgNombre);

        header("Location: index.php?c=plato");
    }

    // Eliminar plato
    public function delete($id) {
        $this->model->delete($id);
        header("Location: index.php?c=plato");
    }
}