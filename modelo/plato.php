<?php
require_once __DIR__ . '/../config/db.php';

class Plato {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::connect();
    }

    // Listar todos los platos
    public function getAll() {
        $stmt = $this->pdo->prepare("SELECT * FROM platos ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener un plato por ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM platos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear nuevo plato
    public function create($data, $imagen) {
        $stmt = $this->pdo->prepare("INSERT INTO platos (nombre, descripcion, precio, categoria, imagen, disponible) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['nombre'],
            $data['descripcion'],
            $data['precio'],
            $data['categoria'],
            $imagen,
            isset($data['disponible']) ? 1 : 0
        ]);
    }

    // Actualizar plato
    public function update($id, $data, $imagen = null) {
        if($imagen) {
            $stmt = $this->pdo->prepare("UPDATE platos SET nombre=?, descripcion=?, precio=?, categoria=?, imagen=?, disponible=? WHERE id=?");
            return $stmt->execute([
                $data['nombre'],
                $data['descripcion'],
                $data['precio'],
                $data['categoria'],
                $imagen,
                isset($data['disponible']) ? 1 : 0,
                $id
            ]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE platos SET nombre=?, descripcion=?, precio=?, categoria=?, disponible=? WHERE id=?");
            return $stmt->execute([
                $data['nombre'],
                $data['descripcion'],
                $data['precio'],
                $data['categoria'],
                isset($data['disponible']) ? 1 : 0,
                $id
            ]);
        }
    }

    // Eliminar plato
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM platos WHERE id=?");
        return $stmt->execute([$id]);
    }
}