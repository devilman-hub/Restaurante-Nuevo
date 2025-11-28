<?php
require_once __DIR__ . '/../modelo/Reserva.php';

class ReservaController {
    private $model;

    public function __construct() {
        $this->model = new Reserva();
    }

    // Listar mesas
    public function mesas() {
        $mesas = $this->model->getMesas();
        require __DIR__ . '/../vista/reservas/mesas.php';
    }

    // Formulario nueva mesa
    public function createMesa() {
        require __DIR__ . '/../vista/reservas/create_mesa.php';
    }

    // Guardar nueva mesa
    public function storeMesa() {
        $this->model->createMesa($_POST);
        header("Location: index.php?c=reserva&a=mesas");
    }

    // Editar mesa
    public function editMesa($id) {
        $mesa = $this->model->getMesaById($id);
        require __DIR__ . '/../vista/reservas/edit_mesa.php';
    }

    public function updateMesa($id) {
        $this->model->updateMesa($id, $_POST);
        header("Location: index.php?c=reserva&a=mesas");
    }

    public function deleteMesa($id) {
        $this->model->deleteMesa($id);
        header("Location: index.php?c=reserva&a=mesas");
    }

    // Listar reservas
    public function index() {
        $reservas = $this->model->getReservas();
        require __DIR__ . '/../vista/reservas/list.php';
    }

    public function create() {
        $mesas = $this->model->getMesas();
        require __DIR__ . '/../vista/reservas/create.php';
    }

    public function store() {
        $this->model->createReserva($_POST);
        header("Location: index.php?c=reserva");
    }

    public function edit($id) {
        $reserva = $this->model->getReservaById($id);
        $mesas = $this->model->getMesas();
        require __DIR__ . '/../vista/reservas/edit.php';
    }

    public function update($id) {
        $this->model->updateReserva($id, $_POST);
        header("Location: index.php?c=reserva");
    }

    public function delete($id) {
        $this->model->deleteReserva($id);
        header("Location: index.php?c=reserva");
    }
}
