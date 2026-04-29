<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;
use App\Middlewares\AuthMiddleware;


class ClientesController {
    public function index() {
        global $global_config;
        AuthMiddleware::checkAdmin();
        $isAjax = isset($_GET['ajax']);

        $clientModel = new ClientModel();
        $configModel = new ConfigModel();

        $search = $_GET['search'] ?? '';
        $clientes = $clientModel->getAll($search);

        $premios_catalog = $configModel->getPrizes();
        $global_config_catalog = $configModel->getSettings();

        $modal_reopen = $_SESSION['modal_reopen'] ?? null;
        unset($_SESSION['modal_reopen']);

        require_once __DIR__ . '/../../resources/views/admin/clientes.php';
    }

    /**
     * Procesa acciones de clientes (Crear, Editar, Eliminar, Canjear)
     */
    public function handleAction() {
        global $global_config;
        AuthMiddleware::checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') Response::redirect('/clientes');
        if (!verify_csrf($_POST['csrf_token'] ?? '')) Response::redirect('/clientes', '', 'Token CSRF inválido.');

        $clientModel = new ClientModel();
        $action = $_POST['action'] ?? '';

        $res = ['success' => false, 'error' => 'Acción no válida'];

        if ($action == 'add_client') {
            $res = $clientModel->register($_POST, $global_config);
            if (!$res['success']) $_SESSION['modal_reopen'] = ['modal' => 'add', 'data' => $_POST];
        } elseif ($action == 'edit_client') {
            $res = $clientModel->update($_POST['client_id'], $_POST);
            if (!$res['success']) $_SESSION['modal_reopen'] = ['modal' => 'edit', 'data' => $_POST];
        } elseif ($action == 'delete_client') {
            $res = $clientModel->delete($_POST['client_id']);
        } elseif ($action == 'manual_redeem') {
            $res = $clientModel->redeem($_POST['client_id'], $_POST['premio_id'], $global_config);
        }

        Response::redirect("/clientes", $res['success'] ? ($res['message'] ?? "Operación exitosa") : '', $res['success'] ? '' : $res['error']);
    }

    /**
     * API: Retorna información detallada de un cliente
     */
    public function getInfo() {
        AuthMiddleware::checkAdmin();
        
        $clientIdOrPhone = $_GET['id'] ?? '';
        if (!$clientIdOrPhone) Response::json(['error' => 'ID no proporcionado'], 400);

        try {
            $clientModel = new ClientModel();
            $configModel = new ConfigModel();
            $appointmentModel = new AppointmentModel();

            $client = $clientModel->identifyClient($clientIdOrPhone);
            if (!$client) Response::json(['error' => 'Cliente no encontrado'], 200);

            $citaId = $_GET['cita_id'] ?? null;
            $nextApp = ($citaId) ? $appointmentModel->findById($citaId) : $clientModel->getNextAppointment($client['id']);

            if ($nextApp) {
                $client['cita_id'] = $nextApp['id'];
                $client['proxima_cita'] = date('d/m', strtotime($nextApp['fecha'])) . " - " . date('H:i', strtotime($nextApp['hora']));
                $client['servicio_cita'] = $nextApp['servicio'];
                $client['es_hoy'] = ($nextApp['fecha'] == date('Y-m-d'));
            } else {
                $client['proxima_cita'] = 'Sin cita';
                $client['servicio_cita'] = 'N/A';
            }

            $client['ultima_visita_fmt'] = $client['ultima_visita'] ? date('d/m/Y', strtotime($client['ultima_visita'])) : 'Nunca';

            $settings = $configModel->getSettings();
            $stampValue = $settings['valor_sello_puntos'] ?? 100;
            
            $client['visual_balance'] = ($client['tipo_tarjeta'] === 'sellos') ? floor($client['puntos_acumulados'] / $stampValue) : $client['puntos_acumulados'];
            $client['lista_premios'] = $clientModel->getRedeemablePrizes($client['puntos_acumulados'], $client['tipo_tarjeta'], $stampValue);
            $client['premios_disponibles'] = count($client['lista_premios']);

            Response::json($client);
        } catch (\Exception $e) {
            Response::json(['error' => $e->getMessage()], 500);
        }
    }
}