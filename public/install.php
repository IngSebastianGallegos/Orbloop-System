<?php
/**
 * Master Installer Pro - Orbloop
 * Diseñado para despliegues rápidos y seguros.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$step = $_GET['step'] ?? 1;
$error = "";
$warning = "";
$success = false;
$base_path = rtrim(str_replace(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '', str_replace('\\', '/', dirname(__DIR__))), '/');

// 1. Cargar autoloader para utilidades y base de datos
require_once dirname(__DIR__) . '/app/autoload.php';

// 2. Si ya existe configuración y hay usuarios en DB, bloquear instalador para evitar sobrescrituras accidentales
if (file_exists(dirname(__DIR__) . '/.env')) {
    \App\Helpers\EnvLoader::load(dirname(__DIR__) . '/.env');
    try {
        $pdo_check = \App\Config\Database::getConnection();
        $stmt = $pdo_check->query("SELECT COUNT(*) FROM usuarios");
        if ($stmt && $stmt->fetchColumn() > 0) {
            // Protección Pro: No permitir reinstalación si ya hay un administrador.
            header("Location: " . $base_path . "/");
            exit();
        }
    } catch (Exception $e) {
        // Si falla la conexión, permitimos que el instalador siga para corregir el .env
    }
}

// PROCESAR PASO 1: Configuración de Base de Datos
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['setup_db'])) {
    $host = $_POST['db_host'];
    $user = $_POST['db_user'];
    $pass = $_POST['db_pass'];
    $name = $_POST['db_name'];
    $env_mode = $_POST['app_env'] ?? 'development';
    $confirm_overwrite = isset($_POST['confirm_overwrite']) && $_POST['confirm_overwrite'] == '1';

    try {
        // 1. Probar conexión al servidor (sin base de datos aún)
        $pdo = new PDO("mysql:host=$host", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // 2. Expert Check: ¿Ya existe la base de datos?
        $stmt = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$name'");
        $db_exists = $stmt->fetch();

        if ($db_exists && !$confirm_overwrite) {
            $warning = "La base de datos <strong>`$name`</strong> ya existe en el servidor. Al continuar, todas las tablas existentes serán eliminadas y reemplazadas por una instalación limpia.";
            // Mantener valores para el reintento
            $_SESSION['pending_db'] = ['host' => $host, 'user' => $user, 'pass' => $pass, 'name' => $name];
        } else {
            // 3. Crear base de datos
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
            $pdo->exec("USE `$name`;");

            // 4. Importación del Esquema Limpio
            $sql_path = dirname(__DIR__) . '/db/schema.sql';
            if (!file_exists($sql_path)) {
                throw new Exception("Archivo maestro de base de datos no encontrado en: $sql_path");
            }
            $sql = file_get_contents($sql_path);
            $pdo->exec($sql);

            // 5. Configuración del Entorno (.env)
            $env_content = "DB_HOST=$host\n";
            $env_content .= "DB_NAME=$name\n";
            $env_content .= "DB_USER=$user\n";
            $env_content .= "DB_PASS=$pass\n";
            $env_content .= "DB_PORT=3306\n";
            $env_content .= "APP_ENV=$env_mode\n";
            $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
            $current_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . $base_path;
            $env_content .= "APP_URL=$current_url\n";
            $env_content .= "TIMEZONE=America/Mazatlan\n";

            file_put_contents(dirname(__DIR__) . '/.env', $env_content);
            unset($_SESSION['pending_db']); // Limpiar sesión temporal

            header("Location: install.php?step=2");
            exit();
        }

    } catch (Exception $e) {
        $error = "Error Crítico de Conexión: " . $e->getMessage();
    }
}

// PROCESAR PASO 2: Cuenta de Administrador
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['setup_admin'])) {
    if (file_exists(dirname(__DIR__) . '/.env')) {
        \App\Helpers\EnvLoader::load(dirname(__DIR__) . '/.env');
    }

    try {
        $pdo = \App\Config\Database::getConnection();
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $admin_name = $_POST['admin_name'];
        $admin_email = $_POST['admin_email'];
        $admin_pass = password_hash($_POST['admin_pass'], PASSWORD_DEFAULT);
        $biz_name = $_POST['biz_name'];
        $modo_lealtad = $_POST['modo_lealtad'] ?? 'puntos';
        $max_sellos = $_POST['max_sellos'] ?? 10;

        // Validar si ya existe un usuario con ese email (Robustez)
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
        $check_stmt->execute([$admin_email]);
        if ($check_stmt->fetchColumn() > 0) {
            throw new Exception("Ya existe un administrador registrado con el correo <strong>$admin_email</strong>.");
        }

        // Crear Admin
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$admin_name, $admin_email, $admin_pass]);

        // Configurar Negocio (Garantizar que ID=1 exista por el SQL previo)
        $stmt = $pdo->prepare("UPDATE configuracion SET nombre_negocio = ?, modo_lealtad = ?, max_sellos = ? WHERE id = 1");
        $stmt->execute([$biz_name, $modo_lealtad, $max_sellos]);

        $success = true;
    } catch (Exception $e) {
        $error = "Error de Configuración: " . $e->getMessage();
    }
}
?><!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expert Install - Orbloop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/images/icono_orbloop.png">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        #installer-loader {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            z-index: 100;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .loader-pulse {
            animation: pulse-logo 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse-logo {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: .7; transform: scale(0.95); }
        }
    </style>
</head>

<body
    class="bg-slate-50 min-h-screen flex items-center justify-center p-6 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-indigo-100 via-slate-50 to-white">

    <div class="w-full max-w-2xl">
        <div
            class="glass rounded-[3rem] p-10 md:p-14 shadow-[0_32px_64px_-16px_rgba(0,0,0,0.1)] border border-white relative overflow-hidden">

            <!-- Decoración Pro -->
            <div
                class="absolute -top-10 -right-10 w-40 h-40 bg-indigo-50 rounded-full mix-blend-multiply opacity-70 animate-pulse">
            </div>

            <div class="flex items-center gap-6 mb-12 relative z-10">
                <div
                    class="w-20 h-20 bg-white rounded-[2rem] flex items-center justify-center shadow-2xl shadow-indigo-100 border border-indigo-50 p-4 transition-transform hover:scale-105 duration-500">
                    <img src="assets/images/icono_orbloop.png" alt="Orbloop Icon" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="text-4xl font-black text-slate-800 tracking-tighter">ORBLOOP <span
                            class="text-indigo-600">SYSTEM</span></h1>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
                        <span>Management & Loyalty Ecosystem</span>
                        <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                        <span class="text-indigo-600">v1.0 Pro</span>
                    </p>
                </div>
            </div>

            <!-- Alertas con Estética Premium -->
            <?php if ($error): ?>
                <div
                    class="bg-rose-50 border border-rose-100 p-6 rounded-3xl mb-8 flex items-start gap-4 animate-in fade-in slide-in-from-top-4">
                    <div class="w-10 h-10 bg-rose-100 text-rose-600 rounded-xl flex shrink-0 items-center justify-center">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-rose-900 mb-1">Error de Sistema</h4>
                        <p class="text-sm text-rose-600/80 leading-relaxed font-semibold"><?php echo $error; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($warning): ?>
                <div
                    class="bg-amber-50 border border-amber-100 p-6 rounded-3xl mb-8 flex items-start gap-4 animate-in fade-in slide-in-from-top-4">
                    <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-xl flex shrink-0 items-center justify-center">
                        <i class="fas fa-database"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-amber-900 mb-1">Detección de Conflicto</h4>
                        <p class="text-sm text-amber-600/80 leading-relaxed font-semibold"><?php echo $warning; ?></p>

                        <form action="install.php?step=1" method="POST" class="mt-4">
                            <input type="hidden" name="setup_db" value="1">
                            <input type="hidden" name="confirm_overwrite" value="1">
                            <input type="hidden" name="db_host" value="<?php echo $_SESSION['pending_db']['host']; ?>">
                            <input type="hidden" name="db_user" value="<?php echo $_SESSION['pending_db']['user']; ?>">
                            <input type="hidden" name="db_pass" value="<?php echo $_SESSION['pending_db']['pass']; ?>">
                            <input type="hidden" name="db_name" value="<?php echo $_SESSION['pending_db']['name']; ?>">

                            <button type="submit"
                                class="bg-amber-600 text-white px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-amber-700 transition-colors shadow-lg shadow-amber-200">
                                Sí, Sobrescribir y Continuar
                            </button>
                            <a href="install.php?step=1"
                                class="ml-4 text-xs font-bold text-slate-400 hover:text-slate-600 transition-colors">Cancelar</a>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="text-center py-5 relative z-10">
                    <div
                        class="w-32 h-32 bg-green-50 text-green-500 rounded-full flex items-center justify-center mx-auto mb-10 shadow-inner relative">
                        <div class="absolute inset-0 rounded-full border-4 border-green-500/20 animate-ping"></div>
                        <i class="fas fa-check-double text-5xl"></i>
                    </div>
                    <h2 class="text-4xl font-black text-slate-900 mb-4 tracking-tighter">¡Despliegue Orbloop Exitoso!</h2>
                    <p class="text-slate-500 mb-12 leading-relaxed font-medium text-lg max-w-sm mx-auto">Tu ecosistema de
                        citas y lealtad está listo para despegar. Bienvenido.</p>

                    <a href="<?php echo $base_path; ?>/login"
                        class="inline-flex items-center gap-3 py-6 px-14 bg-slate-900 text-white rounded-[2rem] font-bold shadow-2xl hover:bg-indigo-600 transition-all hover:scale-105 active:scale-95 group">
                        Acceder al Panel Maestro
                        <i
                            class="fas fa-rocket group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                    </a>
                </div>
            <?php else: ?>

                <?php if ($step == 1 && !$warning): ?>
                    <!-- PASO 1: INFRAESTRUCTURA -->
                    <form action="install.php?step=1" method="POST" class="space-y-8 relative z-10">
                        <input type="hidden" name="setup_db" value="1">

                        <div class="flex justify-between items-end mb-4 pr-1">
                            <div>
                                <h2 class="text-xl font-black text-slate-800">Infraestructura</h2>
                                <p class="text-sm text-slate-400 font-medium">Vincula tu servidor MySQL al ecosistema.</p>
                            </div>
                            <div class="text-xs font-black text-indigo-600 bg-indigo-50 px-4 py-2 rounded-full">PASO 1 DE 2
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label for="db_host"
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Servidor
                                    SQL</label>
                                <div class="relative group">
                                    <i
                                        class="fas fa-server absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                    <input type="text" id="db_host" name="db_host" required value="localhost"
                                        class="w-full bg-slate-100 border-none rounded-3xl pl-14 pr-6 py-5 focus:ring-4 focus:ring-indigo-100 outline-none font-bold text-slate-700 transition-all">
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label for="db_name"
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nombre de la
                                    Instancia</label>
                                <div class="relative group">
                                    <i
                                        class="fas fa-database absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                    <input type="text" id="db_name" name="db_name" required value="orbloop_sys"
                                        class="w-full bg-slate-100 border-none rounded-3xl pl-14 pr-6 py-5 focus:ring-4 focus:ring-indigo-100 outline-none font-bold text-slate-700 transition-all">
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label for="db_user"
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Usuario de
                                    Acceso</label>
                                <div class="relative group">
                                    <i
                                        class="fas fa-user-lock absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                    <input type="text" id="db_user" name="db_user" required value="root"
                                        class="w-full bg-slate-100 border-none rounded-3xl pl-14 pr-6 py-5 focus:ring-4 focus:ring-indigo-100 outline-none font-bold text-slate-700 transition-all">
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label for="db_pass"
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Contraseña de
                                    Seguridad</label>
                                <div class="relative group">
                                    <i
                                        class="fas fa-key absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                    <input type="password" id="db_pass" name="db_pass"
                                        class="w-full bg-slate-100 border-none rounded-3xl pl-14 pr-6 py-5 focus:ring-4 focus:ring-indigo-100 outline-none font-bold text-slate-700 transition-all">
                                </div>
                            </div>
                        </div>

                        <div class="bg-indigo-50 rounded-3xl p-8 border border-indigo-100">
                            <h4
                                class="text-xs font-black text-indigo-900 uppercase tracking-widest mb-4 flex items-center gap-2">
                                <i class="fas fa-microchip"></i> Ambiente de Ejecución
                            </h4>
                            <div class="grid grid-cols-2 gap-4">
                                <label class="cursor-pointer">
                                    <input type="radio" name="app_env" value="development" checked class="peer hidden">
                                    <div
                                        class="p-4 rounded-2xl bg-white border-2 border-transparent peer-checked:border-indigo-600 peer-checked:text-indigo-600 transition-all text-center">
                                        <p class="text-[10px] font-black uppercase">Local / Pruebas</p>
                                        <p class="text-[8px] opacity-60">Muestra errores detallados</p>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="app_env" value="production" class="peer hidden">
                                    <div
                                        class="p-4 rounded-2xl bg-white border-2 border-transparent peer-checked:border-indigo-600 peer-checked:text-indigo-600 transition-all text-center">
                                        <p class="text-[10px] font-black uppercase">Producción</p>
                                        <p class="text-[8px] opacity-60">Seguridad máxima, oculta errores</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-6 bg-slate-900 text-white rounded-[2rem] font-black uppercase tracking-widest text-xs shadow-2xl hover:bg-indigo-600 transition-all flex items-center justify-center gap-3 group">
                            Establecer Conexión y Desplegar Tablas
                            <i class="fas fa-bolt text-indigo-400 group-hover:scale-125 transition-transform"></i>
                        </button>
                    </form>

                <?php elseif ($step == 2): ?>
                    <!-- PASO 2: ADMIN Y NEGOCIO -->
                    <form action="install.php?step=2" method="POST" class="space-y-8 relative z-10">
                        <input type="hidden" name="setup_admin" value="1">

                        <div class="flex justify-between items-end mb-4 pr-1">
                            <div>
                                <h2 class="text-xl font-black text-slate-800">Perfil Maestro</h2>
                                <p class="text-sm text-slate-400 font-medium">Configura la identidad del negocio y
                                    administrador.</p>
                            </div>
                            <div class="text-xs font-black text-emerald-600 bg-emerald-50 px-4 py-2 rounded-full">PASO 2 DE 2
                            </div>
                        </div>

                        <div class="space-y-8">
                            <div class="space-y-2">
                                <label for="biz_name"
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nombre
                                    Comercial de la Empresa</label>
                                <div class="relative group">
                                    <i
                                        class="fas fa-store absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-emerald-500 transition-colors"></i>
                                    <input type="text" id="biz_name" name="biz_name" required
                                        placeholder="Ej: Elite Hair Studio"
                                        class="w-full bg-slate-100 border-none rounded-3xl pl-14 pr-6 py-5 focus:ring-4 focus:ring-emerald-100 outline-none font-bold text-slate-700 transition-all">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label for="admin_name"
                                        class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nombre del
                                        Propietario</label>
                                    <input type="text" id="admin_name" name="admin_name" required placeholder="Admin Principal"
                                        class="w-full bg-slate-50 border-none rounded-3xl px-6 py-5 focus:ring-4 focus:ring-emerald-50 outline-none font-bold text-slate-700 transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label for="admin_email"
                                        class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Correo
                                        Inteligente</label>
                                    <input type="email" id="admin_email" name="admin_email" required
                                        placeholder="ceo@empresa.com"
                                        class="w-full bg-slate-50 border-none rounded-3xl px-6 py-5 focus:ring-4 focus:ring-emerald-50 outline-none font-bold text-slate-700 transition-all">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label for="admin_pass"
                                    class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Llave de
                                    Acceso</label>
                                <input type="password" id="admin_pass" name="admin_pass" required
                                    class="w-full bg-slate-50 border-none rounded-3xl px-6 py-5 focus:ring-4 focus:ring-emerald-50 outline-none font-bold text-slate-700 transition-all">
                            </div>

                            <div
                                class="bg-indigo-600 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-indigo-100 relative overflow-hidden">
                                <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-white/10 rounded-full"></div>
                                <h4 class="font-black text-lg mb-6 flex items-center gap-3">
                                    <i class="fas fa-gift"></i>
                                    Estrategia de Fidelización
                                </h4>

                                <div class="grid grid-cols-2 gap-4">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="modo_lealtad" value="puntos" checked class="peer hidden">
                                        <div
                                            class="p-4 rounded-2xl bg-white/10 border-2 border-transparent peer-checked:border-white peer-checked:bg-white peer-checked:text-indigo-600 transition-all text-center">
                                            <i class="fas fa-star text-lg mb-1 block"></i>
                                            <p class="text-[10px] font-black uppercase">Basado en Puntos</p>
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="modo_lealtad" value="sellos" class="peer hidden">
                                        <div
                                            class="p-4 rounded-2xl bg-white/10 border-2 border-transparent peer-checked:border-white peer-checked:bg-white peer-checked:text-indigo-600 transition-all text-center">
                                            <i class="fas fa-stamp text-lg mb-1 block"></i>
                                            <p class="text-[10px] font-black uppercase">Tarjeta de Sellos</p>
                                        </div>
                                    </label>
                                </div>

                                <div id="sello_config"
                                    class="hidden mt-6 bg-white/20 p-4 rounded-2xl border border-white/30 animate-in zoom-in-95 duration-200">
                                    <div class="flex items-center justify-between">
                                        <label for="max_sellos_input"
                                            class="text-[10px] font-black uppercase tracking-widest">Meta de Sellos para
                                            Premio</label>
                                        <input type="number" id="max_sellos_input" name="max_sellos" value="10"
                                            class="w-16 bg-white rounded-xl text-center py-1 font-black text-indigo-600 outline-none">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full py-6 bg-slate-900 text-white rounded-[2rem] font-black uppercase tracking-widest text-xs shadow-2xl hover:bg-emerald-600 transition-all flex items-center justify-center gap-3 group">
                            Finalizar Despliegue y Abrir Orbloop
                            <i class="fas fa-check-circle group-hover:scale-110 transition-transform"></i>
                        </button>
                    </form>

                    <script>
                        document.querySelectorAll('input[name="modo_lealtad"]').forEach(radio => {
                            radio.addEventListener('change', (e) => {
                                const config = document.getElementById('sello_config');
                                if (e.target.value === 'sellos') {
                                    config.classList.remove('hidden');
                                } else {
                                    config.classList.add('hidden');
                                }
                            });
                        });
                    </script>
                <?php endif; ?>

            <?php endif; ?>
        </div>
        <div class="text-center mt-10 space-y-2">
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em] opacity-60">Desarrollado por
                CodeCraftSW</p>
            <p class="text-indigo-400 text-[9px] font-bold uppercase tracking-widest">Distribuido con exclusividad por
                ClickTJ © 2026</p>
        </div>
    </div>

    <!-- Loader Overlay -->
    <div id="installer-loader">
        <div class="relative">
            <div class="w-24 h-24 bg-white rounded-3xl flex items-center justify-center shadow-2xl border border-indigo-50 p-5 loader-pulse">
                <img src="assets/images/icono_orbloop.png" alt="Cargando" class="w-full h-full object-contain">
            </div>
            <div class="absolute -inset-4 border-4 border-indigo-500/10 rounded-[2.5rem] animate-ping"></div>
        </div>
        <div class="mt-10 text-center">
            <h3 class="text-xl font-black text-slate-800 tracking-tighter uppercase">Procesando Despliegue</h3>
            <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-[0.3em] mt-2">Configurando el ecosistema Orbloop...</p>
        </div>
    </div>

    <script>
        // Mostrar loader al enviar cualquier formulario
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                // Si el formulario es válido (o si no tiene validación especial que lo detenga)
                document.getElementById('installer-loader').style.display = 'flex';
            });
        });
    </script>
</body>

</html>