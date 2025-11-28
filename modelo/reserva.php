<?php
require_once __DIR__ . '/../config/db.php';

class Reserva {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    // Mesas
    public function getMesas() {
        $stmt = $this->pdo->prepare("SELECT * FROM mesas ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMesaById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM mesas WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createMesa($data) {
        $stmt = $this->pdo->prepare("INSERT INTO mesas (numero, capacidad, ubicacion, disponible) VALUES (?, ?, ?, ?)");
        return $stmt->execute([
            $data['numero'],
            $data['capacidad'],
            $data['ubicacion'],
            isset($data['disponible']) ? 1 : 0
        ]);
    }

    public function updateMesa($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE mesas SET numero=?, capacidad=?, ubicacion=?, disponible=? WHERE id=?");
        return $stmt->execute([
            $data['numero'],
            $data['capacidad'],
            $data['ubicacion'],
            isset($data['disponible']) ? 1 : 0,
            $id
        ]);
    }

    public function deleteMesa($id) {
        $stmt = $this->pdo->prepare("DELETE FROM mesas WHERE id=?");
        return $stmt->execute([$id]);
    }

    // Reservas
    public function getReservas() {
        $stmt = $this->pdo->prepare("
            SELECT r.*, m.numero AS mesa_numero, u.nombre AS usuario_nombre
            FROM reservas r
            JOIN mesas m ON r.mesa_id = m.id
            JOIN usuarios u ON r.usuario_id = u.id
            ORDER BY r.fecha DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getReservaById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM reservas WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createReserva($data) {
        $stmt = $this->pdo->prepare("INSERT INTO reservas (usuario_id, mesa_id, fecha, hora, estado) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['usuario_id'],
            $data['mesa_id'],
            $data['fecha'],
            $data['hora'],
            'pendiente'
        ]);
    }

    public function updateReserva($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE reservas SET mesa_id=?, fecha=?, hora=?, estado=? WHERE id=?");
        return $stmt->execute([
            $data['mesa_id'],
            $data['fecha'],
            $data['hora'],
            $data['estado'],
            $id
        ]);
    }

    public function deleteReserva($id) {
        $stmt = $this->pdo->prepare("DELETE FROM reservas WHERE id=?");
        return $stmt->execute([$id]);
    }
}