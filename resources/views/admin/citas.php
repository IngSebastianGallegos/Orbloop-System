<?php
$isAjax = isset($_GET['ajax']);

if (!$isAjax) {
    include_once __DIR__ . '/../layouts/header.php';
}

/**
 * UI HELPER: Renders a professional appointment card
 */
function renderCitaCard($ct, $view_mode)
{
    global $global_config;
    $status_classes = [
        'Pendiente' => 'bg-amber-50 text-amber-600 border-amber-100',
        'Confirmada' => 'bg-blue-50 text-blue-600 border-blue-100',
        'Completada' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
        'Cancelada' => 'bg-rose-50 text-rose-600 border-rose-100'
    ];
    $badge_class = $status_classes[$ct['estado']] ?? 'bg-slate-100 text-slate-400 border-slate-200';
    ?>
    <div
        class="group bg-white rounded-[2rem] p-6 border border-slate-100 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-100/30 transition-all duration-300 relative overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
            <!-- Left Info (Col 1-5) - Identidad del Cliente -->
            <div class="md:col-span-5 flex items-center gap-4 min-w-0">
                <div
                    class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors shrink-0">
                    <i class="fas fa-user-circle text-2xl"></i>
                </div>
                <div class="min-w-0">
                    <h5 class="font-black text-slate-800 text-sm tracking-tight leading-tight mb-1">
                        <?php echo htmlspecialchars($ct['cliente_nombre']); ?></h5>
                    <div class="flex flex-wrap items-center gap-2">
                        <?php
                        $iconClass = !empty($ct['servicio_icono']) ? $ct['servicio_icono'] : 'fas fa-cut';
                        if (strpos($iconClass, 'fa') === false) {
                            $brands = ['twitter', 'facebook', 'instagram', 'linkedin', 'github', 'whatsapp', 'tiktok', 'youtube', 'apple', 'google', 'x-twitter'];
                            $prefix = in_array(strtolower($iconClass), $brands) ? "fab" : "fas";
                            $iconClass = "$prefix fa-" . $iconClass;
                        }
                        ?>
                        <span
                            class="text-[9px] font-black text-indigo-500 bg-indigo-50 px-2.5 py-1 rounded-lg flex items-center gap-1.5 shrink-0">
                            <i class="<?php echo htmlspecialchars($iconClass); ?> text-[8px]"></i>
                            <?php echo htmlspecialchars($ct['servicio']); ?>
                        </span>
                        <span class="text-[9px] font-bold text-slate-400 flex items-center gap-1.5 shrink-0">
                            <i class="fas fa-id-badge text-[8px]"></i>
                            <?php echo htmlspecialchars($ct['colaborador_nombre'] ?: 'Sin asignar'); ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Middle Info (Col 6-9) - Tiempo y Estado -->
            <div
                class="md:col-span-4 flex items-center justify-between md:justify-start gap-6 md:gap-10 md:px-8 md:border-l border-slate-100 h-full">
                <div class="shrink-0">
                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1">Horario</p>
                    <p class="text-xs font-black text-slate-700"><?php echo date('h:i A', strtotime($ct['hora'])); ?></p>
                </div>
                <div class="shrink-0">
                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1">Fecha</p>
                    <p class="text-xs font-black text-slate-700"><?php echo date('d M', strtotime($ct['fecha'])); ?></p>
                </div>
                <div class="flex-1 text-right md:text-left">
                    <span
                        class="inline-block px-3 py-1.5 rounded-full text-[8px] font-black uppercase tracking-widest border <?php echo $badge_class; ?> whitespace-nowrap">
                        <?php echo $ct['estado']; ?>
                    </span>
                </div>
            </div>

            <!-- Action Buttons (Col 10-12) - Controles -->
            <div class="md:col-span-3 flex items-center gap-2 justify-end">
                <?php
                $wa_msg = "Hola *" . $ct['cliente_nombre'] . "*, te escribo de *" . ($global_config['nombre_negocio'] ?? 'el negocio') . "* para confirmar tu cita de *" . $ct['servicio'] . "* el día *" . date('d/m', strtotime($ct['fecha'])) . "* a las *" . date('h:i A', strtotime($ct['hora'])) . "*. ¿Confirmas tu asistencia?";
                $wa_link = "https://wa.me/" . preg_replace('/[^0-9]/', '', $ct['cliente_telefono']) . "?text=" . urlencode($wa_msg);
                ?>
                <a href="<?php echo $wa_link; ?>" target="_blank" rel="noopener noreferrer"
                    class="w-10 h-10 rounded-xl bg-green-50 text-green-600 hover:bg-green-600 hover:text-white transition-all shadow-sm flex items-center justify-center shrink-0"
                    title="WhatsApp">
                    <i class="fab fa-whatsapp text-lg"></i>
                </a>

                <?php if ($ct['estado'] != 'Completada' && $ct['estado'] != 'Cancelada'): ?>

                    <?php if ($ct['estado'] == 'Pendiente'): ?>
                        <!-- Paso 1: Confirmar -->
                        <a href="<?php echo url('/api/citas/actions?confirm_id=' . $ct['id']); ?>"
                            class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all shadow-sm flex items-center justify-center shrink-0"
                            title="Paso 1: Confirmar Asistencia">
                            <i class="fas fa-thumbs-up text-xs"></i>
                        </a>
                    <?php elseif ($ct['estado'] == 'Confirmada'): ?>
                        <!-- Paso 2: Finalizar/Cobrar -->
                        <button onclick="workflowCheckout(<?php echo $ct['id']; ?>, <?php echo $ct['cliente_id']; ?>)"
                            class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all shadow-sm flex items-center justify-center shrink-0"
                            title="Paso 2: Cobrar y Finalizar">
                            <i class="fas fa-check-double text-sm"></i>
                        </button>
                    <?php endif; ?>

                    <!-- Siempre disponible para cancelar si está activa -->
                    <a href="<?php echo url('/api/citas/actions?cancel_id=' . $ct['id']); ?>"
                        onclick="return confirm('¿Seguro que deseas cancelar esta cita?')"
                        class="w-10 h-10 rounded-xl bg-rose-50 text-rose-400 hover:bg-rose-500 hover:text-white transition-all shadow-sm flex items-center justify-center shrink-0"
                        title="Cancelar Cita">
                        <i class="fas fa-times text-xs"></i>
                    </a>
                <?php endif; ?>
                <a href="<?php echo url('/mi_tarjeta?id=' . $ct['cliente_id']); ?>" target="_blank"
                    class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-indigo-600 hover:text-white transition-all shadow-sm flex items-center justify-center shrink-0"
                    title="Ficha del Cliente">
                    <i class="fas fa-external-link-alt text-xs"></i>
                </a>
            </div>
        </div>
    </div>
    <?php
}
?>

<?php if (!$isAjax): ?>
<?php if ($vencidas_count > 0): ?>
    <div
        class="mb-6 bg-rose-50 border border-rose-100 p-6 rounded-[2rem] flex flex-col md:flex-row md:items-center justify-between gap-6 animate-in slide-in-from-top-4 duration-500">
        <div class="flex items-center gap-5">
            <div
                class="w-14 h-14 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center text-2xl shadow-inner">
                <i class="fas fa-clock-rotate-left"></i>
            </div>
            <div>
                <h4 class="text-rose-900 font-black uppercase tracking-widest text-xs mb-1">Citas sin finalizar de días
                    anteriores</h4>
                <p class="text-rose-600/70 text-sm font-bold">Tienes <span
                        class="text-rose-600 font-black underline"><?php echo $vencidas_count; ?></span> citas pendientes
                    que ya pasaron de fecha. </p>
            </div>
        </div>
        <div class="flex gap-3">
            <a href="<?php echo url('/citas?view=todas'); ?>"
                class="px-6 py-3 bg-white text-rose-600 border border-rose-200 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                Revisar Todo
            </a>
        </div>
    </div>
<?php endif; ?>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
    <div>
        <h3 class="text-3xl font-black text-slate-800 tracking-tighter italic">Agenda de Citas</h3>
        <p class="text-slate-400 font-bold text-xs uppercase tracking-widest mt-1">
            <?php
            if ($view_mode == 'hoy') {
                echo "Mostrando: " . date(($global_config['format_date'] ?? 'd/m/Y'), strtotime($view_date));
            } elseif ($view_mode == 'proximas') {
                echo "Próximas Citas Agendadas";
            } else {
                echo "Historial Completo de Servicios";
            }
            ?>
        </p>
    </div>
    <button onclick="document.getElementById('modalAddCita').classList.remove('hidden')"
        class="bg-indigo-600 text-white px-6 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] shadow-xl shadow-indigo-100 hover:bg-slate-900 transition-all flex items-center gap-2 self-start">
        <i class="fas fa-calendar-plus text-base"></i>
        Nueva Cita
    </button>
</div>

<!-- Filters Tabs -->
<div class="flex flex-wrap items-center gap-4 mb-10">
    <div class="bg-white p-2 rounded-[1.5rem] shadow-sm border border-slate-100 flex gap-1">
        <a href="<?php echo url('/citas?view=hoy'); ?>"
            class="px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all <?php echo $view_mode == 'hoy' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-slate-400 hover:bg-slate-50'; ?>">
            Hoy
        </a>
        <a href="<?php echo url('/citas?view=proximas'); ?>"
            class="px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all <?php echo $view_mode == 'proximas' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-slate-400 hover:bg-slate-50'; ?>">
            Próximas
        </a>
        <a href="<?php echo url('/citas?view=todas'); ?>"
            class="px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all <?php echo $view_mode == 'todas' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-slate-400 hover:bg-slate-50'; ?>">
            Todas
        </a>
    </div>

    <?php if ($view_mode == 'hoy'): ?>
        <div class="bg-white p-2 rounded-[1.5rem] shadow-sm border border-slate-100 flex items-center gap-3">
            <i class="fas fa-calendar-day text-indigo-500 ml-3"></i>
            <form class="flex items-center">
                <input type="hidden" name="view" value="hoy">
                <input type="date" name="date" value="<?php echo $view_date; ?>" onchange="this.form.submit()"
                    class="bg-transparent border-none outline-none font-black text-slate-700 text-xs uppercase cursor-pointer">
            </form>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Appointments Layout -->
<div id="citas-grid-container" class="grid grid-cols-1 gap-8">
    <?php if ($isAjax) ob_start(); ?>
    <?php if ($view_mode == 'hoy'): ?>
        <!-- Sección EN ESPERA -->
        <div>
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span> En Espera / Fila
            </h4>
            <div class="space-y-4">
                <?php if (empty($citas_espera)): ?>
                    <p class="text-sm text-slate-400 italic bg-white p-6 rounded-2xl border border-dashed border-slate-200">No
                        hay clientes en espera.</p>
                <?php else: ?>
                    <?php foreach ($citas_espera as $ct): ?>
                        <?php renderCitaCard($ct, $view_mode); ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sección ATENDIDOS -->
        <?php if (!empty($citas_atendidos)): ?>
            <div class="pt-8 border-t border-slate-100">
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-slate-300"></span> Finalizados / Atendidos
                </h4>
                <div class="space-y-4 opacity-70 grayscale-[0.5]">
                    <?php foreach ($citas_atendidos as $ct): ?>
                        <?php renderCitaCard($ct, $view_mode); ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <!-- Vistas de Próximas o Todas -->
        <div class="space-y-4">
            <?php if (empty($citas)): ?>
                <div class="bg-white p-12 rounded-3xl text-center border border-dashed border-slate-200 uppercase">
                    <i class="fas fa-calendar-times text-slate-200 text-4xl mb-4"></i>
                    <p class="text-slate-400 font-bold">No hay registros para mostrar</p>
                </div>
            <?php else: ?>
                <?php foreach ($citas as $ct): ?>
                    <?php renderCitaCard($ct, $view_mode); ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <?php if ($isAjax) { echo ob_get_clean(); exit; } ?>
</div>

<!-- Modal Add Appointment -->
<div id="modalAddCita"
    class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h4 class="text-xl font-bold text-slate-800">Agendar Cita</h4>
            <button onclick="document.getElementById('modalAddCita').classList.add('hidden')"
                class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?php echo url('/api/citas/actions'); ?>" method="POST" class="p-8 grid grid-cols-2 gap-6">
            <input type="hidden" name="action" value="add_appointment">
            <input type="hidden" name="cliente_id" id="real_cliente_id">

            <div class="col-span-2">
                <label for="cliente_id_input"
                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Cliente (Busca
                    por nombre o ID)</label>
                <input list="clientes_datalist" id="cliente_id_input" name="cliente_search"
                    oninput="validarClienteInput(this.value)" required placeholder="Escribe para buscar..."
                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none outline-none focus:ring-2 focus:ring-indigo-500 font-bold text-slate-700 transition-all">
                <datalist id="clientes_datalist">
                    <?php foreach ($clientes_lista as $cl): ?>
                        <option value="<?php echo $cl['id'] . " - " . htmlspecialchars($cl['nombre']); ?>">
                        <?php endforeach; ?>
                </datalist>

                <!-- Preview del Cliente Seleccionado (Reutilizando lógica existente) -->
                <div id="cliente_preview"
                    class="hidden mt-4 p-4 rounded-2xl bg-indigo-50 border border-indigo-100 animate-in fade-in slide-in-from-top-2 duration-300">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-black text-xs"
                            id="preview_initial">?</div>
                        <div>
                            <p class="text-xs font-black text-indigo-900 leading-none mb-1" id="preview_nombre">
                                Cargando...</p>
                            <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest" id="preview_id">
                                ID: #0000</p>
                        </div>
                    </div>
                </div>
                <p id="cliente_not_found"
                    class="hidden text-[10px] text-rose-500 mt-2 font-black uppercase tracking-widest italic">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Cliente no encontrado
                </p>
            </div>

            <div>
                <label for="fecha_cita"
                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Fecha</label>
                <input type="date" id="fecha_cita" name="fecha" required value="<?php echo date('Y-m-d'); ?>"
                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none outline-none focus:ring-2 focus:ring-indigo-500 font-bold">
            </div>
            <div>
                <label for="hora_cita"
                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Hora</label>
                <input type="time" id="hora_cita" name="hora" required value="<?php echo date('H:i'); ?>"
                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none outline-none focus:ring-2 focus:ring-indigo-500 font-bold">
            </div>

            <div class="col-span-2">
                <label for="servicio_cita"
                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Servicio /
                    Tratamiento</label>
                <select id="servicio_cita" name="servicio" required
                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none outline-none focus:ring-2 focus:ring-indigo-500 font-bold text-slate-700">
                    <option value="">Selecciona un servicio...</option>
                    <?php foreach ($servicios_lista as $sv): ?>
                        <option value="<?php echo htmlspecialchars($sv['nombre']); ?>">
                            <?php echo htmlspecialchars($sv['nombre']); ?>
                            (<?php echo $global_config['moneda'] . $sv['precio']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-span-2">
                <label for="colaborador_cita"
                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Asignar a
                    Staff</label>
                <select id="colaborador_cita" name="colaborador_id" required
                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none outline-none focus:ring-2 focus:ring-indigo-500 font-bold text-slate-700">
                    <option value="">¿Quién atenderá?</option>
                    <?php foreach ($colaboradores_lista as $co): ?>
                        <option value="<?php echo $co['id']; ?>"><?php echo htmlspecialchars($co['nombre']); ?> -
                            <?php echo $co['especialidad']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-span-2 pt-6">
                <button type="submit"
                    class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black uppercase tracking-widest text-xs shadow-2xl shadow-indigo-100 hover:bg-indigo-600 transition-all flex items-center justify-center gap-3">
                    <i class="fas fa-save text-base"></i>
                    Confirmar Agenda
                </button>
                <button type="button" onclick="document.getElementById('modalAddCita').classList.add('hidden')"
                    class="w-full py-4 text-slate-400 font-bold text-[10px] uppercase tracking-widest mt-2">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Checkout (Confirmación de Pago/Servicio) -->
<div id="modalConfirm"
    class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-6">
    <div class="bg-white rounded-[3rem] p-10 max-w-sm w-full shadow-2xl animate-in zoom-in duration-300">
        <div class="text-center">
            <div
                class="w-24 h-24 bg-emerald-600 text-white rounded-[2.5rem] mx-auto mb-8 flex items-center justify-center text-4xl shadow-xl shadow-emerald-100">
                <i class="fas fa-check-double"></i>
            </div>
            <p id="conf_id" class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1"></p>
            <h3 id="conf_nombre" class="text-2xl font-black text-slate-800 mb-2 tracking-tighter"></h3>

            <div class="bg-slate-50 rounded-3xl p-6 mb-8 border border-slate-100">
                <p id="conf_puntos" class="text-xl font-black text-indigo-600 mb-1"></p>
                <p id="conf_visita" class="text-[10px] font-bold text-slate-400 uppercase tracking-widest"></p>
            </div>

            <div id="conf_appointment"
                class="rounded-[2rem] p-6 mb-8 border border-emerald-100 bg-emerald-50 text-left">
                <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest block mb-1">DETALLES DEL
                    SERVICIO</span>
                <p id="conf_cita_info" class="text-sm font-black text-slate-800 mb-6"></p>

                <div class="space-y-4 pt-6 border-t border-emerald-100">
                    <label for="check_pago" class="flex items-center gap-4 cursor-pointer group">
                        <input type="checkbox" id="check_pago"
                            class="w-6 h-6 rounded-xl border-2 border-slate-200 text-emerald-600 focus:ring-emerald-500 transition-all cursor-pointer">
                        <span class="text-xs font-bold text-slate-500 group-hover:text-slate-800 tracking-tight">Cobra
                            el servicio primero</span>
                    </label>
                    <label for="check_servicio" class="flex items-center gap-4 cursor-pointer group">
                        <input type="checkbox" id="check_servicio"
                            class="w-6 h-6 rounded-xl border-2 border-slate-200 text-emerald-600 focus:ring-emerald-500 transition-all cursor-pointer">
                        <span
                            class="text-xs font-bold text-slate-500 group-hover:text-slate-800 tracking-tight">Servicio
                            finalizado con éxito</span>
                    </label>

                    <div id="prize_redeem_section" class="hidden mt-6 pt-6 border-t border-emerald-100">
                        <label for="redeem_prize_id"
                            class="block text-[10px] font-black text-amber-500 uppercase tracking-widest mb-3">¿Canjea
                            algún premio?</label>
                        <select id="redeem_prize_id"
                            class="w-full px-4 py-4 bg-amber-50 border-none rounded-2xl text-xs font-black text-amber-700 outline-none">
                            <option value="">No canjear premio ahora</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-4">
                <button id="conf_btn_finalizar" disabled
                    class="w-full py-5 bg-slate-100 text-slate-400 rounded-2xl font-black uppercase tracking-widest text-xs transition-all flex items-center justify-center gap-3 cursor-not-allowed">
                    <i class="fas fa-flag-checkered text-base"></i> Finalizar y Acreditar
                </button>
                <button onclick="document.getElementById('modalConfirm').classList.add('hidden')"
                    class="w-full py-4 text-slate-400 font-bold hover:text-rose-500 transition-all text-xs uppercase tracking-widest">
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function workflowCheckout(citaId, clienteId) {
        // 1. Mostrar loading o algo similar si fuera necesario
        fetch(`${APP_URL}api/client-info?id=${clienteId}&cita_id=${citaId}`)
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    alert("Error al cargar datos del cliente");
                } else {
                    // Inyectar datos en el modal
                    document.getElementById('conf_id').innerText = "#" + String(data.id).padStart(4, '0');
                    document.getElementById('conf_nombre').innerText = data.nombre;
                    document.getElementById('conf_puntos').innerText = data.visual_balance + " " + (data.tipo_tarjeta == 'sellos' ? 'Sellos' : 'Puntos');
                    document.getElementById('conf_visita').innerText = "Última visita: " + (data.ultima_visita_fmt || 'Nunca');
                    document.getElementById('conf_cita_info').innerText = data.proxima_cita + " (" + data.servicio_cita + ")";

                    const redeemSection = document.getElementById('prize_redeem_section');
                    const redeemSelect = document.getElementById('redeem_prize_id');

                    if (data.premios_disponibles > 0) {
                        redeemSection.classList.remove('hidden');
                        redeemSelect.innerHTML = '<option value="">No entregar premio ahora</option>';
                        data.lista_premios.forEach(p => {
                            redeemSelect.innerHTML += `<option value="${p.id}">${p.nombre} (-${p.puntos_requeridos} pts)</option>`;
                        });
                    } else {
                        redeemSection.classList.add('hidden');
                    }

                    // Reset Checkboxes
                    const cp = document.getElementById('check_pago');
                    const cs = document.getElementById('check_servicio');
                    const bf = document.getElementById('conf_btn_finalizar');
                    cp.checked = false;
                    cs.checked = false;

                    const validate = () => {
                        if (cp.checked && cs.checked) {
                            bf.disabled = false;
                            bf.className = "w-full py-5 bg-emerald-600 text-white rounded-2xl font-black uppercase tracking-widest text-[10px] shadow-xl shadow-emerald-100 hover:bg-slate-900 transition-all flex items-center justify-center gap-3 cursor-pointer animate-in fade-in";
                        } else {
                            bf.disabled = true;
                            bf.className = "w-full py-5 bg-slate-100 text-slate-400 rounded-2xl font-black uppercase tracking-widest text-[10px] transition-all flex items-center justify-center gap-3 cursor-not-allowed";
                        }
                    };

                    cp.onchange = validate;
                    cs.onchange = validate;
                    bf.onclick = () => {
                        // Acción de finalización
                        const premioId = redeemSelect.value;
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `${APP_URL}api/citas/actions`;

                        const inputs = {
                            'action': 'complete_appointment',
                            'id': citaId,
                            'premio_id': premioId,
                            'return_to': '/citas?view=<?php echo $view_mode; ?>&date=<?php echo $view_date; ?>'
                        };

                        for (let key in inputs) {
                            const inp = document.createElement('input');
                            inp.type = 'hidden'; inp.name = key; inp.value = inputs[key];
                            form.appendChild(inp);
                        }

                        document.body.appendChild(form);
                        form.submit();
                    };

                    document.getElementById('modalConfirm').classList.remove('hidden');
                }
            });
    }

    // Nueva Lógica de Búsqueda y Confirmación (Reutilizando api/get_client.php)
    function validarClienteInput(val) {
        const preview = document.getElementById('cliente_preview');
        const notFound = document.getElementById('cliente_not_found');
        const btnSubmit = document.querySelector('#modalAddCita button[type="submit"]');

        // Extraer solo el ID si viene en formato "ID - Nombre"
        let cleanId = val.split(' - ')[0].trim();

        if (!cleanId || cleanId.length < 1) {
            preview.classList.add('hidden');
            notFound.classList.add('hidden');
            return;
        }

        fetch(`api/client-info?id=${cleanId}`)
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    preview.classList.add('hidden');
                    notFound.classList.remove('hidden');
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    notFound.classList.add('hidden');
                    preview.classList.remove('hidden');
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');

                    document.getElementById('preview_nombre').innerText = data.nombre;
                    document.getElementById('preview_id').innerText = "Confirmado: #" + String(data.id).padStart(4, '0');
                    document.getElementById('preview_initial').innerText = data.nombre.charAt(0).toUpperCase();

                    // IMPORTANTE: Guardamos el ID real en el campo oculto para el SQL
                    document.getElementById('real_cliente_id').value = data.id;
                }
            })
            .catch(() => {
                preview.classList.add('hidden');
                document.getElementById('real_cliente_id').value = "";
            });
    }

    // --- Escucha de Notificaciones para Actualización Silenciosa ---
    document.addEventListener('notification_received', function(e) {
        // Si llega cualquier notificación, refrescamos la lista de citas en silencio
        const url = new URL(window.location.href);
        url.searchParams.set('ajax', '1');

        fetch(url)
            .then(res => res.text())
            .then(html => {
                const container = document.getElementById('citas-grid-container');
                if (container) {
                    // Actualización directa sin parpadeo
                    container.innerHTML = html;
                }
            });
    });

</script>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>