<?php
require_once __DIR__ . "/../modelo/UsuarioModelo.php";

class AuthControlador
{
    // Muestra el formulario de login
    public static function mostrarLogin()
    {
        // Si ya hay sesión activa, redirige directo al menú principal
        if (isset($_SESSION["usuario"])) {
            header("Location: index.php?accion=listar");
            exit;
        }
        require __DIR__ . "/../vista/auth/login.php";
    }

    // Procesa el formulario (POST) y valida contra la base de datos
    public static function validarLogin()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $correo = trim($_POST["correo"] ?? "");
            $password = trim($_POST["password"] ?? "");

            if ($correo === "" || $password === "") {
                $_SESSION["error_login"] = "Debes ingresar correo y contraseña.";
                header("Location: index.php?accion=login");
                exit;
            }

            $usuario = UsuarioModelo::validarCredenciales($correo, $password);

            if (!$usuario) {
                $_SESSION["error_login"] = "Usuario o contraseña incorrectos.";
                header("Location: index.php?accion=login");
                exit;
            }

            // Credenciales correctas: creamos la variable de sesión
            $_SESSION["usuario"] = [
                "id"     => $usuario["id"],
                "nombre" => $usuario["nombre"],
                "correo" => $usuario["correo"],
                "rol"    => $usuario["rol"],
            ];

            $_SESSION["mensaje"] = "Bienvenido, " . $usuario["nombre"] . ".";
            $_SESSION["mensaje_tipo"] = "success";

            header("Location: index.php?accion=listar");
            exit;
        }

        header("Location: index.php?accion=login");
        exit;
    }

    // Cierra la sesión activa
    public static function cerrarSesion()
    {
        session_unset();
        session_destroy();

        // Nueva sesión solo para mostrar el mensaje de despedida en el login
        session_start();
        $_SESSION["mensaje"] = "Sesión cerrada correctamente.";
        $_SESSION["mensaje_tipo"] = "success";

        header("Location: index.php?accion=login");
        exit;
    }

    // Guard: corta la ejecución si no hay sesión activa
    public static function requerirSesion()
    {
        if (!isset($_SESSION["usuario"])) {
            header("Location: index.php?accion=login");
            exit;
        }
    }
}
