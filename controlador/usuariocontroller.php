<?php
require_once "../modelo/Usuario.php";
session_start();

$usuario = new Usuario();
$action = $_GET["action"] ?? "listar";

function requireAdmin() {
    if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "admin") {
        header("Location: ../index.php?page=login");
        exit;
    }
}

switch ($action) {

    case "listar":
        requireAdmin();
        $usuarios = $usuario->obtenerTodos();
        include "../vista/usuarios/listar.php";
        break;

    case "crear":
        requireAdmin();
        include "../vista/usuarios/crear.php";
        break;

    case "guardar":
        requireAdmin();

        $nombre = $_POST["nombre"];
        $correo = $_POST["correo"];
        $rol = $_POST["rol"];

        if ($usuario->buscarPorCorreo($correo)) {
            echo "<script>alert('El correo ya existe');history.back();</script>";
            exit;
        }

        $passwordHash = password_hash($_POST["password"], PASSWORD_BCRYPT);

        $usuario->crear($nombre, $correo, $passwordHash, $rol);

        header("Location: UsuarioController.php?action=listar");
        break;

    case "editar":
        requireAdmin();
        $id = $_GET["id"];
        $data = $usuario->obtenerPorId($id);
        include "../vista/usuarios/editar.php";
        break;

    case "actualizar":
        requireAdmin();

        $id = $_POST["id"];
        $usuario->actualizar($id, $_POST["nombre"], $_POST["correo"], $_POST["rol"]);

        header("Location: UsuarioController.php?action=listar");
        break;

    case "eliminar":
        requireAdmin();
        $usuario->eliminar($_GET["id"]);
        header("Location: UsuarioController.php?action=listar");
        break;

    default:
        header("Location: UsuarioController.php?action=listar");
        break;
}
?>