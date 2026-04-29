<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;
use App\Helpers\MailHelper;

class RegistroController
{
    public function index()
    {
        global $global_config, $brand_config;
        // registro.php - Registro de Clientes Modular


        $error = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                $error = "Token de seguridad inválido. Recarga la página.";
            } elseif (!isset($_POST['terminos'])) {
                $error = "Debes aceptar los términos y condiciones.";
            } else {
                $clientModel = new ClientModel();
                $res = $clientModel->register($_POST, $global_config);

                if ($res['success']) {
                    Response::redirect("/mi_tarjeta?id=" . $res['id'] . "&new=1");
                } else {
                    $error = $res['error'];
                }
            }
        }

        require_once __DIR__ . '/../../resources/views/client/registro.php';
    }
}