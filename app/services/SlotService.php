<?php
// src/Services/SlotService.php

namespace App\Services;

class SlotService {
    private $config;

    public function __construct($config) {
        $this->config = $config;
    }

    /**
     * Genera los horarios disponibles (slots) para una fecha específica, filtrando los ocupados.
     */
    public function getAvailableSlots($date, $busySlots = []) {
        $today = date('Y-m-d');
        
        // Si la fecha solicitada es anterior a hoy, no hay disponibilidad
        if ($date < $today) {
            return [];
        }

        $start = strtotime($this->config['hora_inicio'] ?? '09:00');
        $end = strtotime($this->config['hora_fin'] ?? '18:00');
        $lunchStart = strtotime($this->config['almuerzo_inicio'] ?? '13:00');
        $lunchEnd = strtotime($this->config['almuerzo_fin'] ?? '14:00');
        $interval = ($this->config['intervalo_citas'] ?? 30) * 60; // s

        $slots = [];
        $current = $start;
        $now = time();

        while ($current < $end) {
            // Saltarse hora de almuerzo
            if ($current >= $lunchStart && $current < $lunchEnd) {
                $current = $lunchEnd;
                continue;
            }

            $timeStr = date('H:i', $current);
            
            // Si la fecha es hoy, no mostrar horas pasadas (Margen de 15 min)
            if ($date === $today) {
                $slotTimestamp = strtotime("$today $timeStr");
                if ($slotTimestamp < ($now + 900)) {
                    $current += $interval;
                    continue;
                }
            }

            // Filtrar ocupados
            if (!in_array($timeStr, $busySlots)) {
                $slots[] = $timeStr;
            }
            
            $current += $interval;
        }
        return $slots;
    }

    /**
     * Verifica si un día es laboral según la configuración.
     */
    public function isWorkDay($date) {
        $dayOfWeek = date('w', strtotime($date));
        $workDays = explode(',', $this->config['dias_laborales'] ?? '1,2,3,4,5,6');
        return in_array($dayOfWeek, $workDays);
    }
}
