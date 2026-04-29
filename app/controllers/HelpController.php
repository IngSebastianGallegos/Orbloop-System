<?php

namespace App\Controllers;

use App\Middlewares\AuthMiddleware;

class HelpController
{
    public function index()
    {
        AuthMiddleware::checkAdmin();
        
        $title = "Manual de Usuario";
        
        // Cargar vista
        require_once __DIR__ . '/../../resources/views/layouts/header.php';
        require_once __DIR__ . '/../../resources/views/admin/help/manual.php';
        require_once __DIR__ . '/../../resources/views/layouts/footer.php';
    }
}
