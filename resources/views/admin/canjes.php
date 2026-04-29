<?php
include_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="mb-10">
    <h3 class="text-2xl font-bold text-slate-800">Historial de Canjes</h3>
    <p class="text-slate-500">Consulta los premios que han sido otorgados a tus clientes.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
        <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Total Premios</p>
        <p class="text-3xl font-black text-slate-800"><?php echo count($canjes); ?></p>
    </div>
</div>

<div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold text-center">
                <tr>
                    <th class="px-6 py-4 text-left">Cliente</th>
                    <th class="px-6 py-4">Recompensa Canjeada</th>
                    <th class="px-6 py-4">Tipo de Tarjeta</th>
                    <th class="px-6 py-4">Fecha y Hora</th>
                    <th class="px-6 py-4">Ticket</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if(empty($canjes)): ?>
                    <tr><td colspan="5" class="px-6 py-10 text-center text-slate-400 font-medium italic">Aún no se han registrado canjes.</td></tr>
                <?php else: ?>
                    <?php foreach($canjes as $cj): ?>
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="font-bold text-slate-800"><?php echo htmlspecialchars($cj['cliente_nombre']); ?></p>
                            <p class="text-[10px] text-slate-400 uppercase font-bold">ID #<?php echo str_pad($cj['cliente_id'], 4, '0', STR_PAD_LEFT); ?></p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 px-3 py-1 rounded-full font-bold text-xs">
                                <i class="fas fa-gift text-[10px]"></i>
                                <?php echo $cj['puntos_canjeados']; ?> <?php echo ($cj['tipo_tarjeta'] == 'sellos') ? 'Sellos' : 'Puntos'; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-widest bg-slate-100 px-2 py-1 rounded-lg">
                                <?php echo $cj['tipo_tarjeta']; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <p class="text-sm font-medium text-slate-600"><?php echo date('d/m/Y', strtotime($cj['fecha'])); ?></p>
                            <p class="text-[10px] text-slate-400"><?php echo date('H:i', strtotime($cj['fecha'])); ?></p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button class="text-slate-300 hover:text-indigo-600 transition-colors">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>