<?php
require_once __DIR__ . "/../config/Conexion.php";

class UsuarioModelo
{
    public static function validarCredenciales($correo, $password)
    {
        $pdo = Conexion::conectar();
        $sql = "SELECT id, nombre, correo, rol FROM usuarios WHERE correo = :correo AND password = :password";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":correo", $correo);
        $stmt->bindParam(":password", $password);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC); // false si no hay coincidencia
    }
}
