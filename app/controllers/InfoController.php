<?php
namespace App\Controllers;
use App\Models\ConfigModel;

class InfoController {
    public function index() {
        global $global_config, $brand_config;
        require_once __DIR__ . '/../../resources/views/info.php';
    }

    public function terminos() {
        global $global_config, $brand_config;
        require_once __DIR__ . '/../../resources/views/legal/terminos.php';
    }

    public function privacidad() {
        global $global_config, $brand_config;
        require_once __DIR__ . '/../../resources/views/legal/privacidad.php';
    }
}
