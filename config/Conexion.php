<?php
class Conexion
{
    private static $host = "127.0.0.1";
    private static $dbname = "unieventos";
    private static $user = "root";
    private static $pass = ""; // en XAMPP normalmente el password de root está vacío

    public static function conectar()
    {
        try {
            $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8";
            $pdo = new PDO($dsn, self::$user, self::$pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
