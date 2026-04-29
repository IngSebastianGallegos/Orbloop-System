<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;
use App\Models\StatsModel;


class CanjesController {
    public function index() {
        global $global_config, $brand_config;
        // canjes.php - Historial de Recompensas (Refactorizado)
 

// Inicialización de Modelo Modular
$statsModel = new StatsModel();

// Extracción de datos (Business Logic)
$canjes = $statsModel->getRedemptionHistory(500);
        require_once __DIR__ . '/../../resources/views/admin/canjes.php';
    }
}