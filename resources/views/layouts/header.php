<?php
// includes/header.php - Cabecera Modular Profesional
// config.php already loaded via public/index.php


use App\Middlewares\AuthMiddleware;
use App\Models\NotificationModel;
use App\Helpers\EventHelper;

// 1. Protección de Área Administrativa (Centralizada)
AuthMiddleware::checkAdmin();

// 2. Inicialización de Componentes
$notificationModel = new NotificationModel();
$notificaciones_count = $notificationModel->countUnread();
$notificaciones_list = $notificationModel->getRecent(15);
?><!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $global_config['nombre_negocio'] ?? 'Orbloop'; ?> | Master Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="<?php echo !empty($global_config['favicon']) ? url($global_config['favicon']) : url('assets/images/icono_orbloop.png'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .sidebar-item-active {
            background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
            color: white !important;
            box-shadow: 0 8px 15px -3px rgba(99, 102, 241, 0.3);
            font-weight: 700;
        }

        .sidebar-item-active i {
            color: white !important;
        }

        .hover-lift {
            transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .hover-lift:hover {
            transform: translateY(-3px);
        }
    </style>
    <script>
        const APP_URL = "<?php echo url('/'); ?>";

        // --- Sistema de Notificaciones en Tiempo Real (Polling Ligero) ---
        let lastNotifCount = <?php echo $notificaciones_count; ?>;

        function pollNotifications() {
            fetch(APP_URL + 'api/notifications/get')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const badge = document.getElementById('notif-badge');
                        const countText = document.getElementById('notif-count-text');
                        const listContainer = document.getElementById('notif-list-container');

                        // 1. Mostrar Toast si hay algo nuevo
                        if (data.count > lastNotifCount && data.latest_msg) {
                            if (typeof showToast === 'function') {
                                showToast(data.latest_msg, 'success');
                            }
                            // Disparar evento global por si las páginas quieren actualizarse (ej: Agenda)
                            document.dispatchEvent(new CustomEvent('notification_received', { detail: { tipo: 'refresh' } }));
                        }
                        lastNotifCount = data.count;

                        // 2. Actualizar Badge (Campana)
                        if (badge) {
                            if (data.count > 0) {
                                badge.innerText = data.count;
                                badge.style.display = 'flex';
                                badge.classList.add('animate-bounce');
                            } else {
                                badge.style.display = 'none';
                                badge.classList.remove('animate-bounce');
                            }
                        }

                        // 3. Actualizar Texto del Dropdown
                        if (countText) {
                            countText.innerText = data.count + " Nuevas";
                        }

                        // 4. Actualizar Lista
                        if (listContainer && data.html) {
                            if (listContainer.innerHTML.length !== data.html.length) {
                                listContainer.innerHTML = data.html;
                            }
                        }
                    }
                })
                .catch(err => console.debug("Poll error:", err));
        }

        // Ejecutar cada 5 segundos (Tiempo real optimizado)
        setInterval(pollNotifications, 5000);
    </script>
</head>

<body class="text-slate-800">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col">
            <div class="p-6">
                <a href="<?php echo url('/dashboard'); ?>" class="flex items-center gap-4 group transition-all">
                    <?php if (!empty($global_config['logo_url'])): ?>
                        <div
                            class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center p-2 border border-slate-100 group-hover:border-indigo-300 group-hover:shadow-xl group-hover:shadow-indigo-100/50 transition-all shadow-sm">
                            <img src="<?php echo htmlspecialchars($global_config['logo_url']); ?>" alt="Logo"
                                class="max-h-full object-contain">
                        </div>
                        <div class="flex flex-col">
                            <span class="text-lg font-black tracking-tighter text-slate-900 leading-none">
                                <?php echo $brand_config['project_info']['name'] ?? 'Orbloop'; ?>
                            </span>
                            <span class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.2em] mt-1.5">Admin
                                Panel</span>
                        </div>
                    <?php else: ?>
                        <img src="<?php echo url('assets/images/logo_orbloop.png'); ?>" alt="Orbloop"
                            class="h-28 w-auto object-contain group-hover:scale-105 transition-all duration-300">
                    <?php endif; ?>
                </a>
            </div>

            <?php
            function is_active($path)
            {
                $current_uri = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
                $target_url = rtrim(url($path), '/');
                
                // Si estamos en la raíz del proyecto, el dashboard debe estar activo
                if ($path === '/dashboard' && $current_uri === rtrim(url('/'), '/')) {
                    return 'sidebar-item-active';
                }

                return (strtolower($current_uri) === strtolower($target_url)) ? 'sidebar-item-active' : 'text-slate-600 hover:bg-slate-50';
            }
            ?>
            <nav class="flex-1 px-4 space-y-2 mt-4">
                <a href="<?php echo url('/dashboard'); ?>"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo is_active('dashboard'); ?>">
                    <i class="fas fa-chart-line w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="<?php echo url('/citas'); ?>"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo is_active('citas'); ?>">
                    <i class="fas fa-clock w-5"></i>
                    <span>Citas</span>
                </a>
                <a href="<?php echo url('/clientes'); ?>"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo is_active('clientes'); ?>">
                    <i class="fas fa-users w-5"></i>
                    <span>Clientes</span>
                </a>
                <a href="<?php echo url('/lealtad'); ?>"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo is_active('lealtad'); ?>">
                    <i class="fas fa-star w-5"></i>
                    <span>Lealtad</span>
                </a>
                <a href="<?php echo url('/canjes'); ?>"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo is_active('canjes'); ?>">
                    <i class="fas fa-gift w-5"></i>
                    <span>Canjes</span>
                </a>
                <div class="pt-4 pb-2">
                    <p class="px-4 text-[10px] font-black uppercase text-slate-400 tracking-widest">Sistema</p>
                </div>
                <a href="<?php echo url('/configuracion'); ?>"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo is_active('configuracion'); ?>">
                    <i class="fas fa-cog w-5"></i>
                    <span>Configuración</span>
                </a>
            </nav>

            <div class="p-4 border-t border-slate-100">
                <a href="<?php echo url('/manual'); ?>"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo is_active('manual'); ?>">
                    <i class="fas fa-book w-5"></i>
                    <span>Manual de Usuario</span>
                </a>
                <a href="<?php echo url('/informacion'); ?>"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all <?php echo is_active('informacion'); ?>">
                    <i class="fas fa-info-circle w-5"></i>
                    <span>Información del Sistema</span>
                </a>
            </div>

            <div class="p-4 border-t border-slate-100">
                <a href="<?php echo url('/logout'); ?>"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition-all font-bold">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Cerrar Sesión</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Header -->
            <header
                class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-100 flex items-center justify-between px-8 sticky top-0 z-30">
                <div class="flex items-center gap-4">
                    <button onclick="toggleMobileSidebar()" class="md:hidden text-slate-400 hover:text-indigo-600 transition-colors">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <!-- Logo Mobile -->
                    <div class="md:hidden flex items-center">
                        <img src="<?php echo url('assets/images/icono_orbloop.png'); ?>" alt="Orbloop"
                            class="h-8 w-auto">
                    </div>
                    <div
                        class="hidden md:flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-widest">
                        <span>Admin</span>
                        <i class="fas fa-chevron-right text-[10px]"></i>
                        <span class="text-indigo-600">
                            <?php
                            $slug = basename(strtok($_SERVER["REQUEST_URI"], '?'));
                            echo ucfirst($slug ?: 'Dashboard');
                            ?>
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <!-- Notificaciones -->
                    <div class="relative">
                        <button onclick="toggleNotifications(event)"
                            class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition-all flex items-center justify-center relative">
                            <i class="fas fa-bell"></i>
                            <?php if ($notificaciones_count > 0): ?>
                                <span id="notif-badge"
                                    class="absolute -top-1 -right-1 w-5 h-5 bg-rose-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white animate-bounce">
                                    <?php echo $notificaciones_count; ?>
                                </span>
                            <?php else: ?>
                                <span id="notif-badge"
                                    class="absolute -top-1 -right-1 w-5 h-5 bg-rose-500 text-white text-[10px] font-bold rounded-full items-center justify-center border-2 border-white" style="display: none;">
                                    0
                                </span>
                            <?php endif; ?>
                        </button>

                        <!-- Dropdown Notificaciones -->
                        <div id="notif-dropdown"
                            class="hidden absolute right-0 mt-4 w-80 bg-white rounded-2xl shadow-2xl border border-slate-100 overflow-hidden z-50">
                            <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                                <h5 class="text-xs font-black uppercase tracking-widest text-slate-500">Notificaciones
                                </h5>
                                <span id="notif-count-text"
                                    class="text-[9px] font-bold bg-indigo-100 text-indigo-600 px-2 py-0.5 rounded-full"><?php echo $notificaciones_count; ?>
                                    Nuevas</span>
                            </div>
                            <div id="notif-list-container" class="max-h-96 overflow-y-auto">
                                <?php if (empty($notificaciones_list)): ?>
                                    <p class="p-8 text-center text-xs text-slate-400 italic">No tienes notificaciones aún.
                                    </p>
                                <?php else: ?>
                                    <?php foreach ($notificaciones_list as $n): ?>
                                        <?php
                                        $conf = EventHelper::getStyle($n['tipo']);
                                        ?>
                                        <div
                                            class="p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors flex gap-3 <?php echo !$n['leida'] ? 'bg-slate-50/50' : ''; ?>">
                                            <div
                                                class="w-10 h-10 rounded-xl <?php echo $conf['bg']; ?> flex items-center justify-center text-sm shadow-sm shrink-0">
                                                <i class="fas <?php echo $conf['icon']; ?> <?php echo $conf['color']; ?>"></i>
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-slate-700 leading-tight mb-1">
                                                    <?php echo htmlspecialchars($n['mensaje']); ?>
                                                </p>
                                                <div class="flex items-center gap-2">
                                                    <?php echo EventHelper::renderBadge($n['tipo']); ?>
                                                    <span
                                                        class="text-[10px] text-slate-400"><?php echo date('d M, h:i A', strtotime($n['created_at'])); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <script>
                            function toggleNotifications(e) {
                                if (e) e.stopPropagation();
                                const dropdown = document.getElementById('notif-dropdown');
                                const isHidden = dropdown.classList.contains('hidden');

                                // Close other dropdowns if any (future proofing)

                                if (isHidden) {
                                    dropdown.classList.remove('hidden');
                                    // Only mark as read if there are notifications
                                    <?php if ($notificaciones_count > 0): ?>
                                        fetch('<?php echo url("/api/notifications/read"); ?>', { method: 'POST' }).then(() => {
                                            const badge = document.getElementById('notif-badge');
                                            if (badge) badge.style.display = 'none';
                                        });
                                    <?php endif; ?>
                                } else {
                                    dropdown.classList.add('hidden');
                                }
                            }

                            // Close on click outside
                            window.addEventListener('click', function (e) {
                                const dropdown = document.getElementById('notif-dropdown');
                                const btn = dropdown.previousElementSibling;
                                if (!dropdown.contains(e.target) && !btn.contains(e.target)) {
                                    dropdown.classList.add('hidden');
                                }
                            });
                        </script>
                    </div>
                    <div class="h-8 w-px bg-slate-200"></div>
                    <span id="currentDate" class="text-xs font-medium text-slate-500 hidden sm:block">
                        <?php echo date('d M, Y'); ?>
                    </span>
                </div>
            </header>

            <div class="p-8 overflow-y-auto h-full pb-20">
                <!-- Global Toast Container (QA Optimized) -->
                <div id="toast-container" class="fixed top-20 right-8 z-[100] flex flex-col gap-3 pointer-events-none">
                </div>

                <script>
                    function showToast(message, type = 'success') {
                        const container = document.getElementById('toast-container');
                        const toast = document.createElement('div');
                        const icon = type === 'success' ? 'fa-check-circle text-emerald-500' : 'fa-exclamation-circle text-rose-500';
                        const bg = type === 'success' ? 'border-emerald-100 bg-white' : 'border-rose-100 bg-white';

                        toast.className = `flex items-center gap-4 px-6 py-4 rounded-[1.5rem] shadow-[0_15px_40px_rgba(0,0,0,0.1)] border ${bg} animate-in slide-in-from-right duration-500 pointer-events-auto min-w-[300px] max-w-md`;
                        toast.innerHTML = `
                    <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center shrink-0">
                        <i class="fas ${icon} text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-0.5">${type === 'success' ? 'Operación Exitosa' : 'Atención'}</p>
                        <p class="text-xs font-bold text-slate-700 leading-tight">${message}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-slate-300 hover:text-slate-600 px-2 transition-all">
                        <i class="fas fa-times"></i>
                    </button>
                `;

                        container.appendChild(toast);
                        setTimeout(() => {
                            if (toast.parentElement) {
                                toast.classList.add('animate-out', 'fade-out', 'slide-out-to-right');
                                setTimeout(() => toast.remove(), 500);
                            }
                        }, 6000);
                    }

                    // Auto-trigger from PHP messages
                    document.addEventListener('DOMContentLoaded', () => {
                        <?php if (isset($_GET['msg'])): ?>
                            showToast("<?php echo htmlspecialchars($_GET['msg']); ?>", 'success');
                        <?php endif; ?>
                        <?php if (isset($_GET['error'])): ?>
                            showToast("<?php echo htmlspecialchars($_GET['error']); ?>", 'error');
                        <?php endif; ?>
                    });
                </script>

    <!-- Mobile Sidebar -->
    <div id="mobile-sidebar" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" onclick="toggleMobileSidebar()"></div>
        <div class="absolute inset-y-0 left-0 w-72 bg-white shadow-2xl flex flex-col transform transition-transform duration-300 -translate-x-full" id="mobile-sidebar-content">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <img src="<?php echo url('assets/images/logo_orbloop.png'); ?>" class="h-8">
                <button onclick="toggleMobileSidebar()" class="text-slate-400"><i class="fas fa-times text-xl"></i></button>
            </div>
            <nav class="flex-1 px-4 space-y-2 mt-6 overflow-y-auto">
                <a href="<?php echo url('/dashboard'); ?>" class="flex items-center gap-3 px-4 py-4 rounded-xl <?php echo is_active('/dashboard'); ?>">
                    <i class="fas fa-chart-line w-5"></i> Dashboard
                </a>
                <a href="<?php echo url('/citas'); ?>" class="flex items-center gap-3 px-4 py-4 rounded-xl <?php echo is_active('/citas'); ?>">
                    <i class="fas fa-clock w-5"></i> Citas
                </a>
                <a href="<?php echo url('/clientes'); ?>" class="flex items-center gap-3 px-4 py-4 rounded-xl <?php echo is_active('/clientes'); ?>">
                    <i class="fas fa-users w-5"></i> Clientes
                </a>
                <a href="<?php echo url('/lealtad'); ?>" class="flex items-center gap-3 px-4 py-4 rounded-xl <?php echo is_active('/lealtad'); ?>">
                    <i class="fas fa-star w-5"></i> Lealtad
                </a>
                <a href="<?php echo url('/canjes'); ?>" class="flex items-center gap-3 px-4 py-4 rounded-xl <?php echo is_active('/canjes'); ?>">
                    <i class="fas fa-gift w-5"></i> Canjes
                </a>
                <a href="<?php echo url('/configuracion'); ?>" class="flex items-center gap-3 px-4 py-4 rounded-xl <?php echo is_active('/configuracion'); ?>">
                    <i class="fas fa-cog w-5"></i> Configuración
                </a>
            </nav>
            <div class="p-4 border-t border-slate-100">
                <a href="<?php echo url('/logout'); ?>" class="flex items-center gap-3 px-4 py-4 rounded-xl text-rose-600 font-bold">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('mobile-sidebar');
            const content = document.getElementById('mobile-sidebar-content');
            if (sidebar.classList.contains('hidden')) {
                sidebar.classList.remove('hidden');
                setTimeout(() => content.classList.remove('-translate-x-full'), 10);
            } else {
                content.classList.add('-translate-x-full');
                setTimeout(() => sidebar.classList.add('hidden'), 300);
            }
        }
    </script>