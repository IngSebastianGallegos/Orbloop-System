<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cliente - <?php echo htmlspecialchars($global_config['nombre_negocio'] ?? 'Orbloop'); ?></title>
    <link rel="icon" type="image/png" href="<?php echo !empty($global_config['favicon']) ? url($global_config['favicon']) : url('assets/images/icono_orbloop.png'); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-blur: 10px; border: 1px solid rgba(255, 255, 255, 0.2); }
        .bg-pattern { background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 24px 24px; }
    </style>
    <script>const APP_URL = "<?php echo url('/'); ?>";</script>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-6 text-slate-800">

    <div class="w-full max-w-md">
        <!-- Back to Home -->
        <div class="mb-6">
            <a href="<?php echo url('/'); ?>" class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-indigo-600 transition-colors flex items-center justify-center gap-2 group">
                <i class="fas fa-chevron-left text-[8px] group-hover:-translate-x-1 transition-transform"></i>
                Volver al Inicio
            </a>
        </div>

        <!-- Logo del Negocio -->
        <div class="text-center mb-10">
            <?php if (!empty($global_config['logo'])): ?>
                <img src="<?php echo url($global_config['logo']); ?>" alt="<?php echo htmlspecialchars($global_config['nombre_negocio']); ?>" class="h-16 mx-auto mb-4 object-contain">
            <?php else: ?>
                <img src="<?php echo url('assets/images/logo_orbloop.png'); ?>" alt="Orbloop" class="h-12 mx-auto mb-4">
            <?php endif; ?>
        </div>

        <div class="glass-card rounded-[2.5rem] p-10 shadow-2xl shadow-indigo-100 relative">
            <div class="text-center mb-8">
                <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-[0.2em] mb-4 inline-block">
                    <?php echo htmlspecialchars($global_config['nombre_negocio']); ?>
                </span>
                <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Únete al Programa</h1>
                <p class="text-slate-500 text-sm mt-2">Regístrate y gana recompensas.</p>
            </div>
            <?php if($error): ?>
                <div class="bg-rose-50 text-rose-600 p-4 rounded-2xl mb-6 text-xs font-bold border border-rose-100 flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo url('/registro'); ?>" method="POST" class="space-y-6" onsubmit="document.getElementById('telefono').value=sanitizeTelefono(document.getElementById('telefono').value)">
                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                <div class="space-y-2">
                    <label for="nombre" class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Nombre Completo</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-user text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                        </div>
                        <input type="text" id="nombre" name="nombre" required autocomplete="name" placeholder="Juana Pérez" value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>" class="block w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-800 focus:outline-none focus:ring-4 focus:ring-indigo-50 focus:border-indigo-200 transition-all font-semibold placeholder:text-slate-400">
                    </div>
                </div>
                
                <div class="space-y-2">
                    <label for="telefono" class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Teléfono (10 dígitos)</label>
                    <div class="flex gap-2">
                        <select name="lada" class="w-24 bg-slate-50 border border-slate-100 rounded-2xl px-3 py-4 focus:outline-none focus:ring-4 focus:ring-indigo-50 focus:border-indigo-200 transition-all text-slate-800 text-sm font-bold appearance-none text-center cursor-pointer">
                            <option value="+52">🇲🇽 +52</option>
                            <option value="+1">🇺🇸 +1</option>
                        </select>
                        <div class="relative group flex-1">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                            </div>
                            <input type="tel" id="telefono" name="telefono" required autocomplete="tel" maxlength="10" placeholder="664 000 0000" oninput="this.value=sanitizeTelefono(this.value)" value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>" class="block w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-800 focus:outline-none focus:ring-4 focus:ring-indigo-50 focus:border-indigo-200 transition-all font-semibold placeholder:text-slate-400">
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="email" class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                        </div>
                        <input type="email" id="email" name="email" required autocomplete="email" placeholder="nombre@ejemplo.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" class="block w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-800 focus:outline-none focus:ring-4 focus:ring-indigo-50 focus:border-indigo-200 transition-all font-semibold placeholder:text-slate-400">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="fecha_nacimiento" class="text-xs font-black uppercase tracking-widest text-slate-400 ml-1">Fecha de Nacimiento</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-calendar text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                        </div>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required autocomplete="bday" value="<?php echo htmlspecialchars($_POST['fecha_nacimiento'] ?? ''); ?>" class="block w-full pl-11 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-slate-800 focus:outline-none focus:ring-4 focus:ring-indigo-50 focus:border-indigo-200 transition-all font-semibold text-slate-600">
                    </div>
                </div>

                <div class="pt-2 space-y-4">
                    <label class="flex items-start gap-3 cursor-pointer group">
                        <div class="relative flex items-center mt-1">
                            <input type="checkbox" name="terminos" required class="peer h-5 w-5 cursor-pointer appearance-none rounded border border-slate-200 bg-slate-50 transition-all checked:bg-indigo-600 checked:border-indigo-600">
                            <i class="fas fa-check absolute scale-0 peer-checked:scale-100 text-white text-[10px] left-1 transition-transform"></i>
                        </div>
                        <span class="text-xs text-slate-500 font-medium leading-relaxed">
                            Acepto los <a href="<?php echo url('/terminos'); ?>" target="_blank" class="text-indigo-600 hover:underline">términos y condiciones</a> y el tratamiento de mis datos conforme al <a href="<?php echo url('/privacidad'); ?>" target="_blank" class="text-indigo-600 hover:underline">aviso de privacidad</a>.
                        </span>
                    </label>

                    <label class="flex items-start gap-3 cursor-pointer group">
                        <div class="relative flex items-center mt-1">
                            <input type="checkbox" name="publicidad" class="peer h-5 w-5 cursor-pointer appearance-none rounded border border-slate-200 bg-slate-50 transition-all checked:bg-amber-500 checked:border-amber-500">
                            <i class="fas fa-gift absolute scale-0 peer-checked:scale-100 text-white text-[10px] left-1 transition-transform"></i>
                        </div>
                        <span class="text-xs text-slate-500 font-medium leading-relaxed">
                            ¡Quiero ganar <span class="text-amber-500 font-bold">
                                <?php echo (($global_config['modo_lealtad'] ?? 'puntos') == 'sellos') ? '1 SELLO extra' : $global_config['puntos_propaganda'] . ' PUNTOS extra'; ?>
                            </span>! Acepto recibir promociones.
                        </span>
                    </label>
                </div>

                <div class="pt-4">
                    <button type="submit" id="btnRegistro" disabled class="w-full bg-slate-200 text-slate-400 py-4 rounded-2xl font-black text-sm uppercase tracking-widest transition-all shadow-xl opacity-50 cursor-not-allowed">
                        Crear mi Tarjeta
                    </button>
                    <p class="text-center text-[9px] text-slate-400 mt-6 uppercase font-bold tracking-widest">Al unirte aceptas nuestras políticas</p>
                </div>
            </form>
        </div>
        
        <p class="text-center mt-10 text-slate-600 text-sm">
            ¿Ya tienes tarjeta? <a href="<?php echo url('/login'); ?>" class="text-indigo-400 font-bold hover:underline">Inicia sesión aquí</a>
        </p>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        /**
         * Elimina todo lo que no sea dígito y recorta a 10 caracteres.
         */
        function sanitizeTelefono(value) {
            return value.replace(/\D/g, '').substring(0, 10);
        }

        const checkboxTerminos = document.querySelector('input[name="terminos"]');
        const btnRegistro = document.getElementById('btnRegistro');

        checkboxTerminos.addEventListener('change', function() {
            if (this.checked) {
                btnRegistro.disabled = false;
                btnRegistro.classList.remove('bg-slate-200', 'text-slate-400', 'opacity-50', 'cursor-not-allowed');
                btnRegistro.classList.add('bg-indigo-600', 'text-white', 'hover:bg-indigo-500', 'active:scale-95');
            } else {
                btnRegistro.disabled = true;
                btnRegistro.classList.add('bg-slate-200', 'text-slate-400', 'opacity-50', 'cursor-not-allowed');
                btnRegistro.classList.remove('bg-indigo-600', 'text-white', 'hover:bg-indigo-500', 'active:scale-95');
            }
        });
    </script>
</body>
</html>