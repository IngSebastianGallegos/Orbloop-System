<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;
use App\Models\StatsModel;


class HistorialClienteController {
    public function index() {
        global $global_config, $brand_config;
        // historial_cliente.php - Auditoría de Cliente Modular
 

$clientId = $_GET['id'] ?? null;
if (!$clientId) Response::redirect('/clientes');

$clientModel = new ClientModel();
$statsModel = new StatsModel();

// 1. Datos del Cliente
$cl = $clientModel->getAll($clientId);
$cl = !empty($cl) ? $cl[0] : null;
if (!$cl) Response::redirect('/clientes');

// 2. Inteligencia de Responsabilidad
$stats = $statsModel->getClientStats($clientId);
$logs_lista = $statsModel->getClientLogs($clientId);
        require_once __DIR__ . '/../../resources/views/client/historial_cliente.php';
    }
}