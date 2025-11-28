<?php
require_once __DIR__ . '/../config/db.php';

class Pedido {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    // Obtener todos los pedidos
    public function getPedidos() {
        $stmt = $this->pdo->prepare("
            SELECT p.*, u.nombre AS usuario_nombre
            FROM pedidos p
            JOIN usuarios u ON p.usuario_id = u.id
            ORDER BY p.fecha DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener pedido por ID
    public function getPedidoById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM pedidos WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear pedido
    public function createPedido($data) {
        // Insertar pedido
        $stmt = $this->pdo->prepare("INSERT INTO pedidos (usuario_id, mesa_id, total, estado, fecha) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([
            $data['usuario_id'],
            $data['mesa_id'],
            $data['total'],
            'pendiente'
        ]);
        $pedido_id = $this->pdo->lastInsertId();

        // Insertar detalles
        foreach ($data['platos'] as $plato_id => $cantidad) {
            $stmt2 = $this->pdo->prepare("INSERT INTO detalle_pedido (pedido_id, plato_id, cantidad) VALUES (?, ?, ?)");
            $stmt2->execute([$pedido_id, $plato_id, $cantidad]);
        }

        return $pedido_id;
    }

    // Actualizar estado del pedido
    public function updateEstado($id, $estado) {
        $stmt = $this->pdo->prepare("UPDATE pedidos SET estado=? WHERE id=?");
        return $stmt->execute([$estado, $id]);
    }

    // Eliminar pedido
    public function deletePedido($id) {
        // Eliminar detalles primero
        $stmt = $this->pdo->prepare("DELETE FROM detalle_pedido WHERE pedido_id=?");
        $stmt->execute([$id]);

        // Eliminar pedido
        $stmt2 = $this->pdo->prepare("DELETE FROM pedidos WHERE id=?");
        return $stmt2->execute([$id]);
    }

    // Obtener detalles de un pedido
    public function getDetallePedido($pedido_id) {
        $stmt = $this->pdo->prepare("
            SELECT dp.*, pl.nombre, pl.precio
            FROM detalle_pedido dp
            JOIN platos pl ON dp.plato_id = pl.id
            WHERE dp.pedido_id=?
        ");
        $stmt->execute([$pedido_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Calcular total de un pedido
    public function calcularTotal($platos) {
        $total = 0;
        foreach ($platos as $plato) {
            $total += $plato['precio'] * $plato['cantidad'];
        }
        return $total;
    }
}