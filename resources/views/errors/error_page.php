<?php
// resources/views/errors/error_page.php
$codes = [
    404 => [
        'title' => 'Página no encontrada',
        'desc' => 'Lo sentimos, la página que buscas parece haber desaparecido en el vacío digital.',
        'icon' => 'fa-map-marked-alt'
    ],
    403 => [
        'title' => 'Acceso Restringido',
        'desc' => 'No tienes los permisos necesarios para entrar aquí. Es una zona de alta seguridad.',
        'icon' => 'fa-lock'
    ],
    500 => [
        'title' => 'Error Interno',
        'desc' => 'Algo salió mal en nuestros servidores. Estamos trabajando para arreglarlo.',
        'icon' => 'fa-server'
    ],
    502 => [
        'title' => 'Puerta de Enlace Incorrecta',
        'desc' => 'Hubo un problema de comunicación entre servidores. Inténtalo de nuevo en unos minutos.',
        'icon' => 'fa-network-wired'
    ]
];

// Aseguramos que $code sea un entero válido para evitar el error "Illegal offset type void"
$safe_code = isset($code) ? (int)$code : 404;
$info = $codes[$safe_code] ?? $codes[404];
$code = $safe_code; // Normalizamos para el resto de la vista

global $global_config, $brand_config;
$app_name = $global_config['nombre_negocio'] ?? $brand_config['project_info']['name'] ?? 'Orbloop';
$app_version = $brand_config['project_info']['version'] ?? 'v1.0';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error <?php echo $code; ?> - <?php echo htmlspecialchars($app_name); ?></title>
    <link rel="icon" type="image/png" href="<?php echo !empty($global_config['favicon']) ? url($global_config['favicon']) : url('assets/images/icono_orbloop.png'); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-bg { background: radial-gradient(circle at top right, #4f46e5 0%, #1d4ed8 100%); }
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-6 text-white overflow-hidden">
    
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <div class="absolute top-10 left-10 w-64 h-64 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-indigo-400 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-xl text-center">
        <div class="mb-8 animate-float">
            <span class="text-[120px] font-black opacity-20 leading-none"><?php echo $code; ?></span>
            <div class="mt-[-60px]">
                <i class="fas <?php echo $info['icon']; ?> text-6xl text-white"></i>
            </div>
        </div>

        <h1 class="text-4xl font-extrabold mb-4 tracking-tight"><?php echo $info['title']; ?></h1>
        <p class="text-indigo-100 text-lg mb-10 font-medium leading-relaxed">
            <?php echo $info['desc']; ?>
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <?php 
                if (session_status() === PHP_SESSION_NONE) session_start();
                $url_home = url('/');
                $label_home = 'Volver al Inicio';
                $icon_home = 'fa-home';

                if (isset($_SESSION['admin_auth'])) {
                    $url_home = url('/dashboard');
                    $label_home = 'Ir al Dashboard';
                    $icon_home = 'fa-chart-line';
                } elseif (isset($_SESSION['client_id'])) {
                    $url_home = url('/mi_tarjeta');
                    $label_home = 'Mi Tarjeta';
                    $icon_home = 'fa-id-card';
                }
            ?>

            <?php if($code == 403 && !isset($_SESSION['admin_auth'])): ?>
                <a href="<?php echo url('/login?type=admin'); ?>" class="px-8 py-4 bg-white text-indigo-600 font-bold rounded-2xl shadow-xl hover:bg-indigo-50 transition-all hover:scale-105 active:scale-95 flex items-center gap-2">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </a>
            <?php else: ?>
                <a href="<?php echo $url_home; ?>" class="px-8 py-4 bg-white text-indigo-600 font-bold rounded-2xl shadow-xl hover:bg-indigo-50 transition-all hover:scale-105 active:scale-95 flex items-center gap-2">
                    <i class="fas <?php echo $icon_home; ?>"></i> <?php echo $label_home; ?>
                </a>
            <?php endif; ?>
            
            <button onclick="window.history.back()" class="px-8 py-4 bg-indigo-500/30 backdrop-blur-md border border-indigo-400/30 text-white font-bold rounded-2xl hover:bg-indigo-500/40 transition-all flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Regresar
            </button>
        </div>

        <div class="mt-16 pt-8 border-t border-white/10">
            <p class="text-sm opacity-60 font-medium tracking-widest uppercase"><?php echo htmlspecialchars($app_name); ?> <?php echo htmlspecialchars($app_version); ?></p>
        </div>
    </div>

</body>
</html>
