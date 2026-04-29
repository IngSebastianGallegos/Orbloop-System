<?php
// app/Controllers/LoginController.php

namespace App\Controllers;

use App\Models\ClientModel;
use App\Helpers\Response;
use App\Controllers\AuthController;

class LoginController {
    
    public function index() {
        global $global_config, $brand_config;
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Detectar si queremos forzar la vista de admin por URL (ej: /login?type=admin)
        $viewType = $_GET['type'] ?? 'client';

        // 1. Redirección Inteligente (Si ya están logueados)
        if (isset($_SESSION['admin_auth']) && $_SESSION['admin_auth'] === true) {
            Response::redirect("/dashboard");
        } elseif (isset($_SESSION['client_id'])) {
            $clientModel = new ClientModel();
            if ($clientModel->findById($_SESSION['client_id'])) {
                Response::redirect("/mi_tarjeta");
            } else {
                unset($_SESSION['client_id']);
            }
        }

        $error = "";

        // 2. Procesamiento de Login (POST)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $type = $_POST['auth_type'] ?? 'client';

            if ($type === 'admin') {
                // Lógica de Administrador
                $auth = new AuthController();
                $res = $auth->login($_POST['email'] ?? '', $_POST['password'] ?? '');
                if ($res['success']) {
                    Response::redirect("/dashboard");
                } else {
                    $error = $res['error'];
                }
            } else {
                // Lógica de Cliente
                $clientModel = new ClientModel();
                $cliente = $clientModel->identifyClient($_POST['telefono'] ?? '');
                if ($cliente) {
                    $_SESSION['client_id'] = $cliente['id']; // ¡CRÍTICO: Guardar sesión!
                    Response::redirect("/mi_tarjeta");
                } else {
                    $error = "No encontramos ninguna tarjeta con este teléfono.";
                }
            }
        }

        // 3. Renderizado de la vista unificada
        require_once __DIR__ . '/../../resources/views/auth/login.php';
    }
}
