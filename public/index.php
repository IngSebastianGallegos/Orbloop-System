<?php
// /public/index.php
// Entry point to MVC Application

session_start();

// Environment-led configuration loaded via config.php below

// Base Path Definition
define('BASE_PATH', dirname(__DIR__));

// Autoloader Core
if(file_exists(BASE_PATH . '/app/autoload.php')) {
    require_once BASE_PATH . '/app/autoload.php';
}

// Config Loader
if(file_exists(BASE_PATH . '/config.php')) {
    require_once BASE_PATH . '/config.php';
} elseif(file_exists(BASE_PATH . '/config/config.php')) {
    require_once BASE_PATH . '/config/config.php';
}

// Load Router
use App\Helpers\Router;

// Definiendo todas las rutas web
require_once BASE_PATH . '/routes/web.php';

// Dispatch del Request MVC
Router::dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
