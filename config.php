<?php
// config.php - Root Bootstrapper
// -------------------------------------------------
// Carga de autoloader, variables de entorno y
// configuración global de la aplicación.
// -------------------------------------------------

// 1. Autoloader & Environment (Modular Architecture)
require_once __DIR__ . '/app/autoload.php';
\App\Helpers\EnvLoader::load(__DIR__ . '/.env');

// 2. Placeholder for Error Reporting (Set after DB load)
$app_env = 'production'; 


// 2. Session Management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 3. CSRF Token Helper
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Genera una URL absoluta al proyecto (útil para XAMPP y subdirectorios).
 */
function url($path = '')
{
    // Calculamos la ruta base del proyecto de forma absoluta respecto al DOCUMENT_ROOT
    $projectRoot = str_replace('\\', '/', dirname(__FILE__));
    $documentRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);

    // La diferencia es nuestra ruta base de URL (ej: /Proyectos/TDP/PYTS/Orbloop)
    $basePath = str_replace($documentRoot, '', $projectRoot);
    $basePath = rtrim($basePath, '/');

    $path = ltrim($path, '/');
    return $basePath . '/' . $path;
}

/**
 * Genera un token CSRF para formularios.
 *
 * @return string
 */
function csrf_token(): string
{
    return $_SESSION['csrf_token'];
}

/**
 * Verifica un token CSRF recibido.
 *
 * @param string $token
 * @return bool
 */
function verify_csrf(string $token): bool
{
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

// 4. Centralized Database Connection
try {
    $pdo = \App\Config\Database::getConnection();

    // 5. Global Configuration Loader (Fetch all settings)
    $stmt_config = $pdo->prepare("SELECT * FROM configuracion WHERE id = 1");
    $stmt_config->execute();
    $global_config = $stmt_config->fetch();

    if (!$global_config) {
        throw new Exception("Configuración base no encontrada.");
    }

    // 6. Environment & Error Reporting (Database override)
    $app_env = $global_config['app_env'] ?? getenv('APP_ENV') ?? 'production';
    if ($app_env === 'development') {
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);
        error_reporting(E_ALL);
    } else {
        ini_set('display_errors', 0);
        ini_set('display_startup_errors', 0);
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
        ini_set('log_errors', 1);
        ini_set('error_log', __DIR__ . '/storage/logs/error.log');
    }

    // 7. Localization & Timezone
    $tz = $global_config['timezone'] ?? getenv('TIMEZONE') ?? 'America/Mexico_City';
    if (!@date_default_timezone_set($tz)) {
        date_default_timezone_set('America/Mexico_City');
    }

    // 7. Security Check: Active Installation
    if (basename($_SERVER['PHP_SELF']) !== 'install.php') {
        $stmt_users = $pdo->query("SELECT COUNT(*) FROM usuarios");
        if ($stmt_users->fetchColumn() == 0) {
            header("Location: install.php");
            exit();
        }
    }

    // 8. HTTP Security Headers (Dynamic & Secure for Multi-device)
    $currentHost = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $csp = "default-src 'self' $currentHost; " .
        "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.tailwindcss.com https://cdnjs.cloudflare.com https://unpkg.com; " .
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; " .
        "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; " .
        "img-src 'self' data: $currentHost https://images.unsplash.com; " .
        "media-src 'self' https:;";

    header("Content-Security-Policy: $csp");
    header("X-Content-Type-Options: nosniff");
    header("X-Frame-Options: SAMEORIGIN");
    header("Referrer-Policy: strict-origin-when-cross-origin");
    header("X-XSS-Protection: 1; mode=block");
    header("Strict-Transport-Security: max-age=31536000; includeSubDomains");

} catch (Exception $e) {
    error_log("BOOT_ERROR: " . $e->getMessage());

    if (basename($_SERVER['PHP_SELF']) !== 'install.php') {
        // Use the newly corrected absolute project path for redirections
        $base = str_replace('/public/index.php', '', $_SERVER['SCRIPT_NAME']);
        header("Location: " . $base . "/install.php");
        exit();
    }
}

// 9. Global Config Fallbacks (Maintain Compatibility)
if (empty($global_config) || !is_array($global_config)) {
    $global_config = [
        'nombre_negocio' => 'CDE Appointments',
        'moneda' => '$',
        'puntos_por_cita' => 10,
        'puntos_propaganda' => 5,
        'modo_lealtad' => 'puntos',
        'max_sellos' => 10,
    ];
}



// 10. Gestión Automática de Expiración de Sesión (Session Timeout)

// Solo validamos si hay alguien logueado Y no estamos ya en el login o registro
$current_path = $_SERVER['REQUEST_URI'];
$is_auth_page = (strpos($current_path, 'login') !== false || strpos($current_path, 'registro') !== false || $current_path === '/');

if (!$is_auth_page && (isset($_SESSION['admin_id']) || isset($_SESSION['client_id']))) {
    $now = time();
    $last_activity = $_SESSION['last_activity'] ?? $now;

    // Límites: Admin 90 min, Cliente 10 min
    $timeout = isset($_SESSION['admin_auth']) ? (90 * 60) : (10 * 60);

    if (($now - $last_activity) > $timeout) {
        session_unset();
        session_destroy();

        // Redirigir de forma segura
        $login_url = (function_exists('url')) ? url('/login?expired=1') : '/login?expired=1';
        header("Location: " . $login_url);
        exit;
    }

    $_SESSION['last_activity'] = $now;
}

// 11. Core Brand & Project Metadata (Consolidated JSON Loading)
$brand_json_path = __DIR__ . '/config/brand.json';
$brand_config = [];

if (file_exists($brand_json_path)) {
    $json_content = file_get_contents($brand_json_path);
    $brand_data = json_decode($json_content, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        $brand_config = $brand_data;
    }
}

// Fallbacks for critical missing data
if (empty($brand_config)) {
    $brand_config = [
        "project_info" => ["name" => "Orbloop", "version" => "1.0.0"],
        "integration_rules" => [
            "ui_footer_text" => "Powered by Orbloop System v1.0.0"
        ]
    ];
}

// 12. Dynamic Colors Integration (Database settings override JSON/Fallbacks)
$brand_config["colors"] = [
    "primary" => $global_config['color_primario'] ?? $brand_config['colors']['primary'] ?? "#4f46e5",
    "secondary" => $global_config['color_secundario'] ?? $brand_config['colors']['secondary'] ?? "#7c3aed",
    "accent" => $global_config['color_acento'] ?? $brand_config['colors']['accent'] ?? "#f59e0b",
    "surface" => $brand_config['colors']['surface'] ?? "#f8fafc",
    "text" => $brand_config['colors']['text'] ?? "#1e293b"
];

// Ensure the footer text is always available and prioritized correctly
if (empty($brand_config['integration_rules']['ui_footer_text'])) {
    $brand_config['integration_rules']['ui_footer_text'] = "© " . date('Y') . " " . ($global_config['nombre_negocio'] ?? 'Orbloop') . " - Sistema de Fidelización Digital";
}