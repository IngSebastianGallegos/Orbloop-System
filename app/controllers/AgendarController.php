<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;
use App\Controllers\AppointmentController;
use App\Services\SlotService;


class AgendarController {
    public function index() {
        global $global_config, $brand_config;
        // agendar.php - Agendamiento Profesional (Refactorizado)


$clientId = $_GET['cliente_id'] ?? $_POST['cliente_id'] ?? null;
if (!$clientId) Response::redirect('/registro');

$error_msg = "";
$clientModel = new ClientModel();
$cliente = $clientModel->findById($clientId);

if (!$cliente) {
    $error_msg = "No se ha podido identificar al cliente #$clientId. Por favor, asegúrese de haber iniciado sesión desde su tarjeta digital.";
}

// Inicialización de Componentes
$appointmentModel = new AppointmentModel();
$configModel = new ConfigModel();
$appointmentController = new AppointmentController($global_config);
$slotService = new SlotService($global_config);

$success_msg = "";
// No sobrescribir $error_msg si ya se detectó que no hay cliente

// 1. Catálogos para la UI (Modulados)
$servicios_lista = $appointmentModel->getServicesList();
$colaboradores_lista = $appointmentModel->getStaffList();

// 2. Procesamiento de Reserva (Motor Atómico)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agendar'])) {
    $res = $appointmentController->book($clientId, $_POST);
    if ($res['success']) {
        $success_msg = $res['message'];
    } else {
        $error_msg = $res['error'];
    }
}

// 3. Orquestación de Horarios
$fecha_seleccionada = $_POST['fecha'] ?? $_GET['fecha'] ?? date('Y-m-d');
$slots = $slotService->getAvailableSlots($fecha_seleccionada);
$fecha_hoy = date('Y-m-d');

        require_once __DIR__ . '/../../resources/views/client/agendar.php';
    }
}