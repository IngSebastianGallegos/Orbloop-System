<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;
use App\Controllers\AppointmentController;


class MiTarjetaController {
    public function index() {
        global $global_config, $brand_config;
        
        // Evitar que el navegador guarde la tarjeta en caché (Privacidad total al salir)
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");

        // mi_tarjeta.php - Tarjeta Digital Refactorizada


if (session_status() === PHP_SESSION_NONE) session_start();

$loggedClientId = $_SESSION['client_id'] ?? null;
$isAdmin = isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true;

// SEGURIDAD: Solo permitimos ver la tarjeta si hay una sesión activa
if (!$loggedClientId && !$isAdmin) {
    Response::redirect('/login');
}

// Si es admin, puede ver cualquier tarjeta. Si es cliente, solo la suya.
$clientId = $isAdmin ? ($_GET['id'] ?? $loggedClientId) : $loggedClientId;

if (!$clientId) {
    Response::redirect('/login');
}

$clientModel = new ClientModel();
$configModel = new ConfigModel();
$appointmentController = new AppointmentController($global_config);

// 1. Orquestación de Acciones del Cliente (Modular)
if (isset($_GET['confirm_my_cita'])) {
    $res = $appointmentController->confirmByClient($_GET['confirm_my_cita'], $clientId);
    Response::redirect("/mi_tarjeta?id=$clientId", $res['success'] ? $res['message'] : '', $res['success'] ? '' : $res['error']);
}

if (isset($_GET['cancel_my_cita'])) {
    $res = $appointmentController->cancelByClient($_GET['cancel_my_cita'], $clientId);
    Response::redirect("/mi_tarjeta?id=$clientId", $res['success'] ? $res['message'] : '', $res['success'] ? '' : $res['error']);
}

// 2. Obtención de Datos Estricta (Por ID)
$cliente = $clientModel->findById($clientId);

if (!$cliente) {
    // Si el ID existe en la URL pero no en la base de datos, es un 404
    $errorController = new \App\Controllers\ErrorController();
    $errorController->show(404);
}

// 3. Preparación de UI
$premios_disp = $clientModel->getRedeemablePrizes(9999, $cliente['tipo_tarjeta'], 1); // Mock para mostrar catálogo completo
$premios_disp = $configModel->getPrizes(); // Mejor: obtener catálogo completo

$valor_sello = $global_config['valor_sello_puntos'] ?? 100;
$visualBalance = ($cliente['tipo_tarjeta'] == 'sellos') 
    ? floor($cliente['puntos_acumulados'] / $valor_sello) 
    : $cliente['puntos_acumulados'];


        require_once __DIR__ . '/../../resources/views/client/mi_tarjeta.php';
    }
}