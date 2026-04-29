<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Cita - <?php echo htmlspecialchars($global_config['nombre_negocio'] ?? 'Orbloop'); ?></title>
    <link rel="icon" type="image/png" href="<?php echo !empty($global_config['favicon']) ? url($global_config['favicon']) : url('assets/images/icono_orbloop.png'); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar:hover::-webkit-scrollbar-thumb { background-color: #94a3b8; }
    </style>
    <script>const APP_URL = "<?php echo url('/'); ?>";</script>
</head>
<body class="bg-indigo-50 min-h-screen p-6">

    <div class="max-w-md mx-auto">
        <div class="flex items-center justify-between mb-8">
            <a href="<?php echo url('/mi_tarjeta?id=' . $clientId); ?>" class="text-indigo-600 font-bold">← Volver a mi tarjeta</a>
        </div>

        <div class="bg-white rounded-[2.5rem] p-10 shadow-2xl border border-white">
            <h1 class="text-2xl font-black text-slate-800 mb-1">Agendar Cita</h1>
            <?php if($cliente): ?>
                <div class="flex items-center gap-2 mb-8">
                    <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Para: <?php echo htmlspecialchars($cliente['nombre']); ?></span>
                    <span class="text-[10px] text-slate-300 font-bold">#<?php echo str_pad($cliente['id'], 4, '0', STR_PAD_LEFT); ?></span>
                </div>
            <?php else: ?>
                <p class="text-sm text-slate-500 mb-10">Inicie sesión para agendar su próxima cita.</p>
            <?php endif; ?>

            <?php if($success_msg): ?>
                <div class="bg-green-50 text-green-600 p-6 rounded-3xl mb-8 border border-green-100 text-center">
                    <i class="fas fa-check-circle text-3xl mb-3"></i>
                    <p class="font-bold"><?php echo $success_msg; ?></p>
                    <a href="<?php echo url('/mi_tarjeta?id=' . $clientId); ?>" class="mt-4 inline-block bg-green-600 text-white px-6 py-2 rounded-xl text-sm">Volver al inicio</a>
                    <p class="text-[10px] text-green-400 mt-2">Redirigiendo automáticamente en <span id="countdown">3</span> segundos...</p>
                    <script>
                        let seconds = 3;
                        const counter = setInterval(() => {
                            seconds--;
                            document.getElementById('countdown').innerText = seconds;
                            if (seconds <= 0) {
                                clearInterval(counter);
                                window.location.href = "<?php echo url('/mi_tarjeta?id=' . $clientId); ?>";
                            }
                        }, 1000);
                    </script>
                </div>
            <?php elseif($error_msg): ?>
                <div class="bg-rose-50 text-rose-600 p-6 rounded-3xl mb-8 border border-rose-100 text-sm font-bold">
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>

            <?php if(!$success_msg): ?>
            <form id="appointmentForm" action="" method="POST" class="space-y-8">
                <input type="hidden" name="agendar" value="1">
                <input type="hidden" name="cliente_id" value="<?php echo $clientId; ?>">
                
                <div class="space-y-2">
                    <p class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1 mb-2">1. ¿Qué servicio deseas?</p>
                    <div class="relative mb-4">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-search text-slate-300"></i>
                        </div>
                        <input type="text" id="searchServicios" placeholder="Buscar servicio..." class="w-full pl-10 pr-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-100 outline-none transition-all" onkeyup="filterList('searchServicios', 'listaServicios', 'servicio-item')">
                    </div>
                    <div id="listaServicios" class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-72 overflow-y-auto pr-2 custom-scrollbar pt-2">
                        <?php foreach($servicios_lista as $sv): ?>
                            <label class="cursor-pointer group servicio-item" data-search="<?php echo htmlspecialchars(strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $sv['nombre']))); ?>">
                                <input type="radio" name="servicio" value="<?php echo htmlspecialchars($sv['nombre']); ?>" required class="peer hidden" onchange="updateSelectionPreview()">
                                <div class="p-6 rounded-[2rem] border-2 border-slate-50 peer-checked:border-indigo-600 peer-checked:bg-white shadow-sm transition-all flex items-center gap-4 hover:border-slate-200">
                                    <?php 
                                    if(!empty($sv['icono'])): 
                                        $iconClass = $sv['icono'];
                                        if (strpos($iconClass, 'fa') === false) {
                                            $brands = ['twitter', 'facebook', 'instagram', 'linkedin', 'github', 'whatsapp', 'tiktok', 'youtube', 'apple', 'google', 'x-twitter'];
                                            $prefix = in_array(strtolower($iconClass), $brands) ? "fab" : "fas";
                                            $iconClass = "$prefix fa-" . $iconClass;
                                        }
                                    ?>
                                    <div class="w-14 h-14 rounded-2xl bg-slate-50 text-slate-800 flex items-center justify-center text-2xl group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors peer-checked:bg-indigo-600 peer-checked:text-white">
                                        <i class="<?php echo htmlspecialchars($iconClass); ?>"></i>
                                    </div>
                                    <?php endif; ?>
                                    <div>
                                        <p class="text-sm font-black text-slate-800 tracking-tight"><?php echo htmlspecialchars($sv['nombre']); ?></p>
                                        <p class="text-xs font-black text-indigo-600"><?php echo $global_config['moneda'] . number_format($sv['precio'], 2); ?></p>
                                    </div>
                                    <div class="ml-auto opacity-0 peer-checked:opacity-100 transition-opacity">
                                        <i class="fas fa-check-circle text-indigo-600 text-xl"></i>
                                    </div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="space-y-2">
                    <p class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1 mb-2">2. ¿Quién te atenderá?</p>
                    <div class="relative mb-4">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-search text-slate-300"></i>
                        </div>
                        <input type="text" id="searchColaboradores" placeholder="Buscar profesional o especialidad..." class="w-full pl-10 pr-4 py-3 bg-slate-50 border-none rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-100 outline-none transition-all" onkeyup="filterList('searchColaboradores', 'listaColaboradores', 'colab-item')">
                    </div>
                    <div id="listaColaboradores" class="grid grid-cols-1 gap-3 max-h-72 overflow-y-auto pr-2 custom-scrollbar pt-2">
                        <?php foreach($colaboradores_lista as $co): ?>
                            <label class="cursor-pointer colab-item" data-search="<?php echo htmlspecialchars(strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $co['nombre'] . ' ' . $co['especialidad']))); ?>">
                                <input type="radio" name="colaborador_id" value="<?php echo $co['id']; ?>" required class="peer hidden colab-radio" onchange="fetchAvailableSlots()">
                                <div class="p-4 rounded-2xl border-2 border-slate-50 peer-checked:border-indigo-600 peer-checked:bg-white shadow-sm transition-all flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center font-black text-lg">
                                            <?php echo substr($co['nombre'], 0, 1); ?>
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-slate-800"><?php echo htmlspecialchars($co['nombre']); ?></p>
                                            <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest"><?php echo htmlspecialchars($co['especialidad']); ?></p>
                                        </div>
                                    </div>
                                    <div class="w-6 h-6 rounded-full border-2 border-slate-100 peer-checked:border-indigo-600 flex items-center justify-center transition-all">
                                        <div class="w-3 h-3 rounded-full bg-indigo-600 scale-0 peer-checked:scale-100 transition-all"></div>
                                    </div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="space-y-4">
                    <label for="fechaInput" class="text-xs font-black uppercase text-slate-400 tracking-widest ml-1">3. Elige la Fecha</label>
                    <div class="relative">
                        <input type="date" name="fecha" id="fechaInput" required min="<?php echo $fecha_hoy; ?>" value="<?php echo $fecha_seleccionada; ?>" 
                        onchange="fetchAvailableSlots()"
                        class="w-full bg-slate-50 border-none rounded-2xl px-6 py-5 focus:ring-4 focus:ring-indigo-100 outline-none font-black text-slate-700 shadow-sm transition-all cursor-pointer">
                        <div class="absolute right-6 top-1/2 -translate-y-1/2 text-indigo-400 pointer-events-none">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>

                <div class="space-y-6" id="slots_container">
                    <div class="flex items-center justify-between ml-1">
                        <p class="text-xs font-black uppercase text-slate-400 tracking-widest">4. Horarios Disponibles</p>
                    </div>
                    
                    <div id="slots_grid_render" class="space-y-6 animate-in fade-in duration-500">
                        <!-- AJAX content -->
                        <div class="text-center py-10 text-slate-400 italic text-xs font-bold bg-slate-50 rounded-3xl border border-dashed border-slate-100">
                            <i class="fas fa-mouse-pointer mb-2 text-xl block"></i>
                            Primero selecciona un profesional y fecha
                        </div>
                    </div>
                </div>

                <!-- Preview Selection -->
                <div id="selection_preview" class="hidden bg-indigo-600 p-8 rounded-[2rem] text-white shadow-2xl shadow-indigo-100 animate-in slide-in-from-bottom-8 duration-500 border-4 border-white/10">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-60 mb-4">Confirmación de Reserva</p>
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 bg-white/20 rounded-3xl flex items-center justify-center text-2xl backdrop-blur-md">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div>
                            <p class="font-black text-lg tracking-tight" id="prev_fecha_txt">--/--/--</p>
                            <p class="text-xs font-bold opacity-90" id="prev_hora_txt">A las --:--</p>
                        </div>
                    </div>
                </div>

                <button type="submit" id="btn_confirmar" disabled class="w-full py-6 bg-slate-100 text-slate-400 rounded-[2rem] font-black uppercase tracking-[0.2em] text-xs transition-all shadow-xl flex items-center justify-center gap-3 cursor-not-allowed">
                    Confirmar Cita
                </button>
            </form>
            <?php endif; ?>

            <script>
            function filterList(inputId, listId, itemClass) {
                const filter = document.getElementById(inputId).value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                const list = document.getElementById(listId);
                const items = list.getElementsByClassName(itemClass);
                for (let i = 0; i < items.length; i++) {
                    const text = items[i].getAttribute('data-search') || "";
                    // Support basic normalization match if data-search wasn't perfectly normalized by PHP
                    const normalizedText = text.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                    if (normalizedText.indexOf(filter) > -1) {
                        items[i].style.display = "";
                    } else {
                        items[i].style.display = "none";
                    }
                }
            }

            function fetchAvailableSlots() {
                const date = document.getElementById('fechaInput').value;
                const colabId = document.querySelector('input[name="colaborador_id"]:checked')?.value;
                const grid = document.getElementById('slots_grid_render');
                const btn = document.getElementById('btn_confirmar');

                if(!date || !colabId) return;

                grid.innerHTML = '<div class="text-center py-10"><i class="fas fa-spinner fa-spin text-2xl text-indigo-600"></i><p class="text-[10px] font-black text-slate-400 mt-2">BUSCANDO HORARIOS...</p></div>';
                
                fetch(`${APP_URL}api/slots?fecha=${date}&colaborador_id=${colabId}`)
                .then(res => res.json())
                .then(data => {
                    grid.innerHTML = '';
                    if(data.slots.length === 0) {
                        grid.innerHTML = '<div class="bg-rose-50 p-8 rounded-3xl border border-rose-100 text-center animate-in zoom-in"><p class="text-xs font-black text-rose-600 italic">No hay horarios para este día. Por favor busca otra fecha.</p></div>';
                        return;
                    }

                    // Render Slots grouping them
                    const slots = data.slots;
                    const periods = [
                        { label: 'Mañana', icon: 'sun', data: slots.filter(s => s < "12:00") },
                        { label: 'Tarde', icon: 'cloud-sun', data: slots.filter(s => s >= "12:00" && s < "18:00") },
                        { label: 'Noche', icon: 'moon', data: slots.filter(s => s >= "18:00") }
                    ];

                    periods.forEach(p => {
                        if(p.data.length === 0) return;
                        const section = document.createElement('div');
                        section.className = "space-y-4 mb-4";
                        section.innerHTML = `<h5 class="text-[10px] font-black text-slate-300 uppercase tracking-widest flex items-center gap-2 font-black italic"><i class="fas fa-${p.icon}"></i> ${p.label}</h5>`;
                        
                        const innerGrid = document.createElement('div');
                        innerGrid.className = "grid grid-cols-3 gap-2 px-1";
                        
                        p.data.forEach((h, index) => {
                            const timeFmt = data.format === '12h' ? format12h(h) : h;
                            innerGrid.innerHTML += `
                                <label class="cursor-pointer group">
                                    <input type="radio" name="hora" value="${h}" required onchange="updateSelectionPreview('${timeFmt}')" class="peer hidden">
                                    <div class="py-3.5 rounded-2xl border-2 border-slate-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-600 shadow-sm transition-all text-center font-black text-[10px] text-slate-500 peer-checked:text-white group-hover:scale-105 active:scale-95">
                                        ${timeFmt}
                                    </div>
                                </label>`;
                        });
                        section.appendChild(innerGrid);
                        grid.appendChild(section);
                    });

                    // Auto-select first? Maybe not, better UX to let them choose
                });
            }

            function format12h(time) {
                let [h, m] = time.split(':');
                h = parseInt(h);
                const ampm = h >= 12 ? 'PM' : 'AM';
                h = h % 12 || 12;
                return `${h}:${m} ${ampm}`;
            }

            function updateSelectionPreview(horaFormatted) {
                const dateInput = document.getElementById('fechaInput');
                const selectedService = document.querySelector('input[name="servicio"]:checked');
                const selectedHora = document.querySelector('input[name="hora"]:checked');
                const btn = document.getElementById('btn_confirmar');

                if (!dateInput.value || !selectedService) return;

                // Actualizar texto de previsualización
                const d = new Date(dateInput.value + 'T00:00:00');
                const options = { weekday: 'long', day: 'numeric', month: 'long' };
                const dateLong = d.toLocaleDateString('es-ES', options);

                document.getElementById('selection_preview').classList.remove('hidden');
                document.getElementById('prev_fecha_txt').innerText = dateLong.toUpperCase();
                
                if (selectedHora) {
                    const timeFmt = horaFormatted || (typeof format12h === 'function' ? format12h(selectedHora.value) : selectedHora.value);
                    document.getElementById('prev_hora_txt').innerText = "CITA A LAS " + timeFmt;
                    
                    // Habilitar botón solo si hay hora
                    btn.disabled = false;
                    btn.className = "w-full py-6 bg-indigo-600 text-white rounded-[2rem] font-black uppercase tracking-[0.2em] text-xs transition-all shadow-2xl shadow-indigo-100 hover:bg-slate-900 animate-in fade-in cursor-pointer";
                } else {
                    document.getElementById('prev_hora_txt').innerText = "SELECCIONA UN HORARIO";
                    btn.disabled = true;
                    btn.className = "w-full py-6 bg-slate-100 text-slate-400 rounded-[2rem] font-black uppercase tracking-[0.2em] text-xs transition-all shadow-xl flex items-center justify-center gap-3 cursor-not-allowed";
                }
            }
            </script>
            <script>
            // Feature Preservation: Auto-load slots if already preset (QA Optimized)
            window.addEventListener('DOMContentLoaded', () => {
                const fInput = document.getElementById('fechaInput');
                if(fInput && fInput.value && document.querySelector('input[name="colaborador_id"]:checked')) {
                    fetchAvailableSlots();
                }
            });
            </script>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>