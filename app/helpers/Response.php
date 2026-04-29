<?php
// src/Utils/Response.php

namespace App\Helpers;

class Response {
    /**
     * Redirige al usuario con mensajes sanitizados.
     * @param string $url URL de destino
     * @param string $msg Mensaje de éxito
     * @param string $error Mensaje de error
     */
    public static function redirect($url, $msg = '', $error = '') {
        $path = $url;
        
        // Handle absolute paths relative to project root in subdirectories (XAMPP)
        if (str_starts_with($url, '/')) {
            $path = url($url);
        }
        
        $params = [];
        
        if ($msg) $params['msg'] = $msg;
        if ($error) $params['error'] = $error;

        if (!empty($params)) {
            $sep = (strpos($url, '?') !== false) ? '&' : '?';
            $path .= $sep . http_build_query($params);
        }
        
        header("Location: $path");
        exit();
    }

    /**
     * Envía una respuesta JSON estandarizada para APIs.
     * @param mixed $data Datos a enviar
     * @param int $code Código de estado HTTP
     */
    public static function json($data, $code = 200) {
        if (!headers_sent()) {
            http_response_code($code);
            header('Content-Type: application/json');
        }
        echo json_encode($data);
        exit();
    }

    /**
     * Maneja errores críticos sin filtrar información técnica.
     * @param \Exception $e
     */
    public static function criticalError(\Exception $e) {
        error_log("CRITICAL_FAULT: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
        
        if (getenv('APP_ENV') === 'development') {
            self::json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        } else {
            self::json([
                'success' => false,
                'error' => 'Ha ocurrido un error interno. El administrador ha sido notificado.'
            ], 500);
        }
    }
}
