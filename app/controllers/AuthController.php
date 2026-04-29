<?php
// src/Controllers/AuthController.php

namespace App\Controllers;
use App\Models\BaseModel;


use Exception;

class AuthController extends BaseModel {
    
    /**
     * Intenta autenticar a un usuario administrativo.
     */
    public function login($email, $password) {
        try {
            $sql = "SELECT * FROM usuarios WHERE email = ?";
            $stmt = $this->query($sql, [$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['admin_auth'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_name'] = $user['nombre'];
                return ['success' => true];
            }
            
            return ['success' => false, 'error' => "Credenciales incorrectas."];

        } catch (Exception $e) {
            return ['success' => false, 'error' => "Error del servidor."];
        }
    }

    /**
     * Cierra la sesión activa.
     */
    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $wasAdmin = isset($_SESSION['admin_auth']);
        
        session_unset();
        session_destroy();
        
        // Redirigir siempre al portal unificado tras cerrar sesión
        header("Location: " . url('/login'));
        exit();
    }
}
