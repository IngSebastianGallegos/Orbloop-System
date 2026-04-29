<?php
// app/Controllers/ErrorController.php

namespace App\Controllers;

class ErrorController {
    
    /**
     * Muestra una página de error personalizada.
     * @param int $code Código HTTP (404, 500, etc.)
     */
    public function show($code = 404) {
        http_response_code($code);
        
        // El helper url() está disponible globalmente via config.php
        // No cargamos header/footer porque es una página independiente (full-screen)
        require_once __DIR__ . '/../../resources/views/errors/error_page.php';
        exit();
    }
}
