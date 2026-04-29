<?php
namespace App\Controllers;
use App\Models\ClientModel;
use App\Models\ConfigModel;
use App\Models\AppointmentModel;
use App\Helpers\Response;


class IndexController {
    public function index() {
        global $global_config, $brand_config;
        require_once __DIR__ . '/../../resources/views/index.php';
    }
}