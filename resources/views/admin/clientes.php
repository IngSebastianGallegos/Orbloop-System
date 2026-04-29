<?php
if ($isAjax) ob_start();

if (!$isAjax) {
    include_once __DIR__ . '/../layouts/header.php';
}
?>

<?php if (!$isAjax): ?>

<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div>
        <h3 class="text-2xl font-bold text-slate-800">Gestión de Clientes</h3>
        <p class="text-slate-500">Administra tu base de datos de clientes y su lealtad.</p>
    </div>
    <button onclick="document.getElementById('modalAdd').classList.remove('hidden')"
        class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all flex items-center gap-2 self-start">
        <i class="fas fa-plus"></i>
        Nuevo Cliente
    </button>
</div>

<!-- Search Bar -->
<div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 mb-6">
    <form class="flex gap-4" method="GET" action="<?php echo url('/clientes'); ?>">
        <div class="flex-1 relative">
            <label for="searchInput" class="sr-only">Buscar por nombre o teléfono</label>
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" id="searchInput" name="search" value="<?php echo htmlspecialchars($search); ?>"
                placeholder="Buscar por nombre o teléfono..." autocomplete="off"
                class="w-full pl-12 pr-4 py-3 bg-slate-50 border-transparent rounded-xl focus:bg-white focus:border-indigo-300 focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
        </div>
        <button type="submit" aria-label="Buscar clientes"
            class="bg-slate-800 text-white px-8 py-3 rounded-xl font-bold hover:bg-slate-900 transition-all">
            Buscar
        </button>
    </form>
</div>

<?php endif; // End static header ?>

<!-- Clients List -->
<?php if ($isAjax) ob_clean(); ?>
<div id="clientes-table-container" class="grid grid-cols-1 gap-4">
    <?php if (empty($clientes)): ?>
        <div class="bg-white p-12 rounded-3xl text-center border border-dashed border-slate-200 uppercase">
            <i class="fas fa-users text-slate-200 text-4xl mb-4"></i>
            <p class="text-slate-400 font-bold">No se encontraron clientes.</p>
        </div>
    <?php else: ?>
        <?php foreach ($clientes as $cl): ?>
            <div
                class="group bg-white rounded-[2rem] p-6 border border-slate-100 hover:border-indigo-200 hover:shadow-xl hover:shadow-indigo-100/30 transition-all duration-300 relative overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">

                    <!-- Identidad del Cliente (Col 1-5) -->
                    <div class="md:col-span-5 flex items-center gap-4 min-w-0">
                        <div
                            class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-500 font-black text-xl group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors shrink-0 border border-slate-100">
                            <?php echo strtoupper(substr($cl['nombre'], 0, 1)); ?>
                        </div>
                        <div class="min-w-0">
                            <h5 class="font-black text-slate-800 text-sm tracking-tight leading-tight mb-1">
                                <?php echo htmlspecialchars($cl['nombre']); ?>
                            </h5>
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="text-[9px] font-black text-slate-400 bg-slate-50 px-2.5 py-1 rounded-lg flex items-center gap-1.5 shrink-0">
                                    <i class="fas fa-envelope text-[8px]"></i>
                                    <?php echo htmlspecialchars($cl['email'] ?: '—'); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Datos Medios (Col 6-9) -->
                    <div class="md:col-span-4 grid grid-cols-3 md:px-8 md:border-l border-slate-100">
                        <div>
                            <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1">Teléfono</p>
                            <p class="text-xs font-black text-slate-700 truncate">
                                <span class="font-normal text-slate-400"><?php echo htmlspecialchars($cl['lada']); ?>
                                </span><?php echo htmlspecialchars($cl['telefono']); ?>
                            </p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1">Cumpleaños</p>
                            <p class="text-xs font-black text-slate-700">
                                <?php echo $cl['fecha_nacimiento'] ? date('d M', strtotime($cl['fecha_nacimiento'])) : '—'; ?>
                            </p>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-1">Puntos</p>
                            <?php if ($cl['puntos_acumulados'] > 0): ?>
                                <span
                                    class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full font-black text-[9px] border border-amber-100">
                                    <i class="fas fa-star text-[8px]"></i> <?php echo $cl['puntos_acumulados']; ?>
                                </span>
                            <?php else: ?>
                                <span
                                    class="inline-flex items-center gap-1.5 bg-slate-50 text-slate-400 px-2.5 py-1 rounded-full font-black text-[9px] border border-slate-100">
                                    <i class="fas fa-star text-[8px]"></i> 0
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Acciones (Col 10-12) -->
                    <div class="md:col-span-3 flex items-center gap-2 justify-end">
                        <?php if ($cl['puntos_acumulados'] > 0): ?>
                            <button
                                onclick="openRedeemModal(<?php echo $cl['id']; ?>, '<?php echo addslashes($cl['nombre']); ?>', <?php echo $cl['puntos_acumulados']; ?>, '<?php echo $cl['tipo_tarjeta']; ?>', <?php echo $global_config_catalog['valor_sello_puntos'] ?? 100; ?>)"
                                class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 hover:bg-amber-500 hover:text-white transition-all shadow-sm flex items-center justify-center shrink-0"
                                title="Canjear Premio">
                                <i class="fas fa-gift text-sm"></i>
                            </button>
                        <?php endif; ?>
                        <a href="<?php echo url('/mi_tarjeta?id=' . $cl['id']); ?>" target="_blank" rel="noopener noreferrer"
                            class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-indigo-600 hover:text-white transition-all shadow-sm flex items-center justify-center shrink-0"
                            title="Ver Tarjeta">
                            <i class="fas fa-id-card text-xs"></i>
                        </a>
                        <button onclick="openEditModal(<?php echo htmlspecialchars(json_encode($cl)); ?>)"
                            class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-indigo-600 hover:text-white transition-all shadow-sm flex items-center justify-center shrink-0"
                            title="Editar">
                            <i class="fas fa-edit text-xs"></i>
                        </button>
                        <a href="<?php echo url('/historial_cliente?id=' . $cl['id']); ?>"
                            class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-indigo-600 hover:text-white transition-all shadow-sm flex items-center justify-center shrink-0"
                            title="Ver Historial">
                            <i class="fas fa-history text-xs"></i>
                        </a>
                        <button onclick="confirmDelete(<?php echo $cl['id']; ?>, '<?php echo addslashes($cl['nombre']); ?>')"
                            class="w-10 h-10 rounded-xl bg-rose-50 text-rose-400 hover:bg-rose-500 hover:text-white transition-all shadow-sm flex items-center justify-center shrink-0"
                            title="Eliminar del sistema"
                            aria-label="Eliminar cliente <?php echo htmlspecialchars($cl['nombre']); ?>">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
<?php if ($isAjax) { echo ob_get_clean(); exit; } ?>
</div>

<!-- Modal Add Client -->
<div id="modalAdd"
    class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div
        class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h4 class="text-xl font-bold text-slate-800">Nuevo Cliente</h4>
            <button onclick="document.getElementById('modalAdd').classList.add('hidden')"
                class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?php echo url('/api/clientes/actions'); ?>" method="POST" class="p-6 space-y-4"
            onsubmit="document.getElementById('cl_telefono').value=sanitizeTelefono(document.getElementById('cl_telefono').value)">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="add_client">
            <div>
                <label for="cl_nombre" class="block text-sm font-bold text-slate-700 mb-1">Nombre Completo</label>
                <input type="text" id="cl_nombre" name="nombre" required autocomplete="name"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
            </div>
            <div>
                <label for="cl_telefono" class="block text-sm font-bold text-slate-700 mb-1">Teléfono (10
                    dígitos)</label>
                <div class="flex gap-2">
                    <label for="cl_lada" class="sr-only">Prefijo Lada</label>
                    <select id="cl_lada" name="lada" autocomplete="tel-country-code"
                        class="w-24 px-3 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500 font-bold text-sm">
                        <option value="+52">🇲🇽 +52</option>
                        <option value="+1">🇺🇸 +1</option>
                    </select>
                    <input type="tel" id="cl_telefono" name="telefono" required autocomplete="tel" maxlength="10"
                        placeholder="1234567890" oninput="this.value=sanitizeTelefono(this.value)"
                        class="flex-1 px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
                </div>
            </div>
            <div>
                <label for="cl_email" class="block text-sm font-bold text-slate-700 mb-1">Correo Electrónico</label>
                <input type="email" id="cl_email" name="email" required autocomplete="email"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
            </div>
            <div>
                <label for="cl_fnac" class="block text-sm font-bold text-slate-700 mb-1">Fecha de Nacimiento</label>
                <input type="date" id="cl_fnac" name="fecha_nacimiento" required autocomplete="off"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition-all outline-none">
            </div>
            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all">
                    Registrar Cliente
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Client -->
<div id="modalEdit"
    class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h4 class="text-xl font-bold text-slate-800">Editar Cliente</h4>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')"
                class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?php echo url('/api/clientes/actions'); ?>" method="POST" class="p-6 space-y-4"
            onsubmit="document.getElementById('edit_cl_telefono').value=sanitizeTelefono(document.getElementById('edit_cl_telefono').value)">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="edit_client">
            <input type="hidden" name="client_id" id="edit_cl_id">
            <div>
                <label for="edit_cl_nombre" class="block text-sm font-bold text-slate-700 mb-1">Nombre Completo</label>
                <input type="text" id="edit_cl_nombre" name="nombre" autocomplete="name" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 transition-all outline-none">
            </div>
            <div>
                <label for="edit_cl_telefono" class="block text-sm font-bold text-slate-700 mb-1">Teléfono</label>
                <div class="flex gap-2">
                    <label for="edit_cl_lada" class="sr-only">Lada</label>
                    <select id="edit_cl_lada" name="lada" autocomplete="tel-country-code"
                        class="w-24 px-3 py-3 rounded-xl border border-slate-200 outline-none">
                        <option value="+52">🇲🇽 +52</option>
                        <option value="+1">🇺🇸 +1</option>
                    </select>
                    <input type="tel" id="edit_cl_telefono" name="telefono" autocomplete="tel-local" required
                        maxlength="10" oninput="this.value=sanitizeTelefono(this.value)"
                        class="flex-1 px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 outline-none">
                </div>
            </div>
            <div>
                <label for="edit_cl_email" class="block text-sm font-bold text-slate-700 mb-1">Correo
                    Electrónico</label>
                <input type="email" id="edit_cl_email" name="email" autocomplete="email" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 outline-none">
            </div>
            <div>
                <label for="edit_cl_fnac" class="block text-sm font-bold text-slate-700 mb-1">Fecha de
                    Nacimiento</label>
                <input type="date" id="edit_cl_fnac" name="fecha_nacimiento" autocomplete="off" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 outline-none">
            </div>
            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition-all">
                    Actualizar Datos
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Redeem Prize -->
<div id="modalRedeem"
    class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h4 class="text-xl font-bold text-slate-800">Canjear Recompensa</h4>
                <p id="redeem_cl_nombre_lbl"
                    class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1"></p>
            </div>
            <button onclick="document.getElementById('modalRedeem').classList.add('hidden')"
                class="text-slate-400 hover:text-slate-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?php echo url('/api/clientes/actions'); ?>" method="POST"
            class="p-6 space-y-4 bg-slate-50">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="hidden" name="action" value="manual_redeem">
            <input type="hidden" name="client_id" id="redeem_cl_id">

            <div
                class="bg-indigo-600 text-white rounded-2xl p-4 flex items-center justify-between shadow-lg shadow-indigo-200">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-80">Rendimiento</p>
                    <p class="text-sm font-bold">Balance Actual</p>
                </div>
                <div class="text-right">
                    <p id="redeem_cl_balance" class="text-2xl font-black">---</p>
                    <p id="redeem_cl_tipo" class="text-[10px] font-black uppercase tracking-widest opacity-80">---</p>
                </div>
            </div>

            <div class="pt-2">
                <label for="redeem_premio_select"
                    class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Selecciona
                    Recompensa</label>
                <select id="redeem_premio_select" name="premio_id" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-indigo-500 font-bold text-slate-700 outline-none">
                    <!-- Dinamizado por JS -->
                </select>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-amber-500 text-white py-4 rounded-xl font-black uppercase tracking-widest text-xs shadow-lg hover:bg-amber-600 transition-all">
                    Confirmar Canje
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    /**
    * Elimina todo lo que no sea dígito y recorta a 10 caracteres.
    */
    function sanitizeTelefono(value) {
        return value.replace(/\D/g, '').substring(0, 10);
    }

    // Cargar JSON de premios al entorno JS para logica dinamica
    const catalogoPremios = <?php echo json_encode($premios_catalog); ?>;

    function openEditModal(client) {
        document.getElementById('edit_cl_id').value = client.id;
        document.getElementById('edit_cl_nombre').value = client.nombre;
        document.getElementById('edit_cl_lada').value = client.lada;
        document.getElementById('edit_cl_telefono').value = client.telefono;
        document.getElementById('edit_cl_email').value = client.email;
        document.getElementById('edit_cl_fnac').value = client.fecha_nacimiento;
        document.getElementById('modalEdit').classList.remove('hidden');
    }

    function openRedeemModal(id, nombre, balance, tipo_tarjeta, valor_sello) {
        document.getElementById('redeem_cl_id').value = id;
        document.getElementById('redeem_cl_nombre_lbl').innerText = 'Cliente: ' + nombre;

        // Calcular balance visual para UI base
        let visualBalance = balance;
        if (tipo_tarjeta === 'sellos') {
            visualBalance = Math.floor(balance / valor_sello);
        }

        document.getElementById('redeem_cl_balance').innerText = visualBalance;
        document.getElementById('redeem_cl_tipo').innerText = (tipo_tarjeta === 'sellos') ? 'Sellos Acumulados' : 'Puntos Brutos';

        // Inyectar Options dinámicos y checar balances
        let selectHtml = '<option value="">-- Elige una Recompensa Disponible --</option>';
        catalogoPremios.forEach(pr => {
            // Ignorar premios de la "otra" moneda para no confundir (Si es cliente de sellos, no mostrar puntos)
            if (pr.tipo_premio !== tipo_tarjeta) return;

            let req = parseInt(pr.puntos_requeridos);
            let current = visualBalance;

            if (current >= req) {
                selectHtml += `<option value="${pr.id}">${pr.nombre} (Cuesta: ${req} ${tipo_tarjeta}) - DISPONIBLE</option>`;
            } else {
                let falta = req - current;
                selectHtml += `<option value="" disabled>${pr.nombre} (Te faltan ${falta} ${tipo_tarjeta}) - INSUFICIENTE</option>`;
            }
        });

        let selectObj = document.getElementById('redeem_premio_select');
        selectObj.innerHTML = selectHtml;
        // Si no hay premios disponibles porque se filtraron, mostrar mensaje vacio
        if (selectObj.options.length === 1) {
            selectObj.innerHTML = '<option value="">-- No hay recompensas alcanzables aún --</option>';
        }

        document.getElementById('modalRedeem').classList.remove('hidden');
    }

    function confirmDelete(id, nombre) {
        if (confirm(`¿Estás seguro de que deseas eliminar a "${nombre}"? Esta acción no se puede deshacer.`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `${APP_URL}api/clientes/actions`;

            const inputs = {
                'action': 'delete_client',
                'client_id': id,
                'csrf_token': '<?php echo csrf_token(); ?>'
            };

            for (const [name, value] of Object.entries(inputs)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        }
    }

    // --- Escucha de Notificaciones para Actualización Silenciosa ---
    document.addEventListener('notification_received', function(e) {
        const url = new URL(window.location.href);
        url.searchParams.set('ajax', '1');

        fetch(url)
            .then(res => res.text())
            .then(html => {
                const container = document.getElementById('clientes-table-container');
                if (container) {
                    container.innerHTML = html;
                }
            });
    });
</script>

<?php if ($modal_reopen): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const d = <?php echo json_encode($modal_reopen['data']); ?>;
            <?php if ($modal_reopen['modal'] === 'add'): ?>
                // Re-abrir modal Add con los datos previos
                document.getElementById('cl_nombre').value = d.nombre || '';
                document.getElementById('cl_lada').value = d.lada || '+52';
                document.getElementById('cl_telefono').value = sanitizeTelefono(d.telefono || '');
                document.getElementById('cl_email').value = d.email || '';
                document.getElementById('cl_fnac').value = d.fecha_nacimiento || '';
                document.getElementById('modalAdd').classList.remove('hidden');
            <?php elseif ($modal_reopen['modal'] === 'edit'): ?>
                // Re-abrir modal Edit con los datos previos
                document.getElementById('edit_cl_id').value = d.client_id || '';
                document.getElementById('edit_cl_nombre').value = d.nombre || '';
                document.getElementById('edit_cl_lada').value = d.lada || '+52';
                document.getElementById('edit_cl_telefono').value = sanitizeTelefono(d.telefono || '');
                document.getElementById('edit_cl_email').value = d.email || '';
                document.getElementById('edit_cl_fnac').value = d.fecha_nacimiento || '';
                document.getElementById('modalEdit').classList.remove('hidden');
            <?php endif; ?>
        });
    </script>
<?php endif; ?>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>