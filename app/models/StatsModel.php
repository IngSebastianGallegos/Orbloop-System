<?php
// src/Models/StatsModel.php

namespace App\Models;

use PDO;

class StatsModel extends BaseModel {

    /**
     * Obtiene métricas clave para el resumen del dashboard.
     */
    public function getSummary() {
        return [
            'total_clientes' => $this->query("SELECT COUNT(*) FROM clientes")->fetchColumn(),
            'citas_hoy' => $this->query("SELECT COUNT(*) FROM citas WHERE fecha = CURDATE()")->fetchColumn(),
            'puntos_totales' => $this->query("SELECT SUM(puntos_acumulados) FROM clientes")->fetchColumn() ?: 0,
            'citas_pendientes' => $this->query("SELECT COUNT(*) FROM citas WHERE estado = 'Pendiente' AND fecha >= CURDATE()")->fetchColumn(),
        ];
    }
    
    /**
     * Listado de actividad reciente.
     */
    public function getRecentActivity($limit = 5) {
        $sql = "SELECT c.*, cl.nombre as cliente_nombre, co.nombre as colaborador_nombre 
                FROM citas c 
                JOIN clientes cl ON c.cliente_id = cl.id 
                LEFT JOIN colaboradores co ON c.colaborador_id = co.id 
                ORDER BY c.created_at DESC LIMIT " . (int)$limit;
        return $this->query($sql)->fetchAll();
    }

    /**
     * Clientes más leales.
     */
    public function getTopLoyalty($limit = 10) {
        $sql = "SELECT id, nombre, email, puntos_acumulados, tipo_tarjeta 
                FROM clientes ORDER BY puntos_acumulados DESC LIMIT " . (int)$limit;
        return $this->query($sql)->fetchAll();
    }

    /**
     * Historial de canjes.
     */
    public function getRedemptionHistory($limit = 50) {
        $sql = "SELECT c.*, cl.nombre as cliente_nombre 
                FROM canjes c 
                JOIN clientes cl ON c.cliente_id = cl.id 
                ORDER BY c.fecha DESC LIMIT " . (int)$limit;
        return $this->query($sql)->fetchAll();
    }

    /**
     * Métricas de desempeño/responsabilidad de un cliente específico.
     */
    public function getClientStats($clientId) {
        $sql = "SELECT 
            COUNT(CASE WHEN estado = 'Completada' THEN 1 END) as completadas,
            COUNT(CASE WHEN estado = 'Cancelada' THEN 1 END) as canceladas,
            COUNT(CASE WHEN estado = 'Cancelada' AND canceled_at > DATE_SUB(CONCAT(fecha, ' ', hora), INTERVAL 2 HOUR) THEN 1 END) as tardias
            FROM citas WHERE cliente_id = ?";
        return $this->query($sql, [$clientId])->fetch();
    }

    /**
     * Obtiene todos los eventos de auditoría de un cliente.
     */
    public function getClientLogs($clientId) {
        return $this->query("SELECT * FROM historial_eventos WHERE cliente_id = ? ORDER BY created_at DESC", [$clientId])->fetchAll();
    }

    /**
     * Cuenta el total de canjes realizados en el sistema.
     */
    public function getTotalRedemptions() {
        return $this->query("SELECT COUNT(*) FROM canjes")->fetchColumn() ?: 0;
    }
}
