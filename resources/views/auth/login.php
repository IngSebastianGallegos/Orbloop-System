<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - <?php echo htmlspecialchars($global_config['nombre_negocio'] ?? 'Orbloop'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png"
        href="<?php echo !empty($global_config['favicon']) ? url($global_config['favicon']) : url('assets/images/icono_orbloop.png'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-blur: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .bg-pattern {
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .hidden-form {
            display: none;
        }
    </style>
</head>

<body class="bg-pattern min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full">
        <!-- Back to Home -->
        <div class="mb-6">
            <a href="<?php echo url('/'); ?>"
                class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-indigo-600 transition-colors flex items-center justify-center gap-2 group">
                <i class="fas fa-chevron-left text-[8px] group-hover:-translate-x-1 transition-transform"></i>
                Volver al Inicio
            </a>
        </div>

        <!-- Logo del Negocio -->
        <div class="text-center mb-10">
            <?php if (!empty($global_config['logo'])): ?>
                <img src="<?php echo url($global_config['logo']); ?>"
                    alt="<?php echo htmlspecialchars($global_config['nombre_negocio']); ?>"
                    class="h-16 mx-auto mb-4 object-contain">
            <?php else: ?>
                <img src="<?php echo url('assets/images/logo_orbloop.png'); ?>" alt="Orbloop" class="h-12 mx-auto mb-4">
            <?php endif; ?>
        </div>

        <!-- Unified Card -->
        <div class="glass-card rounded-[2.5rem] p-8 shadow-2xl shadow-indigo-100 relative">

            <!-- Notifications -->
            <?php if (!empty($error)): ?>
                <div
                    class="bg-rose-50 text-rose-600 p-4 rounded-2xl mb-6 text-xs font-bold border border-rose-100 flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- CLIENT FORM (Principal) -->
            <div id="client-section" class="<?php echo ($viewType === 'admin') ? 'hidden-form' : ''; ?>">
                <div class="text-center mb-8">
                    <!-- Business Name Branding -->
                    <span
                        class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-[0.2em] mb-4 inline-block">
                        <?php echo htmlspecialchars($global_config['nombre_negocio']); ?>
                    </span>
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Mi Tarjeta Digital</h1>
                    <p class="text-slate-500 text-sm mt-2">Gestiona tus recompensas y puntos.</p>
                </div>

                <form action="<?php echo url('/login'); ?>" method="POST" class="space-y-6">
                    <input type="hidden" name="auth_type" value="client">
                    <div>
                        <label
                            class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-3 ml-1">Teléfono
                            Registrado</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i
                                    class="fas fa-phone text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                            </div>
                            <input type="tel" name="telefono" required
                                class="block w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-800 focus:outline-none focus:ring-4 focus:ring-indigo-50 focus:border-indigo-200 transition-all font-semibold"
                                placeholder="664 000 0000">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:scale-[1.01] active:scale-95 transition-all flex items-center justify-center gap-3">
                        Entrar a mi Tarjeta <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-xs text-slate-400 font-medium">¿Aún no eres miembro?
                        <a href="<?php echo url('/registro'); ?>"
                            class="text-indigo-600 font-bold hover:underline">Regístrate ahora</a>
                    </p>
                </div>
            </div>

            <!-- ADMIN FORM (Discreto) -->
            <div id="admin-section" class="<?php echo ($viewType === 'admin') ? '' : 'hidden-form'; ?>">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-shield text-slate-400 text-2xl"></i>
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Acceso Staff</h1>
                    <p class="text-slate-500 text-sm mt-1">Panel de administración</p>
                </div>

                <form action="<?php echo url('/login'); ?>" method="POST" class="space-y-4">
                    <input type="hidden" name="auth_type" value="admin">
                    <div>
                        <label
                            class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-2 ml-1">Email</label>
                        <input type="email" name="email" required
                            class="block w-full px-4 py-3.5 bg-slate-50 border border-slate-100 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition-all font-semibold">
                    </div>
                    <div>
                        <label
                            class="block text-xs font-black uppercase text-slate-400 tracking-widest mb-2 ml-1">Contraseña</label>
                        <input type="password" name="password" required
                            class="block w-full px-4 py-3.5 bg-slate-50 border border-slate-100 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition-all font-semibold">
                    </div>

                    <button type="submit"
                        class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-black shadow-lg shadow-slate-200 transition-all mt-4 active:scale-95">
                        Entrar al Panel
                    </button>

                    <button type="button" onclick="toggleAuth('client')"
                        class="w-full text-slate-400 text-[10px] font-black uppercase tracking-widest mt-6 hover:text-indigo-600 transition-colors">
                        <i class="fas fa-chevron-left mr-1"></i> Volver a Clientes
                    </button>
                </form>
            </div>

        </div>

        <!-- Discrete Admin Access -->
        <div class="mt-12 text-center flex flex-col items-center gap-4">
            <p class="text-[9px] font-bold text-slate-300 uppercase tracking-[0.2em] leading-loose">
                <?php echo $brand_config['integration_rules']['ui_footer_text']; ?>
            </p>

            <!-- Acceso Staff sutil -->
            <button onclick="toggleAuth('admin')"
                class="flex items-center gap-2 text-slate-300 hover:text-indigo-400 transition-all duration-300 group">
                <i class="fas fa-lock text-[8px] opacity-40 group-hover:opacity-100"></i>
                <span class="text-[9px] font-black uppercase tracking-[0.2em] opacity-40 group-hover:opacity-100">Acceso
                    Staff</span>
            </button>
        </div>
    </div>

    <script>
        function toggleAuth(type) {
            const clientSec = document.getElementById('client-section');
            const adminSec = document.getElementById('admin-section');

            if (type === 'admin') {
                clientSec.classList.add('hidden-form');
                adminSec.classList.remove('hidden-form');
            } else {
                adminSec.classList.add('hidden-form');
                clientSec.classList.remove('hidden-form');
            }
        }
    </script>
</body>

</html>