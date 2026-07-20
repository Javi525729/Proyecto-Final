<?php
session_start();

require_once __DIR__ . "/controlador/AuthControlador.php";
require_once __DIR__ . "/controlador/EventoControlador.php";

$accion = $_GET["accion"] ?? "listar";

switch ($accion) {

    // ── Autenticación ────────────────────────────────────────────
    case "login":
        AuthControlador::mostrarLogin();
        break;

    case "validarLogin":
        AuthControlador::validarLogin();
        break;

    case "logout":
        AuthControlador::cerrarSesion();
        break;

    // ── CRUD de eventos ──────────────────────────────────────────
    case "crear":
        EventoControlador::mostrarCrear();
        break;

    case "guardarCrear":
        EventoControlador::guardarCrear();
        break;

    case "editar":
        EventoControlador::mostrarEditar();
        break;

    case "guardarEditar":
        EventoControlador::guardarEditar();
        break;

    case "eliminar":
        EventoControlador::eliminar();
        break;

    case "detalle":
        EventoControlador::detalle();
        break;

    case "listar":
    default:
        EventoControlador::listar();
        break;
}
