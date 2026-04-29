<?php
require_once __DIR__.'/../app/helpers/Router.php';
use App\Helpers\Router;

// Vistas Principales
Router::get('/', ['App\Controllers\IndexController', 'index']);
Router::post('/', ['App\Controllers\IndexController', 'index']);
Router::get('/dashboard', ['App\Controllers\DashboardController', 'index']);
Router::get('/clientes', ['App\Controllers\ClientesController', 'index']);
Router::get('/citas', ['App\Controllers\CitasController', 'index']);
Router::get('/configuracion', ['App\Controllers\ConfiguracionController', 'index']);
Router::get('/agendar', ['App\Controllers\AgendarController', 'index']);
Router::post('/agendar', ['App\Controllers\AgendarController', 'index']);
Router::get('/canjes', ['App\Controllers\CanjesController', 'index']);
Router::get('/historial_cliente', ['App\Controllers\HistorialClienteController', 'index']);
Router::get('/informacion', ['App\Controllers\InformacionController', 'index']);
Router::get('/lealtad', ['App\Controllers\LealtadController', 'index']);
Router::get('/login', ['App\Controllers\LoginController', 'index']);
Router::post('/login', ['App\Controllers\LoginController', 'index']);
Router::get('/mi_tarjeta', ['App\Controllers\MiTarjetaController', 'index']);
Router::get('/registro', ['App\Controllers\RegistroController', 'index']);
Router::post('/registro', ['App\Controllers\RegistroController', 'index']);
Router::get('/logout', ['App\Controllers\AuthController', 'logout']);
Router::get('/manual', ['App\Controllers\HelpController', 'index']);
Router::get('/info', ['App\Controllers\InfoController', 'index']);
Router::get('/terminos', ['App\Controllers\InfoController', 'terminos']);
Router::get('/privacidad', ['App\Controllers\InfoController', 'privacidad']);

// Nuevas Rutas de Acciones (Migradas de /actions)
Router::post('/api/citas/actions', ['App\Controllers\CitasController', 'handleAction']);
Router::get('/api/citas/actions', ['App\Controllers\CitasController', 'handleAction']);
Router::post('/api/clientes/actions', ['App\Controllers\ClientesController', 'handleAction']);
Router::post('/api/configuracion/actions', ['App\Controllers\ConfiguracionController', 'handleAction']);
Router::get('/api/configuracion/actions', ['App\Controllers\ConfiguracionController', 'handleAction']);

// Nuevas Rutas de API (Migradas de /api)
Router::get('/api/slots', ['App\Controllers\CitasController', 'getSlots']);
Router::get('/api/client-info', ['App\Controllers\ClientesController', 'getInfo']);
Router::post('/api/notifications/read', ['App\Controllers\DashboardController', 'markNotificationsRead']);
Router::get('/api/notifications/get', ['App\Controllers\DashboardController', 'getNotifications']);
