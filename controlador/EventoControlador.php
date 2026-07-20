<?php
require_once __DIR__ . "/../modelo/EventoModelo.php";
require_once __DIR__ . "/AuthControlador.php";

class EventoControlador
{
    // ── LISTAR (menú principal, protegido) ───────────────────────
    public static function listar()
    {
        AuthControlador::requerirSesion();
        $eventos = EventoModelo::obtenerEventos();
        require __DIR__ . "/../vista/evento/listar.php";
    }

    // ── VER DETALLE ───────────────────────────────────────────────
    public static function detalle()
    {
        AuthControlador::requerirSesion();
        $id = $_GET["id"] ?? null;
        $evento = $id ? EventoModelo::obtenerEventoPorId($id) : false;

        if (!$evento) {
            $_SESSION["mensaje"] = "El evento solicitado no existe.";
            $_SESSION["mensaje_tipo"] = "danger";
            header("Location: index.php?accion=listar");
            exit;
        }

        require __DIR__ . "/../vista/evento/detalle.php";
    }

    // ── MOSTRAR FORMULARIO DE CREACIÓN ──────────────────────────────
    public static function mostrarCrear()
    {
        AuthControlador::requerirSesion();
        require __DIR__ . "/../vista/evento/crear.php";
    }

    // ── GUARDAR NUEVO EVENTO (POST) ─────────────────────────────────
    public static function guardarCrear()
    {
        AuthControlador::requerirSesion();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $datos = self::datosDesdeFormulario();
            $nuevoId = EventoModelo::crearEvento($datos);

            $_SESSION["mensaje"] = "Evento creado correctamente.";
            $_SESSION["mensaje_tipo"] = "success";
            header("Location: index.php?accion=detalle&id=" . $nuevoId);
            exit;
        }

        header("Location: index.php?accion=crear");
        exit;
    }

    // ── MOSTRAR FORMULARIO DE EDICIÓN ───────────────────────────────
    public static function mostrarEditar()
    {
        AuthControlador::requerirSesion();
        $id = $_GET["id"] ?? null;
        $evento = $id ? EventoModelo::obtenerEventoPorId($id) : false;

        if (!$evento) {
            $_SESSION["mensaje"] = "El evento solicitado no existe.";
            $_SESSION["mensaje_tipo"] = "danger";
            header("Location: index.php?accion=listar");
            exit;
        }

        require __DIR__ . "/../vista/evento/editar.php";
    }

    // ── GUARDAR EDICIÓN (POST) ──────────────────────────────────────
    public static function guardarEditar()
    {
        AuthControlador::requerirSesion();

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = (int) ($_POST["id"] ?? 0);
            $datos = self::datosDesdeFormulario();
            EventoModelo::actualizarEvento($id, $datos);

            $_SESSION["mensaje"] = "Evento actualizado correctamente.";
            $_SESSION["mensaje_tipo"] = "success";
            header("Location: index.php?accion=detalle&id=" . $id);
            exit;
        }

        header("Location: index.php?accion=listar");
        exit;
    }

    // ── ELIMINAR ──────────────────────────────────────────────────
    public static function eliminar()
    {
        AuthControlador::requerirSesion();
        $id = $_GET["id"] ?? null;

        if ($id) {
            EventoModelo::eliminarEvento($id);
            $_SESSION["mensaje"] = "Evento eliminado correctamente.";
            $_SESSION["mensaje_tipo"] = "success";
        }

        header("Location: index.php?accion=listar");
        exit;
    }

    // ── Helper: arma el arreglo de datos desde $_POST ───────────────
    private static function datosDesdeFormulario()
    {
        return [
            "nombre"         => trim($_POST["nombre"] ?? ""),
            "descripcion"    => trim($_POST["descripcion"] ?? ""),
            "categoria"      => $_POST["categoria"] ?? "",
            "estado"         => $_POST["estado"] ?? "",
            "fecha"          => $_POST["fecha"] ?? "",
            "hora_inicio"    => $_POST["hora_inicio"] ?? "",
            "hora_fin"       => $_POST["hora_fin"] ?: null,
            "lugar"          => trim($_POST["lugar"] ?? ""),
            "direccion"      => trim($_POST["direccion"] ?? ""),
            "cupo"           => (int) ($_POST["cupo"] ?? 0),
            "inscritos"      => (int) ($_POST["inscritos"] ?? 0),
            "costo"          => trim($_POST["costo"] ?? "") ?: "Gratuito",
            "organizador"    => trim($_POST["organizador"] ?? ""),
            "telefono"       => trim($_POST["telefono"] ?? ""),
            "email_contacto" => trim($_POST["email_contacto"] ?? ""),
            "requisitos"     => trim($_POST["requisitos"] ?? ""),
        ];
    }
}
