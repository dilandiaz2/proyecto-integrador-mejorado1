<?php
/**
 * Clase Database
 * Maneja la conexion unica a la base de datos usando PDO.
 */
class Database {
    private static ?PDO $instancia = null;

    public static function getConexion(): PDO {
        if (self::$instancia === null) {
            $config = require __DIR__ . '/../../config/config.php';

            $puerto = $config['puerto'] ?? '3306';
            $dsn = "mysql:host={$config['host']};port={$puerto};dbname={$config['dbname']};charset=utf8mb4";

            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            // Algunos proveedores de hosting (Railway/Render) exigen conexion SSL/TLS
            if (!empty($config['ssl'])) {
                $opciones[PDO::MYSQL_ATTR_SSL_CA] = true;
                $opciones[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            }

            try {
                self::$instancia = new PDO($dsn, $config['usuario'], $config['password'], $opciones);
            } catch (PDOException $e) {
                die("Error de conexion a la base de datos: " . $e->getMessage());
            }
        }
        return self::$instancia;
    }
}
