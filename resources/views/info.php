<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - <?php echo htmlspecialchars($global_config['nombre_negocio'] ?? 'Orbloop'); ?></title>
    <link rel="icon" type="image/png" href="<?php echo !empty($global_config['favicon']) ? url($global_config['favicon']) : url('assets/images/icono_orbloop.png'); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); }
        .gradient-bg { background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); }
    </style>
</head>
<body class="bg-indigo-50 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    
    <!-- Elementos Decorativos -->
    <div class="absolute top-0 left-0 w-full h-96 bg-indigo-600 rounded-b-[4rem] -z-10 shadow-2xl"></div>
    <div class="absolute top-20 left-10 w-32 h-32 bg-white/10 rounded-full blur-2xl -z-10"></div>
    <div class="absolute top-40 right-10 w-48 h-48 bg-indigo-400/20 rounded-full blur-3xl -z-10"></div>

    <div class="w-full max-w-sm mt-10">
        <!-- Tarjeta Principal -->
        <div class="bg-white rounded-[2.5rem] p-8 shadow-2xl border border-white/50 relative">
            
            <!-- Foto / Logo -->
            <div class="w-32 h-32 mx-auto rounded-[2rem] bg-slate-50 shadow-lg border-4 border-white flex items-center justify-center p-4 -mt-20 relative z-10 overflow-hidden">
                <?php if(!empty($global_config['logo'])): ?>
                    <img src="<?php echo url($global_config['logo']); ?>" alt="Logo" class="w-full h-full object-contain">
                <?php else: ?>
                    <i class="fas fa-store text-5xl text-indigo-200"></i>
                <?php endif; ?>
            </div>

            <!-- Información Principal -->
            <div class="text-center mt-6 mb-8">
                <h1 class="text-2xl font-black text-slate-800 tracking-tight"><?php echo htmlspecialchars($global_config['nombre_negocio'] ?? 'Mi Negocio'); ?></h1>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-1">Servicios y Lealtad</p>
                
                <?php if(!empty($global_config['direccion'])): ?>
                <div class="mt-4 inline-flex items-center gap-2 bg-slate-50 px-4 py-2 rounded-full border border-slate-100 text-xs font-bold text-slate-500">
                    <i class="fas fa-map-marker-alt text-indigo-400"></i>
                    <span><?php echo htmlspecialchars($global_config['direccion']); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <!-- Botones de Acción (Redes y Contacto) -->
            <div class="grid grid-cols-4 gap-3 mb-8">
                <?php if(!empty($global_config['whatsapp_phone'])): ?>
                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $global_config['whatsapp_phone']); ?>" target="_blank" class="aspect-square rounded-2xl bg-emerald-50 text-emerald-500 flex flex-col items-center justify-center gap-1 hover:bg-emerald-500 hover:text-white transition-all shadow-sm">
                    <i class="fab fa-whatsapp text-2xl"></i>
                </a>
                <?php endif; ?>

                <?php if(!empty($global_config['instagram_url'])): ?>
                <a href="<?php echo htmlspecialchars($global_config['instagram_url']); ?>" target="_blank" class="aspect-square rounded-2xl bg-pink-50 text-pink-500 flex flex-col items-center justify-center gap-1 hover:bg-pink-500 hover:text-white transition-all shadow-sm">
                    <i class="fab fa-instagram text-2xl"></i>
                </a>
                <?php endif; ?>

                <?php if(!empty($global_config['facebook_url'])): ?>
                <a href="<?php echo htmlspecialchars($global_config['facebook_url']); ?>" target="_blank" class="aspect-square rounded-2xl bg-blue-50 text-blue-500 flex flex-col items-center justify-center gap-1 hover:bg-blue-500 hover:text-white transition-all shadow-sm">
                    <i class="fab fa-facebook-f text-xl"></i>
                </a>
                <?php endif; ?>

                <?php if(!empty($global_config['direccion'])): ?>
                <a href="https://maps.google.com/?q=<?php echo urlencode($global_config['direccion']); ?>" target="_blank" class="aspect-square rounded-2xl bg-indigo-50 text-indigo-500 flex flex-col items-center justify-center gap-1 hover:bg-indigo-500 hover:text-white transition-all shadow-sm">
                    <i class="fas fa-directions text-2xl"></i>
                </a>
                <?php endif; ?>
            </div>

            <!-- Llamados a la Acción (CTA) -->
            <div class="space-y-3">
                <a href="<?php echo url('/login'); ?>" class="w-full flex items-center justify-between p-4 rounded-2xl bg-indigo-600 text-white hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center backdrop-blur-sm">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="text-left">
                            <p class="font-black text-sm">Agendar Cita</p>
                            <p class="text-[10px] text-indigo-200 uppercase tracking-widest font-bold">Reserva tu espacio</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                </a>

                <a href="<?php echo url('/registro'); ?>" class="w-full flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-100 text-slate-700 hover:bg-slate-100 transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm text-indigo-500">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="text-left">
                            <p class="font-black text-sm">Programa de Lealtad</p>
                            <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">Únete y gana premios</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right opacity-30 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                </a>
            </div>

            <div class="mt-8 text-center">
                <a href="<?php echo url('/'); ?>" class="text-[10px] font-bold text-slate-300 hover:text-indigo-400 transition-colors uppercase tracking-widest flex items-center justify-center gap-2">
                    <i class="fas fa-home"></i> Ir a la página principal
                </a>
            </div>
            
        </div>
        
        <!-- Footer de la Tarjeta -->
        <div class="mt-8 text-center text-[10px] font-bold text-indigo-300 uppercase tracking-widest">
            Impulsado por <span class="text-indigo-400">Orbloop</span>
        </div>
    </div>

</body>
</html>
