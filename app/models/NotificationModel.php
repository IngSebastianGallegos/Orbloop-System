<?php
// src/Models/NotificationModel.php

namespace App\Models;

class NotificationModel extends BaseModel {

    /**
     * Crea una nueva notificación en el sistema.
     */
    public function create($type, $message) {
        $sql = "INSERT INTO notificaciones (tipo, mensaje, leida) VALUES (?, ?, 0)";
        return $this->query($sql, [$type, $message]);
    }

    /**
     * Obtiene todas las notificaciones pendientes de lectura.
     */
    public function getUnread() {
        return $this->query("SELECT * FROM notificaciones WHERE leida = 0 ORDER BY created_at DESC")->fetchAll();
    }
    
    /**
     * Obtiene el historial reciente de notificaciones.
     */
    public function getRecent($limit = 20) {
        $sql = "SELECT * FROM notificaciones ORDER BY created_at DESC LIMIT " . (int)$limit;
        return $this->query($sql)->fetchAll();
    }
    
    /**
     * Cuenta cuántas notificaciones hay sin leer.
     */
    public function countUnread() {
        return $this->query("SELECT COUNT(*) FROM notificaciones WHERE leida = 0")->fetchColumn();
    }

    /**
     * Marca todas las notificaciones actuales como leídas.
     */
    public function markAllAsRead() {
        return $this->query("UPDATE notificaciones SET leida = 1 WHERE leida = 0");
    }
}
