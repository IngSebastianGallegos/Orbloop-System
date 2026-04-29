<?php
include_once __DIR__ . '/../layouts/header.php'; 

use App\Models\StatsModel;

$statsModel = new StatsModel();
$summary = $statsModel->getSummary();
$totalCanjesCount = $statsModel->getTotalRedemptions();

// Inteligencia de Fidelización
$ranking = $statsModel->getTopLoyalty(10);
$history = $statsModel->getRedemptionHistory(10);
?>

<!-- Header Section -->
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
    <div>
        <h3 class="text-3xl font-black text-slate-800 tracking-tighter italic">Sistema de Lealtad</h3>
        <p class="text-slate-500 font-bold text-sm">Fideliza a tus clientes y recompensa su recurrencia.</p>
    </div>
    <div class="flex items-center gap-2">
        <div class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest border border-indigo-100 flex items-center gap-2">
            <i class="fas fa-cog"></i> Configurar
        </div>
    </div>
</div>

<!-- Stats Summary Row -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-6">
        <div class="w-16 h-16 bg-amber-50 text-amber-500 rounded-3xl flex items-center justify-center text-2xl">
            <i class="fas fa-coins"></i>
        </div>
        <div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Puntos en Circulación</p>
            <p class="text-2xl font-black text-slate-800 tracking-tight"><?php echo number_format($summary['puntos_totales']); ?></p>
        </div>
    </div>

    <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-6">
        <div class="w-16 h-16 bg-emerald-50 text-emerald-500 rounded-3xl flex items-center justify-center text-2xl">
            <i class="fas fa-gift"></i>
        </div>
        <div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Premios Entregados</p>
            <p class="text-2xl font-black text-slate-800 tracking-tight"><?php echo number_format($totalCanjesCount); ?></p>
        </div>
    </div>

    <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-6">
        <div class="w-16 h-16 bg-indigo-50 text-indigo-500 rounded-3xl flex items-center justify-center text-2xl">
            <i class="fas fa-users-viewfinder"></i>
        </div>
        <div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tasa de Fidelidad</p>
            <p class="text-2xl font-black text-slate-800 tracking-tight">84%</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
    
    <!-- Leaderboard Column -->
    <div class="xl:col-span-2 space-y-6">
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h4 class="font-black text-slate-800 flex items-center gap-3 uppercase tracking-tighter text-sm">
                    <i class="fas fa-trophy text-amber-400 text-lg"></i>
                    Ranking de Clientes Elite
                </h4>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Top Usuarios</span>
            </div>
            <div class="divide-y divide-slate-50">
                <?php foreach($ranking as $index => $rk): 
                    $isFirst = ($index === 0);
                ?>
                <div class="p-8 flex items-center justify-between hover:bg-indigo-50/30 transition-all cursor-default group">
                    <div class="flex items-center gap-6">
                        <div class="w-10 h-10 flex items-center justify-center font-black <?php echo $isFirst ? 'text-amber-500 text-xl' : 'text-slate-300'; ?>">
                            <?php if($isFirst): ?>
                                <i class="fas fa-crown"></i>
                            <?php else: ?>
                                #<?php echo $index + 1; ?>
                            <?php endif; ?>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-slate-900 text-white flex items-center justify-center font-black text-xl shadow-lg shadow-slate-200">
                                <?php echo substr($rk['nombre'], 0, 1); ?>
                            </div>
                            <div>
                                <p class="font-black text-slate-800 tracking-tight transition-colors group-hover:text-indigo-600"><?php echo htmlspecialchars($rk['nombre']); ?></p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest"><?php echo htmlspecialchars($rk['email'] ?: 'Sin email'); ?></span>
                                    <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                    <span class="text-[10px] font-black text-indigo-500 uppercase"><?php echo $rk['tipo_tarjeta']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-black text-indigo-600 tracking-tighter"><?php echo number_format($rk['puntos_acumulados']); ?></div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Acumulado</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Info & History Column -->
    <div class="space-y-8">
        <!-- Configuration Quick View -->
        <div class="bg-slate-900 rounded-[2.5rem] p-10 text-white shadow-2xl relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-500/10 rounded-full blur-3xl"></div>
            <h4 class="text-sm font-black uppercase tracking-[0.2em] mb-8 text-indigo-400 flex items-center gap-2">
                <i class="fas fa-shield-halved"></i> Reglas de Fidelización
            </h4>
            <div class="space-y-8">
                <div class="flex items-start gap-5">
                    <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-amber-400 shrink-0 border border-white/10">
                        <i class="fas fa-plug-circle-plus"></i>
                    </div>
                    <div>
                        <p class="font-black text-white tracking-tight uppercase text-xs">Acreditación Directa</p>
                        <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                            Clientes ganan <span class="text-indigo-400 font-bold"><?php echo $global_config['puntos_por_cita']; ?> pts</span> automáticamente al completar su cita.
                        </p>
                    </div>
                </div>
                <div class="flex items-start gap-5">
                    <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-emerald-400 shrink-0 border border-white/10">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div>
                        <p class="font-black text-white tracking-tight uppercase text-xs">Propaganda Digital</p>
                        <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                            Bono único de <span class="text-indigo-400 font-bold"><?php echo $global_config['puntos_propaganda']; ?> pts</span> por cada registro nuevo verificado.
                        </p>
                    </div>
                </div>
            </div>
            <div class="mt-10 pt-10 border-t border-white/5">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Modo Operativo</span>
                    <span class="px-4 py-1.5 bg-indigo-500 text-white text-[9px] font-black rounded-lg uppercase tracking-widest shadow-lg shadow-indigo-500/20">
                        <?php echo $global_config['modo_lealtad']; ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Redemption History -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-100 bg-slate-50/50">
                <h4 class="font-black text-slate-800 flex items-center gap-3 uppercase tracking-tighter text-sm">
                    <i class="fas fa-history text-slate-400 text-lg"></i>
                    Últimos Canjes
                </h4>
            </div>
            <div class="p-2">
                <div class="space-y-1">
                    <?php if(empty($history)): ?>
                        <div class="p-10 text-center text-slate-400 font-bold text-xs italic">No hay canjes recientes.</div>
                    <?php else: ?>
                        <?php foreach($history as $h): ?>
                        <div class="p-6 flex items-center justify-between hover:bg-slate-50 rounded-2xl transition-all">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                    <i class="fas fa-gift"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-800 tracking-tight"><?php echo htmlspecialchars($h['cliente_nombre'] ?? 'Cliente'); ?></p>
                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest"><?php echo date(($global_config['format_date'] ?? 'd/m/Y'), strtotime($h['fecha'])); ?></p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-black text-rose-500">-<?php echo $h['puntos_canjeados']; ?></p>
                                <p class="text-[8px] font-black text-slate-300 uppercase">Validados</p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Tip card -->
        <div class="bg-indigo-600 p-8 rounded-[2.5rem] shadow-2xl shadow-indigo-200">
            <h5 class="text-white font-black uppercase tracking-widest text-[10px] mb-4 flex items-center gap-2">
                <i class="fas fa-lightbulb"></i> Tip de Retención
            </h5>
            <p class="text-white/80 text-sm leading-relaxed font-bold">
                Los clientes con más de <span class="text-white underline">200 puntos</span> tienen una tasa de retorno 40% superior. ¡No olvides notificarlos!
            </p>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>