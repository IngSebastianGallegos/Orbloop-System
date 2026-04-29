<?php
// src/Services/LoyaltyService.php

namespace App\Services;

class LoyaltyService {
    private $config;

    public function __construct($globalConfig) {
        $this->config = $globalConfig;
    }

    /**
     * Calcula los puntos a otorgar por una cita
     * @param float $servicePrice Precio del servicio (opcional para escalar a % )
     * @return int
     */
    public function calculatePoints($servicePrice = 0) {
        // Regla base: puntos por cita configurados
        return (int)($this->config['puntos_por_cita'] ?? 10);
    }

    /**
     * Verifica si un cliente puede canjear un premio
     * @param int $currentPoints Puntos actuales del cliente
     * @param int $requiredPoints Puntos requeridos por el premio
     * @return bool
     */
    public function canRedeem($currentPoints, $requiredPoints) {
        return $currentPoints >= $requiredPoints;
    }

    /**
     * Convierte puntos a sellos visuales para el modo tarjeta
     * @param int $points Puntos totales
     * @return int
     */
    public function pointsToStamps($points) {
        $valuePerStamp = $this->config['valor_sello_puntos'] ?? 100;
        return (int)floor($points / $valuePerStamp);
    }
}
