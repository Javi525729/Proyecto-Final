<?php
// ── API AJAX: consultar y editar eventos ─────────────────────────────────────
// Este endpoint responde en JSON. Lo consume public/js/eventos.js con fetch().
// Reutiliza el mismo modelo (EventoModelo) que usa el resto de la app MVC,
// así que sigue siendo la misma fuente de datos y la misma validación.

session_start();
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../modelo/EventoModelo.php";

// Protegido: solo usuarios con sesión activa pueden usar la API
if (!isset($_SESSION["usuario"])) {
    http_response_code(401);
    echo json_encode(["ok" => false, "mensaje" => "No has iniciado sesión."]);
    exit;
}

$accion = $_GET["accion"] ?? $_POST["accion"] ?? "";

switch ($accion) {

    // ── CONSULTAR: un evento por id (usado por "Ver" y para precargar "Editar") ──
    case "obtener":
        $id = (int) ($_GET["id"] ?? 0);
        $evento = EventoModelo::obtenerEventoPorId($id);

        if (!$evento) {
            http_response_code(404);
            echo json_encode(["ok" => false, "mensaje" => "Evento no encontrado."]);
            exit;
        }

        echo json_encode(["ok" => true, "evento" => $evento]);
        break;

    // ── CONSULTAR: listado completo (para refrescar la tabla sin recargar) ──────
    case "listar":
        $eventos = EventoModelo::obtenerEventos();
        echo json_encode(["ok" => true, "eventos" => $eventos]);
        break;

    // ── EDITAR: actualiza un evento y responde con el evento ya actualizado ─────
    case "actualizar":
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo json_encode(["ok" => false, "mensaje" => "Método no permitido."]);
            exit;
        }

        $id = (int) ($_POST["id"] ?? 0);

        if (!$id || !EventoModelo::obtenerEventoPorId($id)) {
            http_response_code(404);
            echo json_encode(["ok" => false, "mensaje" => "Evento no encontrado."]);
            exit;
        }

        $datos = [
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
            "costo"          => trim($_POST["costo"] ?? "") ?: "Gratuito",
            "organizador"    => trim($_POST["organizador"] ?? ""),
            "telefono"       => trim($_POST["telefono"] ?? ""),
            "email_contacto" => trim($_POST["email_contacto"] ?? ""),
            "requisitos"     => trim($_POST["requisitos"] ?? ""),
        ];

        if ($datos["nombre"] === "" || $datos["fecha"] === "" || $datos["lugar"] === "") {
            http_response_code(422);
            echo json_encode(["ok" => false, "mensaje" => "Nombre, fecha y lugar son obligatorios."]);
            exit;
        }

        EventoModelo::actualizarEvento($id, $datos);
        $actualizado = EventoModelo::obtenerEventoPorId($id);

        echo json_encode(["ok" => true, "mensaje" => "Evento actualizado correctamente.", "evento" => $actualizado]);
        break;

    default:
        http_response_code(400);
        echo json_encode(["ok" => false, "mensaje" => "Acción no reconocida."]);
        break;
}
