<?php
require_once "config/db.php";

class Usuario {

    // Buscar usuario por correo
    public static function findByEmail($correo) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = :correo LIMIT 1");
        $stmt->execute(['correo' => $correo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Listar todos los usuarios
    public static function all() {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM usuarios");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear usuario
    public static function create($nombre, $correo, $password, $rol) {
        global $pdo;
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo, password, rol) VALUES (:nombre, :correo, :password, :rol)");
        return $stmt->execute([
            'nombre' => $nombre,
            'correo' => $correo,
            'password' => $hash,
            'rol' => $rol
        ]);
    }
}
?>