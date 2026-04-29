<?php
include_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="mb-8 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <a href="<?php echo url('/clientes'); ?>" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-slate-400 hover:text-indigo-600 shadow-sm border border-slate-100 transition-all">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h3 class="text-2xl font-bold text-slate-800">Historial de <?php echo htmlspecialchars($cl['nombre']); ?></h3>
            <p class="text-slate-500 text-sm">Registro detallado de actividad y métricas de responsabilidad.</p>
        </div>
    </div>
    <div class="flex gap-2">
        <span class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold shadow-lg">ID #<?php echo str_pad($cl['id'], 4, '0', STR_PAD_LEFT); ?></span>
    </div>
</div>

<!-- Grid de Resumen -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Citas Atendidas</p>
        <div class="flex items-end justify-between">
            <h4 class="text-3xl font-black text-emerald-600"><?php echo $stats['completadas']; ?></h4>
            <i class="fas fa-check-double text-emerald-100 text-2xl"></i>
        </div>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Citas Canceladas</p>
        <div class="flex items-end justify-between">
            <h4 class="text-3xl font-black text-slate-400"><?php echo $stats['canceladas']; ?></h4>
            <i class="fas fa-times-circle text-slate-100 text-2xl"></i>
        </div>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-rose-100 shadow-sm bg-rose-50/20">
        <p class="text-[10px] font-black uppercase text-rose-400 tracking-widest mb-1">Cancelaciones Tardías</p>
        <div class="flex items-end justify-between">
            <h4 class="text-3xl font-black text-rose-600"><?php echo $stats['tardias']; ?></h4>
            <i class="fas fa-clock text-rose-200 text-2xl"></i>
        </div>
        <p class="text-[9px] text-rose-400 mt-2 italic font-bold">* Fuera del límite configurado</p>
    </div>
</div>

<!-- Linea de Tiempo de Eventos -->
<div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-8 border-b border-slate-100 bg-slate-50/50">
        <h4 class="font-bold text-slate-800">Línea de Tiempo</h4>
    </div>
    <div class="p-8">
        <?php if(empty($logs_lista)): ?>
            <div class="text-center py-20">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-history text-slate-200 text-2xl"></i>
                </div>
                <p class="text-slate-440 text-sm font-medium">Aún no hay eventos registrados para este cliente.</p>
            </div>
        <?php else: ?>
            <div class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-100 before:to-transparent">
                <?php foreach($logs_lista as $log): 
                    $conf = \App\Helpers\EventHelper::getStyle($log['tipo_evento']);
                ?>
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    <!-- Icon -->
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border border-white shadow <?php echo $conf['bg']; ?> <?php echo $conf['color']; ?> shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                        <i class="fas <?php echo $conf['icon']; ?> text-xs"></i>
                    </div>
                    <!-- Card -->
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-4 rounded-2xl border border-slate-100 shadow-sm transition-all hover:shadow-md">
                        <div class="flex items-center justify-between space-x-2 mb-1">
                            <time class="font-bold text-xs text-indigo-600 uppercase"><?php echo date('d M Y, H:i', strtotime($log['created_at'])); ?></time>
                        </div>
                        <div class="text-slate-600 text-sm font-medium">
                            <?php echo htmlspecialchars($log['descripcion']); ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>