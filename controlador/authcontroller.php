<?php
require_once "modelo/usuario.php";

class AuthController {
    
    // Mostrar formulario de login
    public function loginForm() {
        require "vista/auth/login.php";
    }

    // Procesar login
    public function login() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $correo = $_POST['correo'] ?? '';
            $password = $_POST['password'] ?? '';

            $usuario = Usuario::findByEmail($correo);

            if($usuario && password_verify($password, $usuario['password'])) {
                session_start();
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_rol'] = $usuario['rol'];

                // Redirigir según rol
                if($usuario['rol'] === 'admin') {
                    header("Location: index.php?c=usuarios&a=list");
                } else {
                    header("Location: index.php?c=platos&a=list");
                }
                exit;
            } else {
                $error = "Correo o contraseña incorrectos";
                require "vista/auth/login.php";
            }
        }
    }

    // Cerrar sesión
    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        header("Location: index.php?c=auth&a=loginForm");
        exit;
    }
}
?>