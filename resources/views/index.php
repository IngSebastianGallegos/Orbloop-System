<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($global_config['nombre_negocio']); ?> - Recompensas y Citas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png"
        href="<?php echo !empty($global_config['favicon']) ? url($global_config['favicon']) : url('assets/images/icono_orbloop.png'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary-color:
                <?php echo $global_config['color_primario'] ?? '#4f46e5'; ?>
            ;
            --secondary-color:
                <?php echo $global_config['color_secundario'] ?? '#7c3aed'; ?>
            ;
            --accent-color:
                <?php echo $global_config['color_acento'] ?? '#f59e0b'; ?>
            ;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }

        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-blur: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .step-number {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .text-primary {
            color: var(--primary-color);
        }

        .bg-primary {
            background-color: var(--primary-color);
        }

        .border-primary {
            border-color: var(--primary-color);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 overflow-x-hidden">

    <!-- Header / Navbar -->
    <nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-2 sm:gap-3">
                <?php if (!empty($global_config['logo'])): ?>
                    <img src="<?php echo url($global_config['logo']); ?>" alt="Logo" class="h-8 sm:h-10 object-contain">
                <?php else: ?>
                    <img src="<?php echo url('assets/images/icono_orbloop.png'); ?>" alt="Logo" class="h-7 sm:h-8">
                <?php endif; ?>
                <span
                    class="font-extrabold text-lg sm:text-xl tracking-tight text-slate-800"><?php echo htmlspecialchars($global_config['nombre_negocio']); ?></span>
            </div>
            <div class="hidden md:flex items-center gap-8">
                <a href="#como-funciona"
                    class="text-sm font-bold text-slate-600 hover:text-indigo-600 transition-colors">Cómo Funciona</a>
                <a href="#beneficios"
                    class="text-sm font-bold text-slate-600 hover:text-indigo-600 transition-colors">Beneficios</a>
            </div>
            <div class="flex items-center gap-2 sm:gap-4">
                <a href="<?php echo url('/login'); ?>"
                    class="text-xs sm:text-sm font-bold text-slate-600 hover:text-indigo-600 transition-colors hidden sm:block">Entrar</a>
                <a href="<?php echo url('/registro'); ?>"
                    class="bg-indigo-600 text-white px-4 py-2 sm:px-6 sm:py-2.5 rounded-full text-xs sm:text-sm font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:scale-105 active:scale-95 transition-all text-center">Registrarme</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="pt-32 pb-20 px-6">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span
                    class="bg-indigo-50 text-indigo-600 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest mb-6 inline-block italic">
                    Impulsa tu experiencia en <?php echo htmlspecialchars($global_config['nombre_negocio']); ?>
                </span>
                <h1
                    class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1] tracking-tight mb-6 sm:mb-8">
                    Tu fidelidad tiene <span class="text-indigo-600">recompensa.</span>
                </h1>
                <p class="text-lg sm:text-xl text-slate-500 leading-relaxed mb-8 sm:mb-10 lg:pr-10">
                    Únete a nuestro programa de lealtad exclusivo. Cada vez que nos eliges, acumulas beneficios que
                    podrás canjear por experiencias únicas diseñadas especialmente para ti.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                    <a href="<?php echo url('/registro'); ?>"
                        class="w-full sm:w-auto bg-indigo-600 text-white px-6 py-4 sm:px-8 sm:py-5 rounded-2xl text-base sm:text-lg font-black uppercase tracking-widest shadow-2xl shadow-indigo-200 hover:bg-indigo-700 hover:scale-105 active:scale-95 transition-all flex items-center justify-center gap-3">
                        Obtener mi Tarjeta <i class="fas fa-plus-circle"></i>
                    </a>
                    <a href="<?php echo url('/login'); ?>"
                        class="w-full sm:w-auto bg-white text-slate-800 border border-slate-200 px-6 py-4 sm:px-8 sm:py-5 rounded-2xl text-base sm:text-lg font-black uppercase tracking-widest hover:bg-slate-50 transition-all flex items-center justify-center gap-3">
                        Acceder a Cuenta <i class="fas fa-sign-in-alt"></i>
                    </a>
                </div>
            </div>

            <!-- Hero Image / Visual -->
            <div class="relative">
                <div class="absolute inset-0 bg-indigo-600 rounded-[3rem] rotate-3 blur-3xl opacity-10"></div>
                <div
                    class="relative bg-white p-8 rounded-[3rem] shadow-2xl border border-slate-100 overflow-hidden group">
                    <div class="absolute top-0 right-0 p-6">
                        <span
                            class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Estado:
                            Activo</span>
                    </div>
                    <img src="<?php echo !empty($global_config['logo']) ? url($global_config['logo']) : url('assets/images/logo_orbloop.png'); ?>"
                        class="h-10 mb-8 object-contain">
                    <div class="space-y-6">
                        <div class="h-4 w-32 bg-slate-100 rounded-full"></div>
                        <div
                            class="h-12 w-full bg-slate-50 rounded-2xl border border-dashed border-slate-200 flex items-center justify-center">
                            <span class="text-slate-300 font-black text-xs tracking-widest uppercase italic">Vínculo de
                                Lealtad Activo</span>
                        </div>
                        <div class="grid grid-cols-5 gap-3">
                            <?php for ($i = 0; $i < 5; $i++): ?>
                                <div
                                    class="aspect-square rounded-xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-100">
                                    <i class="fas fa-check text-xs"></i>
                                </div>
                            <?php endfor; ?>
                        </div>
                        <div class="pt-4 border-t border-slate-100">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Próximo Beneficio
                            </p>
                            <p class="text-slate-800 font-bold">Recompensa por Nivel de Usuario</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Steps Section -->
    <section id="como-funciona" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-xs font-black uppercase tracking-[0.3em] text-indigo-600 mb-4">El Proceso</h2>
            <h3 class="text-4xl font-extrabold text-slate-900 mb-16 tracking-tight">¿Cómo funciona nuestro sistema?</h3>

            <div class="grid md:grid-cols-3 gap-12">
                <!-- Step 1 -->
                <div class="group">
                    <div
                        class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-8 group-hover:scale-110 group-hover:bg-indigo-50 transition-all duration-500">
                        <span class="step-number text-4xl font-black italic">1</span>
                    </div>
                    <h4 class="text-xl font-bold mb-4">Identifícate</h4>
                    <p class="text-slate-500 leading-relaxed">Regístrate en nuestra plataforma y obtén tu ID digital
                        único de forma instantánea.</p>
                </div>

                <!-- Step 2 -->
                <div class="group">
                    <div
                        class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-8 group-hover:scale-110 group-hover:bg-indigo-50 transition-all duration-500">
                        <span class="step-number text-4xl font-black italic">2</span>
                    </div>
                    <h4 class="text-xl font-bold mb-4">Acumula Valor</h4>
                    <p class="text-slate-500 leading-relaxed">Muestra tu tarjeta digital cada vez que utilices nuestros
                        servicios para acumular tus recompensas.</p>
                </div>

                <!-- Step 3 -->
                <div class="group">
                    <div
                        class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-8 group-hover:scale-110 group-hover:bg-indigo-50 transition-all duration-500">
                        <span class="step-number text-4xl font-black italic">3</span>
                    </div>
                    <h4 class="text-xl font-bold mb-4">Disfruta el Beneficio</h4>
                    <p class="text-slate-500 leading-relaxed">Canjea tus metas alcanzadas por beneficios, descuentos o
                        servicios exclusivos del negocio.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 px-6">
        <div
            class="max-w-5xl mx-auto gradient-bg rounded-[3rem] p-12 lg:p-20 text-center text-white relative overflow-hidden shadow-2xl shadow-indigo-300">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32 blur-3xl"></div>
            <div class="relative z-10">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mb-6 sm:mb-8 leading-tight tracking-tight">
                    ¿Listo para elevar tu experiencia?<br>Únete hoy y descubre tus beneficios.
                </h2>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                    <a href="<?php echo url('/registro'); ?>"
                        class="w-full sm:w-auto bg-white text-indigo-600 px-8 sm:px-10 py-4 sm:py-5 rounded-2xl text-base sm:text-lg font-black uppercase tracking-widest shadow-xl hover:scale-105 active:scale-95 transition-all">
                        ¡Registrarme Ahora!
                    </a>
                    <a href="<?php echo url('/login'); ?>"
                        class="w-full sm:w-auto bg-indigo-500/30 border border-white/20 backdrop-blur-md px-8 sm:px-10 py-4 sm:py-5 rounded-2xl text-base sm:text-lg font-black uppercase tracking-widest hover:bg-indigo-500/40 transition-all">
                        Tengo una cuenta
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="flex items-center gap-3 grayscale opacity-30">
                <?php if (!empty($global_config['logo'])): ?>
                    <img src="<?php echo url($global_config['logo']); ?>" class="h-6 object-contain">
                <?php else: ?>
                    <img src="<?php echo url('assets/images/icono_orbloop.png'); ?>" class="h-6">
                <?php endif; ?>
                <span
                    class="font-extrabold text-sm tracking-widest uppercase"><?php echo htmlspecialchars($global_config['nombre_negocio']); ?></span>
            </div>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">
                <?php echo $brand_config['integration_rules']['ui_footer_text']; ?>
            </p>
            <div class="flex gap-6">
                <?php if (!empty($global_config['facebook_url'])): ?>
                    <a href="<?php echo htmlspecialchars($global_config['facebook_url']); ?>" target="_blank"
                        class="text-slate-400 hover:text-blue-600 transition-colors"><i
                            class="fab fa-facebook text-xl"></i></a>
                <?php endif; ?>

                <?php if (!empty($global_config['instagram_url'])): ?>
                    <a href="<?php echo htmlspecialchars($global_config['instagram_url']); ?>" target="_blank"
                        class="text-slate-400 hover:text-pink-600 transition-colors"><i
                            class="fab fa-instagram text-xl"></i></a>
                <?php endif; ?>


            </div>
        </div>
    </footer>

    <!-- Botón Flotante WhatsApp -->
    <?php if (!empty($global_config['whatsapp_phone'])): ?>
        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $global_config['whatsapp_phone']); ?>"
            target="_blank"
            class="fixed bottom-6 right-6 z-50 bg-emerald-500 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-2xl hover:scale-110 hover:bg-emerald-600 transition-all">
            <i class="fab fa-whatsapp text-3xl"></i>
        </a>
    <?php endif; ?>

</body>

</html>