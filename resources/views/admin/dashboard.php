<?php
$isAjax = isset($_GET['ajax']);

if (!$isAjax) {
    include_once __DIR__ . '/../layouts/header.php';
}
?>

<div id="dashboard-content-container">
    <?php if ($isAjax) ob_start(); ?>

<div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <div class="animate-in fade-in slide-in-from-left duration-700">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">
            <?php 
                $hour = date('H');
                $greeting = "¡Buen día!";
                if($hour >= 12 && $hour < 19) $greeting = "¡Buenas tardes!";
                if($hour >= 19 || $hour < 5) $greeting = "¡Buenas noches!";
                echo $greeting;
            ?>
        </h2>
        <p class="text-slate-500 font-medium mt-1">Este es el resumen de tu negocio para hoy, <span class="text-indigo-600 font-bold"><?php echo date('d \d\e F, Y'); ?></span></p>
    </div>
    <div class="flex items-center gap-3">
        <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-2 pr-4">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-circle text-[8px] animate-pulse"></i>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest leading-none mb-1">Estado Sistema</p>
                <p class="text-xs font-bold text-slate-700 leading-none">Operativo • Online</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <!-- Stat Card: Clientes -->
    <div class="group bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-indigo-100/40 transition-all duration-500 relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50/50 rounded-full blur-2xl group-hover:bg-indigo-100 transition-colors"></div>
        <div class="relative z-10">
            <div class="flex items-start justify-between mb-6">
                <div class="w-14 h-14 bg-indigo-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-indigo-200 group-hover:scale-110 transition-transform duration-500">
                    <i class="fas fa-users"></i>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-black text-indigo-500 bg-indigo-50 px-2 py-1 rounded-lg">TOTAL</span>
                </div>
            </div>
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Clientes</p>
            <h3 class="text-4xl font-black text-slate-800 tracking-tighter"><?php echo number_format($stats['total_clientes']); ?></h3>
        </div>
    </div>
    
    <!-- Stat Card: Hoy -->
    <div class="group bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-blue-100/40 transition-all duration-500 relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50/50 rounded-full blur-2xl group-hover:bg-blue-100 transition-colors"></div>
        <div class="relative z-10">
            <div class="flex items-start justify-between mb-6">
                <div class="w-14 h-14 bg-blue-500 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-blue-200 group-hover:scale-110 transition-transform duration-500">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-black text-blue-500 bg-blue-50 px-2 py-1 rounded-lg">HOY</span>
                </div>
            </div>
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Citas Agendadas</p>
            <h3 class="text-4xl font-black text-slate-800 tracking-tighter"><?php echo $stats['citas_hoy']; ?></h3>
        </div>
    </div>

    <!-- Stat Card: Lealtad -->
    <div class="group bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-amber-100/40 transition-all duration-500 relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50/50 rounded-full blur-2xl group-hover:bg-amber-100 transition-colors"></div>
        <div class="relative z-10">
            <div class="flex items-start justify-between mb-6">
                <div class="w-14 h-14 bg-amber-500 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-amber-200 group-hover:scale-110 transition-transform duration-500">
                    <i class="fas fa-gem"></i>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-black text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">LEALTAD</span>
                </div>
            </div>
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Puntos Emitidos</p>
            <h3 class="text-4xl font-black text-slate-800 tracking-tighter"><?php echo number_format($stats['puntos_totales']); ?></h3>
        </div>
    </div>

    <!-- Stat Card: Pendientes -->
    <div class="group bg-white p-7 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-rose-100/40 transition-all duration-500 relative overflow-hidden">
        <div class="absolute -right-4 -top-4 w-24 h-24 bg-rose-50/50 rounded-full blur-2xl group-hover:bg-rose-100 transition-colors"></div>
        <div class="relative z-10">
            <div class="flex items-start justify-between mb-6">
                <div class="w-14 h-14 bg-rose-500 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-rose-200 group-hover:scale-110 transition-transform duration-500">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="text-right">
                    <span class="text-[10px] font-black text-rose-500 bg-rose-50 px-2 py-1 rounded-lg">ESPERA</span>
                </div>
            </div>
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Por Atender</p>
            <h3 class="text-4xl font-black text-slate-800 tracking-tighter"><?php echo $stats['citas_pendientes']; ?></h3>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <!-- Appointments Table (List) -->
    <div class="lg:col-span-2 space-y-6">
        <div class="flex items-center justify-between px-2">
            <div>
                <h4 class="text-xl font-black text-slate-800">Citas Recientes</h4>
                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mt-1">Monitorea la actividad en tiempo real</p>
            </div>
            <a href="<?php echo url('/citas'); ?>" class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-indigo-600 hover:text-white transition-all shadow-sm shadow-indigo-100">Ver Todas</a>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50/50 text-slate-400 text-[10px] uppercase font-black tracking-widest">
                        <tr>
                            <th class="px-8 py-5">Cliente / Servicio</th>
                            <th class="px-8 py-5 text-center">Programación</th>
                            <th class="px-8 py-5 text-right">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if(empty($recent_appointments)): ?>
                            <tr><td colspan="3" class="px-8 py-20 text-center text-slate-300 font-medium italic">No hay actividad reciente.</td></tr>
                        <?php else: ?>
                            <?php foreach($recent_appointments as $app): ?>
                            <tr class="group hover:bg-indigo-50/30 transition-all duration-300">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 font-black text-xs border border-slate-200 group-hover:bg-white group-hover:text-indigo-600 group-hover:border-indigo-100 transition-all">
                                            <?php echo substr($app['cliente_nombre'], 0, 1); ?>
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800 group-hover:text-indigo-600 transition-colors"><?php echo htmlspecialchars($app['cliente_nombre']); ?></p>
                                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight"><?php echo htmlspecialchars($app['servicio']); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-center">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="text-xs font-black text-slate-700 bg-slate-100 px-2 py-0.5 rounded-md mb-1"><?php echo date('d M', strtotime($app['fecha'])); ?></span>
                                        <span class="text-[10px] text-slate-400 font-bold"><?php echo date('h:i A', strtotime($app['hora'])); ?></span>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <?php 
                                        $status_classes = [
                                            'Pendiente' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            'Confirmada' => 'bg-blue-50 text-blue-600 border-blue-100',
                                            'Completada' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                            'Cancelada' => 'bg-rose-50 text-rose-600 border-rose-100'
                                        ];
                                    ?>
                                    <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest border <?php echo $status_classes[$app['estado']]; ?>">
                                        <?php echo $app['estado']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Access Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="<?php echo url('/citas?action=new'); ?>" class="bg-indigo-600 p-6 rounded-3xl text-white shadow-lg shadow-indigo-100 hover:scale-105 active:scale-95 transition-all group">
                <i class="fas fa-calendar-plus text-2xl mb-3 opacity-80 group-hover:opacity-100"></i>
                <p class="font-black text-xs uppercase tracking-widest">Agendar</p>
            </a>
            <a href="<?php echo url('/clientes'); ?>" class="bg-white p-6 rounded-3xl text-slate-700 border border-slate-100 shadow-sm hover:border-indigo-200 hover:shadow-lg transition-all group">
                <i class="fas fa-user-friends text-2xl mb-3 text-indigo-500 opacity-60 group-hover:opacity-100"></i>
                <p class="font-black text-xs uppercase tracking-widest">Clientes</p>
            </a>
            <a href="<?php echo url('/lealtad'); ?>" class="bg-white p-6 rounded-3xl text-slate-700 border border-slate-100 shadow-sm hover:border-amber-200 hover:shadow-lg transition-all group">
                <i class="fas fa-gift text-2xl mb-3 text-amber-500 opacity-60 group-hover:opacity-100"></i>
                <p class="font-black text-xs uppercase tracking-widest">Premios</p>
            </a>
            <a href="<?php echo url('/configuracion'); ?>" class="bg-white p-6 rounded-3xl text-slate-700 border border-slate-100 shadow-sm hover:border-slate-300 hover:shadow-lg transition-all group">
                <i class="fas fa-cog text-2xl mb-3 text-slate-400 opacity-60 group-hover:opacity-100"></i>
                <p class="font-black text-xs uppercase tracking-widest">Ajustes</p>
            </a>
        </div>
    </div>

    <!-- Right Sidebar: Scanner & Top Clientes -->
    <div class="space-y-8">
        <!-- QR Scanner Hero -->
        <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-2xl shadow-slate-200">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-500/20 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <h4 class="font-black uppercase tracking-tighter text-xl mb-2 italic">Check-in Cliente</h4>
                <p class="text-xs text-slate-400 font-bold mb-6">Escanea el código QR de la tarjeta digital</p>
                
                <div id="qr-reader" class="rounded-3xl border-none overflow-hidden bg-slate-800 shadow-inner"></div>
                
                <div class="mt-8">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="h-px bg-slate-800 flex-1"></div>
                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Ó Búsqueda por Teléfono</span>
                        <div class="h-px bg-slate-800 flex-1"></div>
                    </div>
                    <div class="flex gap-2">
                        <input type="text" id="manual_id" onkeydown="if(event.key === 'Enter') buscarManual()" placeholder="ID o Teléfono..." class="flex-1 px-5 py-4 bg-slate-800 border-none rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 text-sm font-bold placeholder:text-slate-600 transition-all">
                        <button onclick="buscarManual()" class="bg-indigo-600 text-white w-14 rounded-2xl flex items-center justify-center hover:bg-indigo-500 transition-all shadow-lg shadow-indigo-900/20">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mini Ranking -->
        <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm relative overflow-hidden">
            <div class="flex items-center justify-between mb-6">
                <h4 class="font-black text-slate-800 uppercase tracking-tighter italic">Ranking VIP</h4>
                <i class="fas fa-crown text-amber-400"></i>
            </div>
            <div class="space-y-4">
                <?php $rank = 1; foreach($top_customers as $cust): ?>
                <div class="flex items-center justify-between p-4 rounded-3xl bg-slate-50/50 hover:bg-slate-50 transition-all border border-transparent hover:border-slate-100">
                    <div class="flex items-center gap-4">
                        <div class="text-xs font-black text-slate-300 w-4">#<?php echo $rank++; ?></div>
                        <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-xs font-black border border-slate-100 shadow-sm">
                            <?php echo substr($cust['nombre'], 0, 1); ?>
                        </div>
                        <div>
                            <p class="text-sm font-black text-slate-700"><?php echo htmlspecialchars($cust['nombre']); ?></p>
                            <p class="text-[10px] font-bold text-amber-500 uppercase tracking-widest"><?php echo $cust['puntos_acumulados']; ?> pts</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-[10px] text-slate-300"></i>
                </div>
                <?php endforeach; ?>
            </div>
            <a href="<?php echo url('/registro'); ?>" class="mt-6 w-full py-4 bg-slate-50 text-slate-600 rounded-2xl font-black uppercase tracking-widest text-[10px] hover:bg-slate-900 hover:text-white transition-all inline-block text-center border border-slate-100">
                <i class="fas fa-plus-circle mr-2"></i> Registrar Nuevo
            </a>
        </div>
    </div>
</div>

<!-- Modal Confirmación -->
<div id="modalConfirm" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-6">
    <div class="bg-white rounded-[3rem] p-10 max-w-sm w-full shadow-2xl animate-in zoom-in duration-300">
        <div class="text-center">
            <div class="w-24 h-24 bg-indigo-600 text-white rounded-[2.5rem] mx-auto mb-8 flex items-center justify-center text-4xl shadow-xl shadow-indigo-200">
                <i class="fas fa-id-card-alt"></i>
            </div>
            <p id="conf_id" class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1"></p>
            <h3 id="conf_nombre" class="text-3xl font-black text-slate-800 mb-2 tracking-tighter"></h3>
            
            <div class="bg-slate-50 rounded-3xl p-6 mb-8 border border-slate-100">
                <p id="conf_puntos" class="text-2xl font-black text-indigo-600 mb-1"></p>
                <p id="conf_visita" class="text-[10px] font-bold text-slate-400 uppercase tracking-widest"></p>
            </div>

            <!-- Alerta de Premio -->
            <div id="conf_prize_alert" class="hidden animate-bounce bg-amber-500 text-white rounded-3xl p-5 mb-8 flex items-center justify-between shadow-xl shadow-amber-200">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-gift text-xl"></i>
                    </div>
                    <div class="text-left">
                        <p class="font-black text-xs uppercase tracking-widest">¡RECOMPENSA!</p>
                        <p class="text-[10px] font-bold opacity-90">Canje disponible ahora</p>
                    </div>
                </div>
                <i class="fas fa-star text-amber-200"></i>
            </div>

            <div id="conf_appointment" class="hidden rounded-[2rem] p-6 mb-8 border transition-all text-left">
                <span id="conf_cita_tag" class="block mb-2"></span>
                <p id="conf_cita_info" class="text-sm font-black text-slate-800 mb-6"></p>
                
                <div id="checkout_steps" class="space-y-4 pt-6 border-t border-slate-100 hidden">
                    <label for="check_pago" class="flex items-center gap-4 cursor-pointer group">
                        <input type="checkbox" id="check_pago" class="w-6 h-6 rounded-xl border-2 border-slate-200 text-indigo-600 focus:ring-indigo-500 transition-all cursor-pointer">
                        <span class="text-xs font-bold text-slate-500 group-hover:text-slate-800 tracking-tight">Cobra el servicio primero</span>
                    </label>
                    <label for="check_servicio" class="flex items-center gap-4 cursor-pointer group">
                        <input type="checkbox" id="check_servicio" class="w-6 h-6 rounded-xl border-2 border-slate-200 text-indigo-600 focus:ring-indigo-500 transition-all cursor-pointer">
                        <span class="text-xs font-bold text-slate-500 group-hover:text-slate-800 tracking-tight">Servicio finalizado con éxito</span>
                    </label>

                    <div id="prize_redeem_section" class="hidden mt-6 pt-6 border-t border-slate-100">
                        <label for="redeem_prize_id" class="block text-[10px] font-black text-amber-500 uppercase tracking-widest mb-3">Selecciona el premio a entregar</label>
                        <select id="redeem_prize_id" class="w-full px-4 py-4 bg-amber-50 border-none rounded-2xl text-xs font-black text-amber-700 focus:ring-2 focus:ring-amber-300 outline-none">
                            <option value="">No entregar premio ahora</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-col gap-4">
                <button id="conf_btn_finalizar" disabled class="hidden w-full py-5 bg-slate-100 text-slate-400 rounded-2xl font-black uppercase tracking-widest text-xs transition-all flex items-center justify-center gap-3 cursor-not-allowed">
                    <i class="fas fa-check-double text-base"></i> Finalizar Atención
                </button>
                <button id="conf_btn_walkin" class="hidden w-full py-5 bg-indigo-600 text-white rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-slate-900 transition-all shadow-xl shadow-indigo-100 flex items-center justify-center gap-2">
                    <i class="fas fa-bolt"></i> Registrar Atención Hoy
                </button>
                <button onclick="document.getElementById('modalConfirm').classList.add('hidden')" class="w-full py-4 text-slate-400 font-bold hover:text-rose-500 transition-all text-xs uppercase tracking-widest">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Error (Cliente No Encontrado) -->
<div id="modalError" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-6">
    <div class="bg-white rounded-[3rem] p-10 max-w-sm w-full shadow-2xl border-t-8 border-rose-500">
        <div class="text-center">
            <div class="w-20 h-20 bg-rose-100 text-rose-600 rounded-3xl mx-auto mb-6 flex items-center justify-center text-3xl shadow-lg shadow-rose-100">
                <i class="fas fa-user-times"></i>
            </div>
            <h3 class="text-2xl font-black text-slate-800 mb-2">Cliente no encontrado</h3>
            <p class="text-slate-500 text-sm mb-8 leading-relaxed">
                No pudimos identificar al cliente con el ID o teléfono: <span id="error_id_display" class="font-black text-indigo-600"></span>. <br>
                Por favor, verifica los datos o registra al cliente como nuevo en Orbloop.
            </p>
            
            <div class="flex flex-col gap-3">
                <button onclick="document.getElementById('modalError').classList.add('hidden')" class="w-full py-4 bg-rose-600 text-white rounded-2xl font-bold shadow-xl shadow-rose-100 hover:bg-slate-900 transition-all">
                    Intentar de Nuevo
                </button>
                <a href="<?php echo url('/clientes?action=new'); ?>" class="w-full py-4 bg-slate-100 text-slate-500 rounded-2xl font-bold hover:bg-slate-200 transition-all">
                    Registrar Nuevo Cliente
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ticket (Comprobante) -->
<?php if(isset($_GET['ticket_id']) || isset($_GET['msg'])): ?>
<div id="modalTicket" class="fixed inset-0 bg-slate-900/80 backdrop-blur-md z-[100] flex items-center justify-center p-6">
    <div class="bg-white rounded-[3rem] p-10 max-w-sm w-full shadow-2xl border-b-[12px] border-indigo-600 animate-in slide-in-from-bottom duration-700">
        <div class="text-center space-y-8">
            <div class="w-24 h-24 bg-emerald-500 text-white rounded-full mx-auto flex items-center justify-center text-4xl shadow-xl shadow-emerald-100">
                <i class="fas fa-check"></i>
            </div>
            
            <div>
                <h3 class="text-3xl font-black text-slate-800 tracking-tighter uppercase italic">¡Logrado!</h3>
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest mt-2">Operación procesada con éxito</p>
            </div>

            <div class="bg-slate-50 rounded-[2rem] p-8 text-left border border-dashed border-slate-200 relative overflow-hidden">
                <div class="absolute -top-4 -left-4 w-8 h-8 bg-white border border-slate-100 rounded-full shadow-inner"></div>
                <div class="absolute -top-4 -right-4 w-8 h-8 bg-white border border-slate-100 rounded-full shadow-inner"></div>
                
                <div class="space-y-5">
                    <div class="flex justify-between border-b border-white pb-3">
                        <span class="text-[10px] text-slate-400 font-black uppercase">Referencia</span>
                        <span class="text-[10px] text-indigo-600 font-black">#TKT-<?php echo rand(1000, 9999); ?></span>
                    </div>
                    <p class="text-sm font-bold text-slate-700 leading-relaxed">
                         <?php echo htmlspecialchars($_GET['msg'] ?? 'La operación se ha completado y los puntos han sido acreditados.'); ?>
                    </p>
                    <div class="pt-5 border-t border-white flex justify-between items-center text-[10px] font-black text-slate-400 uppercase tracking-widest">
                         <span><?php echo date('d M, Y'); ?></span>
                         <span><?php echo date('H:i'); ?></span>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <button onclick="document.getElementById('modalTicket').classList.add('hidden')" class="w-full py-5 bg-slate-900 text-white rounded-2xl font-black uppercase tracking-widest text-[10px] shadow-2xl shadow-slate-200 hover:scale-105 transition-all">
                    Continuar Operando
                </button>
                <button onclick="window.print()" class="w-full py-3 text-slate-400 font-black uppercase tracking-widest text-[9px] hover:text-indigo-600 transition-colors">
                    <i class="fas fa-print mr-2"></i> Imprimir Recibo
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Modal Quick Walk-in -->
<div id="modalWalkin" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[60] flex items-center justify-center p-6">
    <div class="bg-white rounded-[3rem] p-10 max-w-sm w-full shadow-2xl">
        <h3 class="text-xl font-black text-slate-800 mb-6 font-black uppercase tracking-widest text-sm text-indigo-500">Servicio Rápido</h3>
        <form action="api/citas/actions" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="add_appointment">
            <input type="hidden" name="cliente_id" id="walkin_cliente_id">
            <input type="hidden" name="fecha" value="<?php echo date('Y-m-d'); ?>">
            <input type="hidden" name="hora" value="<?php echo date('H:i'); ?>">
            <input type="hidden" name="complete_now" value="1">
            
            <div>
                <label for="walkin_servicio" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Servicio</label>
                <select id="walkin_servicio" name="servicio" required class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500 font-bold">
                    <?php 
                        $sl = $appointmentModel->getServicesList();
                        foreach($sl as $s): 
                    ?>
                        <option value="<?php echo htmlspecialchars($s['nombre']); ?>"><?php echo htmlspecialchars($s['nombre']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="walkin_colaborador" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Atendido por</label>
                <select id="walkin_colaborador" name="colaborador_id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500 font-bold">
                    <?php 
                        $cl = $appointmentModel->getStaffList();
                        foreach($cl as $c): 
                    ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['nombre']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="pt-4 flex flex-col gap-3">
                <button type="submit" class="w-full py-4 bg-indigo-600 text-white rounded-2xl font-bold shadow-xl shadow-indigo-100 hover:bg-slate-900 transition-all">
                    Iniciar y Cobrar
                </button>
                <button type="button" onclick="document.getElementById('modalWalkin').classList.add('hidden')" class="w-full py-4 bg-slate-100 text-slate-500 rounded-2xl font-bold">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- QR Reader Script -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    // Audio Feedback
    const scanSound = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');

    function onScanSuccess(decodedText) {
        scanSound.play().catch(() => {}); 
        mostrarConfirmacion(decodedText);
    }

    function buscarManual() {
        const btn = document.querySelector('button[onclick="buscarManual()"]');
        const input = document.getElementById('manual_id');
        const val = input.value.trim();
        
        if(!val) return;

        // Visual Loading State
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        mostrarConfirmacion(val)
            .then(() => {
                // Limpiar el campo después de buscar con éxito
                input.value = '';
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-search"></i>';
            });
    }

    function mostrarConfirmacion(id) {
        return fetch(`api/client-info?id=${id}`)
            .then(res => {
                if(!res.ok) throw new Error('Network Error');
                return res.json();
            })
            .then(data => {
                if(data.error) {
                    document.getElementById('modalError').classList.remove('hidden');
                    document.getElementById('modalConfirm').classList.add('hidden');
                    // Mostrar el ID que no se encontró para ser más específicos
                    document.getElementById('error_id_display').innerText = id;
                } else {
                    document.getElementById('modalError').classList.add('hidden');
                    document.getElementById('conf_id').innerText = "#" + String(data.id).padStart(4, '0');
                    document.getElementById('conf_nombre').innerText = data.nombre;
                    document.getElementById('conf_puntos').innerText = data.visual_balance + " " + (data.tipo_tarjeta == 'sellos' ? 'Sellos' : 'Puntos');
                    document.getElementById('conf_visita').innerText = "Última visita: " + (data.ultima_visita_fmt || 'Nunca');
                    
                    const prizeAlert = document.getElementById('conf_prize_alert');
                    const redeemSection = document.getElementById('prize_redeem_section');
                    const redeemSelect = document.getElementById('redeem_prize_id');
                    
                    if(data.premios_disponibles > 0) {
                        prizeAlert.classList.remove('hidden');
                        redeemSection.classList.remove('hidden');
                        redeemSelect.innerHTML = '<option value="">No entregar premio ahora</option>';
                        data.lista_premios.forEach(p => {
                            redeemSelect.innerHTML += `<option value="${p.id}">${p.nombre} (-${p.puntos_requeridos} pts)</option>`;
                        });
                    } else {
                        prizeAlert.classList.add('hidden');
                        redeemSection.classList.add('hidden');
                    }

                    const appointmentBox = document.getElementById('conf_appointment');
                    appointmentBox.classList.remove('bg-emerald-50', 'border-emerald-100', 'bg-slate-50', 'border-slate-100');
                    
                    const btnFinalizar = document.getElementById('conf_btn_finalizar');
                    const btnWalkin = document.getElementById('conf_btn_walkin');
                    const checkoutSteps = document.getElementById('checkout_steps');
                    
                    btnFinalizar.classList.add('hidden');
                    btnWalkin.classList.add('hidden');
                    checkoutSteps.classList.add('hidden');

                    if(data.proxima_cita) {
                        appointmentBox.classList.remove('hidden');
                        document.getElementById('conf_cita_info').innerText = data.proxima_cita + " (" + data.servicio_cita + ")";
                        if(data.es_hoy) {
                            appointmentBox.classList.add('bg-emerald-50', 'border-emerald-100');
                            document.getElementById('conf_cita_tag').innerText = "CITADO PARA HOY";
                            document.getElementById('conf_cita_tag').className = "text-[9px] font-black text-emerald-600 uppercase tracking-widest block mb-1";
                            checkoutSteps.classList.remove('hidden');
                            btnFinalizar.classList.remove('hidden');
                            
                            const validateBtns = () => {
                                if(document.getElementById('check_pago').checked && document.getElementById('check_servicio').checked) {
                                    btnFinalizar.disabled = false;
                                    btnFinalizar.className = "w-full py-5 bg-emerald-600 text-white rounded-2xl font-black uppercase tracking-widest text-[10px] shadow-xl shadow-emerald-100 hover:bg-slate-900 transition-all flex items-center justify-center gap-3 cursor-pointer";
                                } else {
                                    btnFinalizar.disabled = true;
                                    btnFinalizar.className = "w-full py-5 bg-slate-100 text-slate-400 rounded-2xl font-black uppercase tracking-widest text-[10px] transition-all flex items-center justify-center gap-3 cursor-not-allowed";
                                }
                            };

                            document.getElementById('check_pago').checked = false;
                            document.getElementById('check_servicio').checked = false;
                            document.getElementById('check_pago').onchange = validateBtns;
                            document.getElementById('check_servicio').onchange = validateBtns;
                            validateBtns();
                            btnFinalizar.onclick = () => finalizarCitaDirecto(data.cita_id);
                        } else {
                            appointmentBox.classList.add('bg-slate-50', 'border-slate-100');
                            document.getElementById('conf_cita_tag').innerText = "PRÓXIMA CITA (NO HOY)";
                            document.getElementById('conf_cita_tag').className = "text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1";
                            btnWalkin.classList.remove('hidden');
                            btnWalkin.onclick = () => openWalkin(data.id);
                        }
                    } else {
                        appointmentBox.classList.add('hidden');
                        btnWalkin.classList.remove('hidden');
                        btnWalkin.onclick = () => openWalkin(data.id);
                    }

                    document.getElementById('modalConfirm').classList.remove('hidden');
                }
            })
            .catch(err => {
                console.error(err);
                alert("Error crítico: No se pudo conectar con la base de datos.");
            });
    }

    function openWalkin(clienteId) {
        document.getElementById('walkin_cliente_id').value = clienteId;
        document.getElementById('modalWalkin').classList.remove('hidden');
        document.getElementById('modalConfirm').classList.add('hidden');
    }

    function finalizarCitaDirecto(citaId) {
        if(!confirm('¿Confirmar pago y finalizar servicio?')) return;
        
        const premioId = document.getElementById('redeem_prize_id').value;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'api/citas/actions';
        
        const actInput = document.createElement('input');
        actInput.type = 'hidden'; actInput.name = 'action'; actInput.value = 'complete_appointment';
        form.appendChild(actInput);
        
        const idInput = document.createElement('input');
        idInput.type = 'hidden'; idInput.name = 'id'; idInput.value = citaId;
        form.appendChild(idInput);

        if(premioId) {
            const premInput = document.createElement('input');
            premInput.type = 'hidden'; premInput.name = 'premio_id'; premInput.value = premioId;
            form.appendChild(premInput);
        }
        
        document.body.appendChild(form);
        form.submit();
    }

    var html5QrcodeScanner = new Html5QrcodeScanner("qr-reader", { 
        fps: 10, 
        qrbox: {width: 250, height: 250},
        rememberLastUsedCamera: true,
        aspectRatio: 1.0,
        supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
    });
    
    if(document.getElementById("qr-reader")) {
        html5QrcodeScanner.render(onScanSuccess);
    }

    // --- Escucha de Notificaciones para Actualización Silenciosa ---
    document.addEventListener('notification_received', function(e) {
        const url = new URL(window.location.href);
        url.searchParams.set('ajax', '1');

        fetch(url)
            .then(res => res.text())
            .then(html => {
                const container = document.getElementById('dashboard-content-container');
                if (container) {
                    container.innerHTML = html;
                }
            });
    });
</script>

    <?php if ($isAjax) { echo ob_get_clean(); exit; } ?>
</div> <!-- End of dashboard-content-container -->

<?php 
if (!$isAjax) {
    include_once __DIR__ . '/../layouts/footer.php';
}
?>