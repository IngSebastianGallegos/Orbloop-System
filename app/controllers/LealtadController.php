<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;


class LealtadController {
    public function index() {
        global $global_config, $brand_config;
        // lealtad.php - Gestión de Lealtad Premium
        require_once __DIR__ . '/../../resources/views/admin/lealtad.php';
    }
}