<?php
require_once __DIR__ . "/../config/Conexion.php";

class EventoModelo
{
    // ── READ: todos los eventos ──────────────────────────────────
    public static function obtenerEventos()
    {
        $pdo = Conexion::conectar();
        $sql = "SELECT * FROM eventos ORDER BY fecha ASC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ── READ: un solo evento por id ──────────────────────────────
    public static function obtenerEventoPorId($id)
    {
        $pdo = Conexion::conectar();
        $sql = "SELECT * FROM eventos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC); // false si no existe
    }

    // ── CREATE ────────────────────────────────────────────────────
    public static function crearEvento($datos)
    {
        $pdo = Conexion::conectar();
        $sql = "INSERT INTO eventos
                (nombre, descripcion, categoria, estado, fecha, hora_inicio, hora_fin,
                 lugar, direccion, cupo, inscritos, costo, organizador, telefono, email_contacto, requisitos)
                VALUES
                (:nombre, :descripcion, :categoria, :estado, :fecha, :hora_inicio, :hora_fin,
                 :lugar, :direccion, :cupo, :inscritos, :costo, :organizador, :telefono, :email_contacto, :requisitos)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":nombre"         => $datos["nombre"],
            ":descripcion"    => $datos["descripcion"],
            ":categoria"      => $datos["categoria"],
            ":estado"         => $datos["estado"],
            ":fecha"          => $datos["fecha"],
            ":hora_inicio"    => $datos["hora_inicio"],
            ":hora_fin"       => $datos["hora_fin"],
            ":lugar"          => $datos["lugar"],
            ":direccion"      => $datos["direccion"],
            ":cupo"           => $datos["cupo"],
            ":inscritos"      => $datos["inscritos"] ?? 0,
            ":costo"          => $datos["costo"],
            ":organizador"    => $datos["organizador"],
            ":telefono"       => $datos["telefono"],
            ":email_contacto" => $datos["email_contacto"],
            ":requisitos"     => $datos["requisitos"],
        ]);
        return $pdo->lastInsertId();
    }

    // ── UPDATE ────────────────────────────────────────────────────
    public static function actualizarEvento($id, $datos)
    {
        $pdo = Conexion::conectar();
        $sql = "UPDATE eventos SET
                    nombre = :nombre,
                    descripcion = :descripcion,
                    categoria = :categoria,
                    estado = :estado,
                    fecha = :fecha,
                    hora_inicio = :hora_inicio,
                    hora_fin = :hora_fin,
                    lugar = :lugar,
                    direccion = :direccion,
                    cupo = :cupo,
                    costo = :costo,
                    organizador = :organizador,
                    telefono = :telefono,
                    email_contacto = :email_contacto,
                    requisitos = :requisitos
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ":nombre"         => $datos["nombre"],
            ":descripcion"    => $datos["descripcion"],
            ":categoria"      => $datos["categoria"],
            ":estado"         => $datos["estado"],
            ":fecha"          => $datos["fecha"],
            ":hora_inicio"    => $datos["hora_inicio"],
            ":hora_fin"       => $datos["hora_fin"],
            ":lugar"          => $datos["lugar"],
            ":direccion"      => $datos["direccion"],
            ":cupo"           => $datos["cupo"],
            ":costo"          => $datos["costo"],
            ":organizador"    => $datos["organizador"],
            ":telefono"       => $datos["telefono"],
            ":email_contacto" => $datos["email_contacto"],
            ":requisitos"     => $datos["requisitos"],
            ":id"             => $id,
        ]);
    }

    // ── DELETE ────────────────────────────────────────────────────
    public static function eliminarEvento($id)
    {
        $pdo = Conexion::conectar();
        $sql = "DELETE FROM eventos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
