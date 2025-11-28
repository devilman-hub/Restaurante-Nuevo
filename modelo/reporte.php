<?php
require_once __DIR__ . '/../config/db.php';

class Reporte {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    // Obtener pedidos por rango de fechas
    public function getPedidosByFecha($fecha_inicio, $fecha_fin) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, u.nombre AS usuario_nombre, m.numero AS mesa_numero
            FROM pedidos p
            JOIN usuarios u ON p.usuario_id = u.id
            LEFT JOIN mesas m ON p.mesa_id = m.id
            WHERE DATE(p.fecha) BETWEEN ? AND ?
            ORDER BY p.fecha ASC
        ");
        $stmt->execute([$fecha_inicio, $fecha_fin]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}