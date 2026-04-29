<?php
// src/Models/AppointmentModel.php

namespace App\Models;

use PDO;

class AppointmentModel extends BaseModel {

    /**
     * Obtiene una cita por su ID incluyendo nombres.
     */
    public function findById($id) {
        $sql = $this->getBaseSql() . " WHERE c.id = ?";
        return $this->query($sql, [$id])->fetch();
    }

    private function getBaseSql() {
        return "SELECT c.*, cl.nombre as cliente_nombre, cl.telefono as cliente_telefono, 
                       co.nombre as colaborador_nombre, s.icono as servicio_icono 
                FROM citas c 
                JOIN clientes cl ON c.cliente_id = cl.id 
                LEFT JOIN colaboradores co ON c.colaborador_id = co.id
                LEFT JOIN servicios s ON c.servicio = s.nombre";
    }

    /**
     * Obtiene citas en espera (Pendiente/Confirmada) para una fecha específica.
     */
    public function getWaitingToday($date) {
        $sql = $this->getBaseSql() . " WHERE c.fecha = ? AND c.estado IN ('Pendiente', 'Confirmada') ORDER BY c.hora ASC";
        return $this->query($sql, [$date])->fetchAll();
    }

    /**
     * Obtiene citas ya atendidas resultas para una fecha específica.
     */
    public function getServedToday($date) {
        $sql = $this->getBaseSql() . " WHERE c.fecha = ? AND c.estado IN ('Completada', 'Cancelada') ORDER BY c.hora DESC";
        return $this->query($sql, [$date])->fetchAll();
    }

    /**
     * Obtiene todas las citas futuras activas.
     */
    public function getUpcoming() {
        $sql = $this->getBaseSql() . " WHERE c.fecha > CURDATE() AND c.estado IN ('Pendiente', 'Confirmada') ORDER BY c.fecha ASC, c.hora ASC";
        return $this->query($sql)->fetchAll();
    }

    /**
     * Historial general de citas con límite.
     */
    public function getHistory($limit = 50) {
        $sql = $this->getBaseSql() . " ORDER BY c.fecha DESC, c.hora DESC LIMIT " . (int)$limit;
        return $this->query($sql)->fetchAll();
    }

    /**
     * Cuenta citas que han pasado su fecha pero no se han finalizado.
     */
    public function countOverdue() {
        return $this->query("SELECT COUNT(*) FROM citas WHERE fecha < CURDATE() AND estado IN ('Pendiente', 'Confirmada')")->fetchColumn();
    }

    // --- Métodos para Catálogos (Dropdowns) ---

    public function getClientsList() {
        return $this->query("SELECT id, nombre FROM clientes ORDER BY nombre ASC")->fetchAll();
    }

    public function getServicesList() {
        return $this->query("SELECT id, nombre, precio FROM servicios ORDER BY nombre ASC")->fetchAll();
    }

    public function getStaffList() {
        return $this->query("SELECT id, nombre, especialidad FROM colaboradores ORDER BY nombre ASC")->fetchAll();
    }

    /**
     * Obtiene las próximas citas de un cliente específico.
     */
    public function getClientAppointments($clientId, $limit = 3) {
        $sql = "SELECT c.*, co.nombre as colaborador_nombre 
                FROM citas c 
                LEFT JOIN colaboradores co ON c.colaborador_id = co.id 
                WHERE c.cliente_id = ? AND (c.estado = 'Pendiente' OR c.estado = 'Confirmada') 
                AND c.fecha >= CURDATE() 
                ORDER BY c.fecha ASC, c.hora ASC LIMIT " . (int)$limit;
        return $this->query($sql, [$clientId])->fetchAll();
    }

    /**
     * Obtiene las horas ya ocupadas para un colaborador en una fecha.
     */
    public function getBusySlots($date, $staffId) {
        return $this->query(
            "SELECT DATE_FORMAT(hora, '%H:%i') as hora 
             FROM citas 
             WHERE fecha = ? AND colaborador_id = ? 
             AND estado NOT IN ('Cancelada', 'Completada')", 
            [$date, $staffId]
        )->fetchAll(\PDO::FETCH_COLUMN);
    }
}
