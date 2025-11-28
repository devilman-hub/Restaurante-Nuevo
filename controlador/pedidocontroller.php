<?php
require_once __DIR__ . '/../modelo/Pedido.php';
require_once __DIR__ . '/../modelo/Plato.php';
require_once __DIR__ . '/../modelo/Reserva.php';

class PedidoController {
    private $model;
    private $platoModel;
    private $reservaModel;

    public function __construct() {
        $this->model = new Pedido();
        $this->platoModel = new Plato();
        $this->reservaModel = new Reserva();
    }

    // Listar pedidos
    public function index() {
        $pedidos = $this->model->getPedidos();
        require __DIR__ . '/../vista/pedidos/list.php';
    }

    // Crear nuevo pedido
    public function create() {
        $platos = $this->platoModel->getPlatosDisponibles();
        $mesas = $this->reservaModel->getMesas();
        require __DIR__ . '/../vista/pedidos/create.php';
    }

    // Guardar pedido
    public function store() {
        // calcular total
        $platos = [];
        foreach ($_POST['plato_id'] as $i => $plato_id) {
            $platos[$plato_id] = $_POST['cantidad'][$i];
        }

        $pedido_data = [
            'usuario_id' => $_POST['usuario_id'],
            'mesa_id' => $_POST['mesa_id'],
            'platos' => $platos,
            'total' => $_POST['total']
        ];

        $this->model->createPedido($pedido_data);
        header("Location: index.php?c=pedido");
    }

    // Ver detalle de pedido
    public function detalle($id) {
        $pedido = $this->model->getPedidoById($id);
        $detalles = $this->model->getDetallePedido($id);
        require __DIR__ . '/../vista/pedidos/detalle.php';
    }

    // Cambiar estado
    public function changeEstado($id) {
        $estado = $_POST['estado'];
        $this->model->updateEstado($id, $estado);
        header("Location: index.php?c=pedido");
    }

    // Eliminar pedido
    public function delete($id) {
        $this->model->deletePedido($id);
        header("Location: index.php?c=pedido");
    }
}