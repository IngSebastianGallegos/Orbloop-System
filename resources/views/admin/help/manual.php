<!-- manual.php - Manual de Usuario Orbloop -->
<div class="max-w-5xl mx-auto space-y-12 pb-12">
    
    <!-- Encabezado de la Página -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-4xl font-black text-slate-900 tracking-tight mb-2">Manual de Usuario</h1>
            <p class="text-slate-500 font-medium">Todo lo que necesitas saber para dominar tu panel de Orbloop.</p>
        </div>
        <div class="flex items-center gap-3 bg-indigo-50 px-6 py-4 rounded-3xl border border-indigo-100">
            <div class="w-10 h-10 rounded-2xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                <i class="fas fa-book"></i>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase text-indigo-400 tracking-widest leading-none mb-1">Versión</p>
                <p class="text-sm font-bold text-indigo-900 leading-none"><?php echo $brand_config['project_info']['version']; ?></p>
            </div>
        </div>
    </div>

    <!-- Navegación Rápida -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <a href="#dashboard" class="glass-card p-4 rounded-2xl text-center hover:shadow-xl transition-all group">
            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center mx-auto mb-3 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <i class="fas fa-chart-line"></i>
            </div>
            <span class="text-xs font-bold text-slate-700">Dashboard</span>
        </a>
        <a href="#citas" class="glass-card p-4 rounded-2xl text-center hover:shadow-xl transition-all group">
            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center mx-auto mb-3 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <i class="fas fa-clock"></i>
            </div>
            <span class="text-xs font-bold text-slate-700">Citas</span>
        </a>
        <a href="#clientes" class="glass-card p-4 rounded-2xl text-center hover:shadow-xl transition-all group">
            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center mx-auto mb-3 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <i class="fas fa-users"></i>
            </div>
            <span class="text-xs font-bold text-slate-700">Clientes</span>
        </a>
        <a href="#lealtad" class="glass-card p-4 rounded-2xl text-center hover:shadow-xl transition-all group">
            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center mx-auto mb-3 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <i class="fas fa-star"></i>
            </div>
            <span class="text-xs font-bold text-slate-700">Lealtad</span>
        </a>
        <a href="#configuracion" class="glass-card p-4 rounded-2xl text-center hover:shadow-xl transition-all group">
            <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center mx-auto mb-3 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <i class="fas fa-cog"></i>
            </div>
            <span class="text-xs font-bold text-slate-700">Ajustes</span>
        </a>
    </div>

    <!-- Sección: Dashboard -->
    <section id="dashboard" class="scroll-mt-24">
        <div class="glass-card rounded-[2.5rem] overflow-hidden">
            <div class="bg-slate-900 p-8 text-white flex items-center gap-6">
                <div class="w-16 h-16 rounded-3xl bg-white/10 flex items-center justify-center text-3xl">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-black tracking-tight">Panel de Control (Dashboard)</h2>
                    <p class="text-slate-400 font-medium">Vista general del rendimiento de tu negocio.</p>
                </div>
            </div>
            <div class="p-8 md:p-12 grid md:grid-cols-2 gap-12">
                <div class="space-y-6">
                    <div class="flex gap-4">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold shrink-0">1</div>
                        <div>
                            <h4 class="font-bold text-slate-900 mb-1">Métricas en Tiempo Real</h4>
                            <p class="text-sm text-slate-500 leading-relaxed">Visualiza el total de citas hoy, ingresos estimados y nuevos clientes registrados en el último mes.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold shrink-0">2</div>
                        <div>
                            <h4 class="font-bold text-slate-900 mb-1">Próximas Citas</h4>
                            <p class="text-sm text-slate-500 leading-relaxed">Un listado rápido de los clientes que llegarán pronto, permitiéndote marcar asistencia o cancelar con un clic.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold shrink-0">3</div>
                        <div>
                            <h4 class="font-bold text-slate-900 mb-1">Notificaciones Inteligentes</h4>
                            <p class="text-sm text-slate-500 leading-relaxed">Orbloop te avisa instantáneamente cuando un cliente agenda una nueva cita o solicita un canje.</p>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100">
                    <p class="text-[10px] font-black uppercase text-indigo-600 tracking-[0.2em] mb-4">Tip Pro</p>
                    <p class="text-sm text-slate-600 leading-relaxed font-medium">Usa el Dashboard para planificar tu día. Si ves muchas citas "Pendientes", puedes contactar a los clientes desde su perfil para confirmar asistencia.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección: Citas -->
    <section id="citas" class="scroll-mt-24">
        <div class="glass-card rounded-[2.5rem] overflow-hidden">
            <div class="bg-indigo-600 p-8 text-white flex items-center gap-6">
                <div class="w-16 h-16 rounded-3xl bg-white/10 flex items-center justify-center text-3xl">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-black tracking-tight">Gestión de Citas (Agenda)</h2>
                    <p class="text-indigo-100 font-medium">Control total sobre tu calendario y disponibilidad.</p>
                </div>
            </div>
            <div class="p-8 md:p-12">
                <div class="grid md:grid-cols-3 gap-8 mb-12">
                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100">
                        <i class="fas fa-calendar-plus text-indigo-600 mb-4 text-xl"></i>
                        <h4 class="font-bold text-slate-900 mb-2">Agendar Manual</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Crea citas para clientes que te contactan por teléfono o en persona de forma rápida.</p>
                    </div>
                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100">
                        <i class="fas fa-check-circle text-emerald-500 mb-4 text-xl"></i>
                        <h4 class="font-bold text-slate-900 mb-2">Estados de Cita</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Usa los estados "Completada" para otorgar puntos de lealtad automáticamente al cliente.</p>
                    </div>
                    <div class="p-6 rounded-3xl bg-slate-50 border border-slate-100">
                        <i class="fas fa-filter text-slate-400 mb-4 text-xl"></i>
                        <h4 class="font-bold text-slate-900 mb-2">Filtros Avanzados</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Busca por fecha, nombre de cliente o estado para encontrar cualquier registro en segundos.</p>
                    </div>
                </div>
                <div class="bg-indigo-900 rounded-3xl p-8 text-white">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-amber-400">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h4 class="font-bold">Importante</h4>
                    </div>
                    <p class="text-sm text-indigo-200 leading-relaxed">Una cita marcada como "Cancelada" no otorga puntos. Asegúrate de marcar las citas como "Completadas" al finalizar el servicio para mantener a tus clientes motivados.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección: Clientes -->
    <section id="clientes" class="scroll-mt-24">
        <div class="glass-card rounded-[2.5rem] overflow-hidden">
            <div class="bg-slate-100 p-8 text-slate-900 flex items-center gap-6 border-b border-slate-200">
                <div class="w-16 h-16 rounded-3xl bg-white flex items-center justify-center text-3xl shadow-sm border border-slate-200">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-black tracking-tight">Directorio de Clientes</h2>
                    <p class="text-slate-500 font-medium">Base de datos centralizada y perfiles individuales.</p>
                </div>
            </div>
            <div class="p-8 md:p-12 flex flex-col md:flex-row gap-12">
                <div class="flex-1 space-y-8">
                    <div>
                        <h4 class="font-black text-slate-900 uppercase text-[10px] tracking-widest mb-3">Acciones Disponibles</h4>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <i class="fas fa-plus text-indigo-600 mt-1"></i>
                                <span class="text-sm text-slate-600 font-medium"><strong class="text-slate-900">Alta de Clientes:</strong> Registra nuevos clientes con su correo para que puedan usar la tarjeta de lealtad digital.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-history text-indigo-600 mt-1"></i>
                                <span class="text-sm text-slate-600 font-medium"><strong class="text-slate-900">Historial:</strong> Mira cuántas veces ha venido el cliente y qué servicios ha tomado.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fas fa-star text-indigo-600 mt-1"></i>
                                <span class="text-sm text-slate-600 font-medium"><strong class="text-slate-900">Balance de Puntos:</strong> Consulta y ajusta manualmente los puntos o sellos de un cliente si es necesario.</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="w-full md:w-80 shrink-0">
                    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-200 relative overflow-hidden">
                        <div class="relative z-10">
                            <h4 class="text-lg font-black mb-4">Tarjeta Digital</h4>
                            <p class="text-xs text-indigo-100 leading-relaxed mb-6">Cada cliente registrado tiene una "Tarjeta Digital" única a la que accede con su cuenta para ver sus puntos.</p>
                            <div class="bg-white/10 p-4 rounded-2xl border border-white/20">
                                <p class="text-[9px] font-black uppercase tracking-widest text-indigo-200 mb-1">URL de Producción (Ejemplo)</p>
                                <p class="text-[10px] font-mono text-white truncate">tudominio.com/mi_tarjeta</p>
                            </div>
                        </div>
                        <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección: Lealtad -->
    <section id="lealtad" class="scroll-mt-24">
        <div class="glass-card rounded-[2.5rem] overflow-hidden">
            <div class="bg-amber-400 p-8 text-amber-950 flex items-center gap-6">
                <div class="w-16 h-16 rounded-3xl bg-white/20 flex items-center justify-center text-3xl">
                    <i class="fas fa-star"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-black tracking-tight">Sistema de Lealtad</h2>
                    <p class="text-amber-900 font-medium">Recompensa a tus clientes y fomenta su regreso.</p>
                </div>
            </div>
            <div class="p-8 md:p-12">
                <div class="grid md:grid-cols-2 gap-12">
                    <div>
                        <h4 class="font-bold text-slate-900 mb-4">¿Cómo funciona?</h4>
                        <div class="space-y-6">
                            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                                <h5 class="text-sm font-black text-indigo-600 mb-2 italic">Opción A: Puntos</h5>
                                <p class="text-xs text-slate-500 leading-relaxed">El cliente acumula una cantidad X de puntos por cada cita. Al llegar a una meta, puede canjearlos por premios configurados en "Ajustes".</p>
                            </div>
                            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100">
                                <h5 class="text-sm font-black text-indigo-600 mb-2 italic">Opción B: Tarjeta de Sellos</h5>
                                <p class="text-xs text-slate-500 leading-relaxed">Ideal para cafeterías o salones. Por cada visita recibe 1 sello. Después de 10 sellos, la siguiente visita es gratis o tiene descuento.</p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-8">
                        <div>
                            <h4 class="font-bold text-slate-900 mb-4">Gestión de Canjes</h4>
                            <p class="text-sm text-slate-500 leading-relaxed mb-6">Cuando un cliente solicita un canje desde su panel, aparecerá en tu sección de <strong>Canjes</strong> como "Pendiente".</p>
                            <div class="flex items-center gap-4 p-4 rounded-2xl border-2 border-dashed border-slate-200">
                                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs">
                                    <i class="fas fa-check"></i>
                                </div>
                                <span class="text-xs font-bold text-slate-600">Aprobar un canje descontará los puntos automáticamente.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección: Configuración -->
    <section id="configuracion" class="scroll-mt-24">
        <div class="glass-card rounded-[2.5rem] overflow-hidden">
            <div class="bg-slate-800 p-8 text-white flex items-center gap-6">
                <div class="w-16 h-16 rounded-3xl bg-white/10 flex items-center justify-center text-3xl">
                    <i class="fas fa-cog"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-black tracking-tight">Centro de Control</h2>
                    <p class="text-slate-400 font-medium">Personaliza la experiencia de Orbloop para tu negocio.</p>
                </div>
            </div>
            <div class="p-8 md:p-12">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="space-y-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                            <i class="fas fa-fingerprint"></i>
                        </div>
                        <h5 class="text-xs font-black uppercase text-indigo-400 tracking-widest">Identidad Visual</h5>
                        <p class="text-xs text-slate-500 leading-relaxed">Sube tu logotipo oficial, favicon y el icono de la aplicación. Estos elementos aparecerán en el panel del cliente y en los correos electrónicos.</p>
                    </div>
                    <div class="space-y-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                            <i class="fas fa-concierge-bell"></i>
                        </div>
                        <h5 class="text-xs font-black uppercase text-indigo-400 tracking-widest">Catálogo de Servicios</h5>
                        <p class="text-xs text-slate-500 leading-relaxed">Configura los servicios que ofreces, sus precios y duración. Esto permite que el cliente elija exactamente qué necesita al agendar.</p>
                    </div>
                    <div class="space-y-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h5 class="text-xs font-black uppercase text-indigo-400 tracking-widest">Equipo de Trabajo</h5>
                        <p class="text-xs text-slate-500 leading-relaxed">Registra a tus colaboradores y asígnales especialidades. El sistema permitirá a los clientes elegir con quién desean agendar su cita.</p>
                    </div>
                    <div class="space-y-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h5 class="text-xs font-black uppercase text-indigo-400 tracking-widest">Premios de Lealtad</h5>
                        <p class="text-xs text-slate-500 leading-relaxed">Crea el catálogo de recompensas. Define el nombre del premio y cuántos puntos o sellos cuesta canjearlo.</p>
                    </div>
                    <div class="space-y-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h5 class="text-xs font-black uppercase text-indigo-400 tracking-widest">Regionalización</h5>
                        <p class="text-xs text-slate-500 leading-relaxed">Ajusta la moneda, el formato de hora y la zona horaria para que las citas coincidan siempre con tu horario local.</p>
                    </div>
                    <div class="space-y-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <h5 class="text-xs font-black uppercase text-indigo-400 tracking-widest">Horarios de Atención</h5>
                        <p class="text-xs text-slate-500 leading-relaxed">Define tus días laborables y rangos de horas (mañana/tarde) para que la agenda automática respete tus tiempos de descanso.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer del Manual -->
    <div class="text-center pt-12">
        <p class="text-xs text-slate-400 font-medium">¿Necesitas ayuda adicional? Contacta a tu distribuidor oficial.</p>
        <div class="flex items-center justify-center gap-6 mt-6">
            <a href="mailto:<?php echo $brand_config['legal_entities']['distributor']['contact']['email']; ?>" class="text-indigo-600 font-bold hover:underline text-sm">Email de Soporte</a>
            <div class="w-1 h-1 rounded-full bg-slate-300"></div>
            <a href="<?php echo $brand_config['legal_entities']['distributor']['contact']['website']; ?>" target="_blank" class="text-indigo-600 font-bold hover:underline text-sm">Sitio Web</a>
        </div>
    </div>

</div>

<!-- Script para smooth scroll -->
<script>
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
</script>
