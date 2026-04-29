<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;

use App\Middlewares\AuthMiddleware;

class CitasController {
    public function index() {
        global $global_config;
        AuthMiddleware::checkAdmin();
        
        $appointmentModel = new AppointmentModel();

        $view_mode = $_GET['view'] ?? 'hoy';
        $view_date = $_GET['date'] ?? date('Y-m-d');

        if ($view_mode == 'hoy') {
            $citas_espera = $appointmentModel->getWaitingToday($view_date);
            $citas_atendidos = $appointmentModel->getServedToday($view_date);
            $citas = []; 
        } elseif ($view_mode == 'proximas') {
            $citas = $appointmentModel->getUpcoming();
            $citas_espera = [];
            $citas_atendidos = [];
        } else {
            $citas = $appointmentModel->getHistory(50);
            $citas_espera = [];
            $citas_atendidos = [];
        }

        $clientes_lista = $appointmentModel->getClientsList();
        $servicios_lista = $appointmentModel->getServicesList();
        $colaboradores_lista = $appointmentModel->getStaffList();
        $vencidas_count = $appointmentModel->countOverdue();

        require_once __DIR__ . '/../../resources/views/admin/citas.php';
    }

    /**
     * Procesa acciones de citas (Registrar, Finalizar, Cancelar, Confirmar)
     */
    public function handleAction() {
        global $global_config;
        AuthMiddleware::checkAdmin();

        $appointmentController = new AppointmentController($global_config);
        $method = $_SERVER['REQUEST_METHOD'];

        if ($method === 'POST') {
            $action = $_POST['action'] ?? '';
            $redirect = (strpos($_SERVER['HTTP_REFERER'] ?? '', 'dashboard') !== false) ? '/dashboard' : '/citas';

            if ($action == 'add_appointment') {
                $clienteId = $_POST['cliente_id'] ?? '';
                if (empty($clienteId)) {
                    $clienteSearch = $_POST['cliente_search'] ?? '';
                    $clienteId = trim(explode(' - ', $clienteSearch)[0]);
                }
                if (!is_numeric($clienteId)) Response::redirect($redirect, '', "Error: No se ha seleccionado un cliente válido.");

                $res = $appointmentController->book($clienteId, $_POST);
                if ($res['success'] && isset($_POST['complete_now'])) {
                    $appointmentController->complete($res['id']);
                    Response::redirect("/dashboard?ticket_id=" . $res['id'], "Cita registrada y completada");
                }
                Response::redirect($redirect, $res['success'] ? $res['message'] : '', $res['success'] ? '' : $res['error']);

            } elseif ($action == 'complete_appointment') {
                $res = $appointmentController->complete($_POST['id'], $_POST['premio_id'] ?? null);
                $return = $_POST['return_to'] ?? '/dashboard';
                $return = str_replace(['../dashboard.php', '../citas.php'], ['/dashboard', '/citas'], $return);
                $sep = (strpos($return, '?') !== false) ? '&' : '?';
                Response::redirect($return . $sep . "ticket_id=" . $_POST['id'], $res['success'] ? $res['message'] : '', $res['success'] ? '' : $res['error']);
            }
        } else {
            // Acciones vía GET (Quick actions)
            if (isset($_GET['complete_id'])) {
                $res = $appointmentController->complete($_GET['complete_id']);
            } elseif (isset($_GET['cancel_id'])) {
                $res = $appointmentController->cancel($_GET['cancel_id']);
            } elseif (isset($_GET['confirm_id'])) {
                $res = $appointmentController->confirmByAdmin($_GET['confirm_id']);
            }
            Response::redirect("/citas", $res['success'] ? $res['message'] : '', $res['success'] ? '' : $res['error']);
        }
    }

    /**
     * API: Retorna slots disponibles para una fecha y colaborador
     */
    public function getSlots() {
        global $global_config;
        
        $fecha = $_GET['fecha'] ?? date('Y-m-d');
        $colaborador_id = $_GET['colaborador_id'] ?? null;

        if (!$colaborador_id) Response::json(['slots' => [], 'error' => 'No staff selected'], 400);

        try {
            $appointmentModel = new AppointmentModel();
            $slotService = new \App\Services\SlotService($global_config);

            $busy = $appointmentModel->getBusySlots($fecha, $colaborador_id);
            $slots = $slotService->getAvailableSlots($fecha, $busy);

            Response::json([
                'slots' => $slots,
                'format' => $global_config['format_time'] ?? '24h'
            ]);
        } catch (\Exception $e) {
            Response::json(['slots' => [], 'error' => $e->getMessage()], 500);
        }
    }
}