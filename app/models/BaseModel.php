<?php
// src/Models/BaseModel.php

namespace App\Models;

use App\Config\Database;
use PDO;

abstract class BaseModel {
    protected $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    /**
     * Sanitiza una cadena para evitar XSS.
     */
    protected function sanitize($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Ejecuta una consulta segura con parámetros.
     */
    protected function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
