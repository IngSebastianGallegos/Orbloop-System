<?php
namespace App\Middlewares;

use App\Helpers\Response;

class AuthMiddleware {
    /**
     * Verifica si el usuario administrador está autenticado.
     * Si no, lo redirige al login.
     */
    public static function checkAdmin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['admin_auth']) || $_SESSION['admin_auth'] !== true) {
            Response::redirect("/login?type=admin&error=session_required");
        }
    }

    /**
     * Verifica si el cliente está identificado.
     */
    public static function checkClient() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['client_id'])) {
            Response::redirect("/login");
        }
    }
}
