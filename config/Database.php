<?php
// config/Database.php

namespace App\Config;

use PDO;
use PDOException;

class Database {
    private static $instance = null;

    /**
     * Obtiene la instancia única de la conexión PDO (Singleton)
     * @return PDO
     */
    public static function getConnection() {
        if (self::$instance === null) {
            try {
                $host = getenv('DB_HOST') ?: 'localhost';
                $db   = getenv('DB_NAME') ?: 'orbloop_sys';
                $user = getenv('DB_USER') ?: 'root';
                $pass = getenv('DB_PASS') ?: '';
                $port = getenv('DB_PORT') ?: '3306';
                $charset = 'utf8mb4';

                $dsn = "mysql:host=$host;dbname=$db;port=$port;charset=$charset";
                
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false, // Seguridad: Prepares reales
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
                ];

                self::$instance = new PDO($dsn, $user, $pass, $options);
                
            } catch (PDOException $e) {
                // Registro silencioso para logs
                error_log("DATABASE_ERROR: " . $e->getMessage());
                
                // Re-lanzamos la excepción para que el llamador (config.php o install.php) la maneje
                throw $e;
            }
        }
        return self::$instance;
    }

    /**
     * Evita la clonación de la instancia
     */
    private function __clone() {}
}
