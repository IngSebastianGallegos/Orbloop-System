<?php
include_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="mb-10 flex items-center justify-between">
    <div>
        <h3 class="text-2xl font-bold text-slate-800">Panel de Configuración</h3>
        <p class="text-slate-500">Administra todos los parámetros operativos de tu negocio.</p>
    </div>
    <div class="hidden md:block">
        <span class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-full text-xs font-black uppercase tracking-widest border border-indigo-100">Modo Admin Pro</span>
    </div>
</div>

<div class="space-y-8">
    <!-- Navegación de Ajustes Horizontal -->
    <div class="bg-white rounded-2xl p-2 shadow-sm border border-slate-100 flex gap-2 overflow-x-auto sticky top-4 z-40 whitespace-nowrap scrollbar-hide">
        <button onclick="switchConfigTab('general')" data-tab="general" class="tab-btn px-6 py-3 rounded-xl flex items-center gap-3 transition-all font-bold sidebar-item-active">
            <i class="fas fa-sliders-h"></i>
            <span class="text-sm">Identidad</span>
        </button>
        <button onclick="switchConfigTab('lealtad')" data-tab="lealtad" class="tab-btn px-6 py-3 rounded-xl flex items-center gap-3 transition-all font-bold text-slate-500 hover:bg-slate-50">
            <i class="fas fa-heart"></i>
            <span class="text-sm">Reglas de Lealtad</span>
        </button>
        <button onclick="switchConfigTab('agenda')" data-tab="agenda" class="tab-btn px-6 py-3 rounded-xl flex items-center gap-3 transition-all font-bold text-slate-500 hover:bg-slate-50">
            <i class="fas fa-calendar-check"></i>
            <span class="text-sm">Horarios y Citas</span>
        </button>
        <button onclick="switchConfigTab('servicios')" data-tab="servicios" class="tab-btn px-6 py-3 rounded-xl flex items-center gap-3 transition-all font-bold text-slate-500 hover:bg-slate-50">
            <i class="fas fa-list-ul"></i>
            <span class="text-sm">Servicios</span>
        </button>
        <button onclick="switchConfigTab('equipo')" data-tab="equipo" class="tab-btn px-6 py-3 rounded-xl flex items-center gap-3 transition-all font-bold text-slate-500 hover:bg-slate-50">
            <i class="fas fa-users-cog"></i>
            <span class="text-sm">Personal</span>
        </button>
        <button onclick="switchConfigTab('especialidades')" data-tab="especialidades" class="tab-btn px-6 py-3 rounded-xl flex items-center gap-3 transition-all font-bold text-slate-500 hover:bg-slate-50">
            <i class="fas fa-tag"></i>
            <span class="text-sm">Especialidades</span>
        </button>
        <button onclick="switchConfigTab('premios')" data-tab="premios" class="tab-btn px-6 py-3 rounded-xl flex items-center gap-3 transition-all font-bold text-slate-500 hover:bg-slate-50">
            <i class="fas fa-gift"></i>
            <span class="text-sm">Premios</span>
        </button>
    </div>

    <!-- Contenido de las Secciones -->
    <div class="w-full space-y-10">
        <form action="<?php echo url('/api/configuracion/actions'); ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update_config">
            
            <!-- PESTAÑA: IDENTIDAD -->
            <div id="section-general" class="config-section">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-8 border-b border-slate-100">
                        <h4 class="font-bold text-slate-800 flex items-center gap-2"><i class="fas fa-id-card text-slate-400"></i> Identidad del Negocio</h4>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Configuración General y Marca</p>
                    </div>
                    <div class="p-8 space-y-10">
                        <!-- Nombre del Negocio -->
                        <div class="space-y-2">
                            <label for="conf_nombre_negocio" class="block text-sm font-bold text-slate-700">Nombre del Negocio</label>
                            <input type="text" id="conf_nombre_negocio" name="nombre_negocio" value="<?php echo htmlspecialchars($global_config['nombre_negocio'] ?? ''); ?>" class="w-full px-6 py-4 rounded-2xl border border-slate-200 outline-none focus:border-indigo-500 font-black text-xl text-slate-800 shadow-sm transition-all focus:ring-4 focus:ring-indigo-50">
                        </div>
                        
                        <!-- Grid de Identidad Visual -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            
                            <!-- LOGO -->
                            <div class="bg-slate-50/50 p-6 rounded-3xl border border-slate-100 space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Logo Principal</span>
                                    <button type="button" onclick="clearAsset('logo')" class="text-rose-400 hover:text-rose-600 transition-colors text-xs" title="Eliminar Logo">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                                <div class="h-32 flex items-center justify-center bg-white rounded-2xl border-2 border-dashed border-slate-200 overflow-hidden mb-4 relative group">
                                    <img id="preview_logo" src="<?php echo !empty($global_config['logo']) ? url($global_config['logo']) : ''; ?>" class="max-h-full object-contain p-2 <?php echo empty($global_config['logo']) ? 'hidden' : ''; ?>">
                                    <div id="placeholder_logo" class="<?php echo !empty($global_config['logo']) ? 'hidden' : ''; ?> text-center">
                                        <i class="fas fa-image text-2xl text-slate-200 mb-1"></i>
                                        <p class="text-[9px] font-bold text-slate-300 uppercase">Sin Logo</p>
                                    </div>
                                    <input type="hidden" name="remove_logo" id="remove_logo_input" value="0">
                                </div>
                                <div class="space-y-3">
                                    <input type="file" name="logo_file" accept="image/*" class="block w-full text-[9px] text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[9px] file:font-black file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 cursor-pointer" onchange="previewAsset(this, 'preview_logo', 'placeholder_logo')"/>
                                    <input type="text" name="logo_url" id="input_logo_url" value="<?php echo (!empty($global_config['logo']) && strpos($global_config['logo'], 'http') === 0) ? $global_config['logo'] : ''; ?>" placeholder="O pega una URL..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-[10px] outline-none focus:border-indigo-500">
                                </div>
                            </div>

                            <!-- ICONO -->
                            <div class="bg-slate-50/50 p-6 rounded-3xl border border-slate-100 space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Icono App</span>
                                    <button type="button" onclick="clearAsset('icono')" class="text-rose-400 hover:text-rose-600 transition-colors text-xs" title="Eliminar Icono">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                                <div class="h-32 flex items-center justify-center bg-white rounded-2xl border-2 border-dashed border-slate-200 overflow-hidden mb-4 relative">
                                    <img id="preview_icono" src="<?php echo !empty($global_config['icono']) ? url($global_config['icono']) : ''; ?>" class="h-16 w-16 object-contain <?php echo empty($global_config['icono']) ? 'hidden' : ''; ?>">
                                    <div id="placeholder_icono" class="<?php echo !empty($global_config['icono']) ? 'hidden' : ''; ?> text-center">
                                        <i class="fas fa-mobile-alt text-2xl text-slate-200 mb-1"></i>
                                        <p class="text-[9px] font-bold text-slate-300 uppercase">Sin Icono</p>
                                    </div>
                                    <input type="hidden" name="remove_icono" id="remove_icono_input" value="0">
                                </div>
                                <div class="space-y-3">
                                    <input type="file" name="icon_file" accept="image/*" class="block w-full text-[9px] text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[9px] file:font-black file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 cursor-pointer" onchange="previewAsset(this, 'preview_icono', 'placeholder_icono')"/>
                                    <input type="text" name="icono_url" id="input_icono_url" value="<?php echo (!empty($global_config['icono']) && strpos($global_config['icono'], 'http') === 0) ? $global_config['icono'] : ''; ?>" placeholder="O pega una URL..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-[10px] outline-none focus:border-indigo-500">
                                </div>
                            </div>

                            <!-- FAVICON -->
                            <div class="bg-slate-50/50 p-6 rounded-3xl border border-slate-100 space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 italic">Favicon</span>
                                    <button type="button" onclick="clearAsset('favicon')" class="text-rose-400 hover:text-rose-600 transition-colors text-xs" title="Eliminar Favicon">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                                <div class="h-32 flex items-center justify-center bg-white rounded-2xl border-2 border-dashed border-slate-200 overflow-hidden mb-4 relative">
                                    <img id="preview_favicon" src="<?php echo !empty($global_config['favicon']) ? url($global_config['favicon']) : ''; ?>" class="h-10 w-10 object-contain <?php echo empty($global_config['favicon']) ? 'hidden' : ''; ?>">
                                    <div id="placeholder_favicon" class="<?php echo !empty($global_config['favicon']) ? 'hidden' : ''; ?> text-center">
                                        <i class="fas fa-globe text-2xl text-slate-200 mb-1"></i>
                                        <p class="text-[9px] font-bold text-slate-300 uppercase">Sin Favicon</p>
                                    </div>
                                    <input type="hidden" name="remove_favicon" id="remove_favicon_input" value="0">
                                </div>
                                <div class="space-y-3">
                                    <input type="file" name="favicon_file" accept="image/*" class="block w-full text-[9px] text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[9px] file:font-black file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100 cursor-pointer" onchange="previewAsset(this, 'preview_favicon', 'placeholder_favicon')"/>
                                    <input type="text" name="favicon_url" id="input_favicon_url" value="<?php echo (!empty($global_config['favicon']) && strpos($global_config['favicon'], 'http') === 0) ? $global_config['favicon'] : ''; ?>" placeholder="O pega una URL..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-[10px] outline-none focus:border-indigo-500">
                                </div>
                            </div>
                        </div>

                        <script>
                        function previewAsset(input, previewId, placeholderId) {
                            if (input.files && input.files[0]) {
                                var reader = new FileReader();
                                reader.onload = function(e) {
                                    document.getElementById(previewId).src = e.target.result;
                                    document.getElementById(previewId).classList.remove('hidden');
                                    document.getElementById(placeholderId).classList.add('hidden');
                                };
                                reader.readAsDataURL(input.files[0]);
                                // Resetear flag de borrado si se sube uno nuevo
                                const type = previewId.replace('preview_', '');
                                document.getElementById('remove_' + type + '_input').value = '0';
                            }
                        }

                        function clearAsset(type) {
                            if(confirm('¿Estás seguro de que deseas eliminar este elemento?')) {
                                document.getElementById('preview_' + type).src = '';
                                document.getElementById('preview_' + type).classList.add('hidden');
                                document.getElementById('placeholder_' + type).classList.remove('hidden');
                                document.getElementById('remove_' + type + '_input').value = '1';
                                // Limpiar también el input de URL si existía
                                const urlInput = document.getElementById('input_' + type + '_url');
                                if(urlInput) urlInput.value = '';
                            }
                        }
                        </script>

                        <div class="space-y-2">
                            <label for="conf_direccion" class="block text-sm font-bold text-slate-700">Dirección Física</label>
                            <textarea id="conf_direccion" name="direccion" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500 font-medium"><?php echo htmlspecialchars($global_config['direccion'] ?? ''); ?></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-2">
                                <label for="conf_whatsapp" class="block text-sm font-bold text-slate-700">WhatsApp</label>
                                <input type="text" id="conf_whatsapp" name="whatsapp_phone" value="<?php echo htmlspecialchars($global_config['whatsapp_phone'] ?? ''); ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold">
                            </div>
                            <div class="space-y-2">
                                <label for="conf_facebook" class="block text-sm font-bold text-slate-700">Facebook</label>
                                <input type="text" id="conf_facebook" name="facebook_url" value="<?php echo htmlspecialchars($global_config['facebook_url'] ?? ''); ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200">
                            </div>
                            <div class="space-y-2">
                                <label for="conf_instagram" class="block text-sm font-bold text-slate-700">Instagram</label>
                                <input type="text" id="conf_instagram" name="instagram_url" value="<?php echo htmlspecialchars($global_config['instagram_url'] ?? ''); ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200">
                            </div>
                        </div>

                        <!-- NUEVOS CAMPOS: DOMINIO Y CORREO -->
                        <div class="pt-8 border-t border-slate-50 space-y-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                <div class="space-y-2">
                                    <label for="conf_dominio" class="block text-sm font-bold text-slate-700">Dominio Web</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                            <i class="fas fa-link text-xs"></i>
                                        </div>
                                        <input type="text" id="conf_dominio" name="dominio_web" value="<?php echo htmlspecialchars($global_config['dominio_web'] ?? ''); ?>" placeholder="ej: misitio.com" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 font-bold text-indigo-600 outline-none focus:border-indigo-500">
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label for="conf_email_info" class="block text-sm font-bold text-slate-700">Canal de Información</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                            <i class="fas fa-info-circle text-xs"></i>
                                        </div>
                                        <input type="email" id="conf_email_info" name="email_info" value="<?php echo htmlspecialchars($global_config['email_info'] ?? ''); ?>" placeholder="info@misitio.com" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 font-bold text-slate-700 outline-none focus:border-indigo-500">
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label for="conf_email_legal" class="block text-sm font-bold text-slate-700">Canal Legal</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                            <i class="fas fa-balance-scale text-xs"></i>
                                        </div>
                                        <input type="email" id="conf_email_legal" name="email_legal" value="<?php echo htmlspecialchars($global_config['email_legal'] ?? ''); ?>" placeholder="legal@misitio.com" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 font-bold text-slate-700 outline-none focus:border-indigo-500">
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label for="conf_email_contacto" class="block text-sm font-bold text-slate-700">Canal de Soporte / Contacto</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                            <i class="fas fa-headset text-xs"></i>
                                        </div>
                                        <input type="email" id="conf_email_contacto" name="email_contacto" value="<?php echo htmlspecialchars($global_config['email_contacto'] ?? ''); ?>" placeholder="soporte@misitio.com" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 font-bold text-slate-700 outline-none focus:border-indigo-500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label for="conf_moneda" class="block text-sm font-bold text-slate-700">Moneda / Símbolo</label>
                                <input type="text" id="conf_moneda" name="moneda" value="<?php echo htmlspecialchars($global_config['moneda'] ?? '$'); ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-black text-indigo-600">
                            </div>
                            <!-- BUSCADOR DE ZONA HORARIA -->
                            <div class="space-y-2 relative">
                                <label for="tz_search" class="block text-sm font-bold text-slate-700 flex justify-between items-center">
                                    <span>Zona Horaria (Global)</span>
                                    <span id="tz_preview" class="text-[10px] bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-md font-black italic">---</span>
                                </label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                                    </div>
                                    <input type="text" id="tz_search" placeholder="Escribe tu ciudad o país (ej: Mexico, Madrid, Bogota...)" 
                                           class="w-full pl-10 pr-4 py-4 rounded-2xl border-2 border-slate-100 outline-none focus:border-indigo-500 font-bold text-sm shadow-sm transition-all"
                                           oninput="filterTimezones(this.value)">
                                </div>
                                <select name="timezone" id="timezone_select" onchange="updateTZPreview()" class="w-full mt-2 px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500 font-medium text-xs max-h-48 overflow-y-auto bg-white">
                                    <?php 
                                        $all_tzs = DateTimeZone::listIdentifiers();
                                        foreach($all_tzs as $tz_id):
                                            $now_tz = new DateTime("now", new DateTimeZone($tz_id));
                                            $offset = $now_tz->format('P');
                                            $current_time = $now_tz->format('H:i');
                                            $sel = (($global_config['timezone'] ?? 'America/Mexico_City') == $tz_id) ? 'selected' : '';
                                            echo "<option value='$tz_id' $sel data-time='$current_time' class='py-2'>(UTC $offset) $tz_id</option>";
                                        endforeach;
                                    ?>
                                </select>
                                <p class="text-[9px] text-slate-400 font-medium italic mt-1">Sugerencia: Escribe el nombre de tu ciudad principal.</p>
                            </div>

                            <script>
                            function filterTimezones(val) {
                                const select = document.getElementById('timezone_select');
                                const options = select.options;
                                const search = val.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                                
                                if (search.length === 0) return;

                                let firstMatchIdx = -1;
                                
                                for (let i = 0; i < options.length; i++) {
                                    const text = options[i].text.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                                    const match = text.includes(search);
                                    
                                    if (match) {
                                        options[i].disabled = false;
                                        options[i].hidden = false;
                                        options[i].style.display = 'block';
                                        if (firstMatchIdx === -1) firstMatchIdx = i;
                                    } else {
                                        options[i].disabled = true;
                                        options[i].hidden = true;
                                        options[i].style.display = 'none';
                                    }
                                }

                                // AUTO-SELECCIÓN PROACTIVA: 
                                // Si encontramos una coincidencia mientras escribes, la seleccionamos de una vez
                                if (firstMatchIdx !== -1) {
                                    select.selectedIndex = firstMatchIdx;
                                    updateTZPreview(); // Actualizar la hora local al instante
                                }
                            }

                            function updateTZPreview() {
                                const sel = document.getElementById('timezone_select');
                                const opt = sel.options[sel.selectedIndex];
                                if (!opt) return;
                                const time = opt.getAttribute('data-time');
                                document.getElementById('tz_preview').innerText = "Hora local ahora: " + time;
                            }
                            // Init
                            document.addEventListener('DOMContentLoaded', updateTZPreview);
                            </script>
                        </div>

                        <div class="space-y-4 pt-8 border-t border-slate-50">
                            <p class="block text-sm font-bold text-slate-700 italic opacity-40 uppercase tracking-widest text-[10px]">Formato y Localización</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="conf_format_time" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Estilo de Hora</label>
                                    <select id="conf_format_time" name="format_time" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500 font-bold text-xs">
                                        <option value="24h" <?php echo (($global_config['format_time'] ?? '24h') == '24h') ? 'selected' : ''; ?>>24 Horas (14:30)</option>
                                        <option value="12h" <?php echo (($global_config['format_time'] ?? '24h') == '12h') ? 'selected' : ''; ?>>12 Horas (02:30 PM)</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label for="conf_format_date" class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Estilo de Fecha</label>
                                    <select id="conf_format_date" name="format_date" class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500 font-bold text-xs">
                                        <option value="d/m/Y" <?php echo (($global_config['format_date'] ?? 'd/m/Y') == 'd/m/Y') ? 'selected' : ''; ?>>Día/Mes/Año</option>
                                        <option value="m/d/Y" <?php echo (($global_config['format_date'] ?? 'd/m/Y') == 'm/d/Y') ? 'selected' : ''; ?>>Mes/Día/Año</option>
                                        <option value="Y-m-d" <?php echo (($global_config['format_date'] ?? 'd/m/Y') == 'Y-m-d') ? 'selected' : ''; ?>>Año-Mes-Día</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <!-- Entorno de Aplicación -->
                        <div class="space-y-4 pt-8 border-t border-slate-50">
                            <p class="block text-sm font-bold text-slate-700 italic opacity-40 uppercase tracking-widest text-[10px]">Entorno del Sistema</p>
                            <div class="bg-indigo-50/50 p-6 rounded-3xl border border-indigo-100 flex items-center justify-between gap-6">
                                <div>
                                    <h5 class="font-black text-slate-800 text-sm">Modo de Operación</h5>
                                    <p class="text-[10px] text-slate-500 font-medium">Controla si los errores son visibles (Desarrollo) o se guardan en logs (Producción).</p>
                                </div>
                                <div class="flex bg-white p-1 rounded-2xl border border-slate-200 shadow-sm">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="app_env" value="development" <?php echo (($global_config['app_env'] ?? 'production') == 'development') ? 'checked' : ''; ?> class="peer hidden">
                                        <span class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest block peer-checked:bg-amber-500 peer-checked:text-white text-slate-400 transition-all italic">Desarrollo</span>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="app_env" value="production" <?php echo (($global_config['app_env'] ?? 'production') == 'production') ? 'checked' : ''; ?> class="peer hidden">
                                        <span class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest block peer-checked:bg-emerald-600 peer-checked:text-white text-slate-400 transition-all italic">Producción</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-8 bg-slate-50 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="px-10 py-5 bg-indigo-600 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-2xl shadow-indigo-200 hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
                            <i class="fas fa-save"></i> Guardar Cambios de Identidad
                        </button>
                    </div>
                </div>
            </div>

            <!-- PESTAÑA: LEALTAD -->
            <div id="section-lealtad" class="config-section hidden">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-8 border-b border-slate-100">
                        <h4 class="font-bold text-slate-800 flex items-center gap-2"><i class="fas fa-heart text-slate-400"></i> Reglas de Lealtad</h4>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Programa de Recompensas</p>
                    </div>
                    <div class="p-8 space-y-8">
                        <div>
                            <p class="block text-sm font-bold text-slate-700 mb-6 text-center">Selecciona el Modo Principal</p>
                            <div class="flex flex-col md:flex-row gap-6 max-w-2xl mx-auto">
                                <label class="flex-1 cursor-pointer">
                                    <input type="radio" name="modo_lealtad" value="puntos" <?php echo ($global_config['modo_lealtad'] == 'puntos') ? 'checked' : ''; ?> class="peer hidden" onchange="toggleLoyaltyMode('puntos')">
                                    <div class="p-8 rounded-[2rem] border-2 border-slate-100 peer-checked:border-indigo-600 peer-checked:bg-white shadow-sm peer-checked:shadow-2xl peer-checked:shadow-indigo-100 transition-all text-center h-full flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 bg-slate-50 text-slate-400 peer-checked:bg-indigo-600 peer-checked:text-white rounded-2xl flex items-center justify-center text-2xl mb-4 transition-all">
                                            <i class="fas fa-coins"></i>
                                        </div>
                                        <p class="text-sm font-black uppercase tracking-widest">Sistema de Puntos</p>
                                        <p class="text-[10px] text-slate-400 mt-2 leading-relaxed">Acumula puntos por cada visita o consumo (Base: 100 pts = 1 unidad de valor).</p>
                                    </div>
                                </label>
                                <label class="flex-1 cursor-pointer">
                                    <input type="radio" name="modo_lealtad" value="sellos" <?php echo ($global_config['modo_lealtad'] == 'sellos') ? 'checked' : ''; ?> class="peer hidden" onchange="toggleLoyaltyMode('sellos')">
                                    <div class="p-8 rounded-[2rem] border-2 border-slate-100 peer-checked:border-indigo-600 peer-checked:bg-white shadow-sm peer-checked:shadow-2xl peer-checked:shadow-indigo-100 transition-all text-center h-full flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 bg-slate-50 text-slate-400 peer-checked:bg-indigo-600 peer-checked:text-white rounded-2xl flex items-center justify-center text-2xl mb-4 transition-all">
                                            <i class="fas fa-stamp"></i>
                                        </div>
                                        <p class="text-sm font-black uppercase tracking-widest">Tarjeta de Sellos</p>
                                        <p class="text-[10px] text-slate-400 mt-2 leading-relaxed">Clásico estilo de "Visita #10 Gratis". (1 cita = 100 pts = 1 sello).</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div id="settings_puntos" class="<?php echo ($global_config['modo_lealtad'] == 'puntos') ? '' : 'hidden'; ?> grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-slate-50">
                            <div class="space-y-2">
                                <label for="conf_puntos_por_cita" class="block text-sm font-bold text-slate-700">Puntos por Cita</label>
                                <input type="number" id="conf_puntos_por_cita" name="puntos_por_cita" value="<?php echo $global_config['puntos_por_cita']; ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-black text-indigo-600 text-xl">
                            </div>
                            <div class="space-y-2">
                                <label for="conf_puntos_propaganda" class="block text-sm font-bold text-slate-700">Bono por Publicidad (Puntos)</label>
                                <input type="number" id="conf_puntos_propaganda" name="puntos_propaganda" value="<?php echo $global_config['puntos_propaganda']; ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-black text-emerald-600 text-xl">
                            </div>
                        </div>

                        <div id="settings_sellos" class="<?php echo ($global_config['modo_lealtad'] == 'sellos') ? '' : 'hidden'; ?> pt-8 border-t border-slate-50">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl mx-auto">
                                <div class="text-center space-y-4">
                                    <label for="conf_max_sellos" class="text-[10px] font-black uppercase text-indigo-400 tracking-widest block">Capacidad de la Tarjeta (Sellos)</label>
                                    <input type="number" id="conf_max_sellos" name="max_sellos" value="<?php echo $global_config['max_sellos']; ?>" class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 outline-none focus:border-indigo-500 font-black text-3xl text-center text-indigo-600">
                                    <p class="text-[10px] text-slate-400 italic">Ejemplo: 10 sellos para llenar el cartón.</p>
                                </div>
                                <div class="text-center space-y-4">
                                    <label for="conf_valor_sello_puntos" class="text-[10px] font-black uppercase text-pink-400 tracking-widest block">Valor del Sello (En Puntos)</label>
                                    <input type="number" id="conf_valor_sello_puntos" name="valor_sello_puntos" value="<?php echo $global_config['valor_sello_puntos'] ?? 100; ?>" class="w-full px-6 py-4 rounded-2xl border-2 border-slate-100 outline-none focus:border-pink-500 font-black text-3xl text-center text-pink-600">
                                    <p class="text-[10px] text-slate-400 italic">Conversión visual. Ej: Cada 100 puntos = 1 Sello prendido.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-8 bg-slate-50 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="px-10 py-4 bg-indigo-600 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-100">Guardar Reglas</button>
                    </div>
                </div>
            </div>

            <!-- PESTAÑA: AGENDA -->
            <div id="section-agenda" class="config-section hidden">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-8 border-b border-slate-100">
                        <h4 class="font-bold text-slate-800 flex items-center gap-2"><i class="fas fa-calendar-check text-slate-400"></i> Horarios y Agenda</h4>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Gestión del Tiempo</p>
                    </div>
                    <div class="p-8 space-y-10">
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                            <div class="space-y-2">
                                <label for="conf_hora_inicio" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Hora Apertura</label>
                                <input type="time" id="conf_hora_inicio" name="hora_inicio" value="<?php echo $global_config['hora_inicio']; ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-black text-slate-700">
                            </div>
                            <div class="space-y-2">
                                <label for="conf_hora_fin" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Hora Cierre</label>
                                <input type="time" id="conf_hora_fin" name="hora_fin" value="<?php echo $global_config['hora_fin']; ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-black text-slate-700">
                            </div>
                            <div class="space-y-2">
                                <label for="conf_almuerzo_inicio" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Inicio Almuerzo</label>
                                <input type="time" id="conf_almuerzo_inicio" name="almuerzo_inicio" value="<?php echo $global_config['almuerzo_inicio']; ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold text-indigo-600 bg-indigo-50/20">
                            </div>
                            <div class="space-y-2">
                                <label for="conf_almuerzo_fin" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Fin Almuerzo</label>
                                <input type="time" id="conf_almuerzo_fin" name="almuerzo_fin" value="<?php echo $global_config['almuerzo_fin']; ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold text-indigo-600 bg-indigo-50/20">
                            </div>

                            <div class="space-y-2">
                                <label for="conf_intervalo_citas" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Intervalo por Cita</label>
                                <div class="flex items-center gap-3">
                                    <input type="number" id="conf_intervalo_citas" name="intervalo_citas" value="<?php echo $global_config['intervalo_citas'] ?? 30; ?>" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold text-indigo-600 bg-indigo-50/20">
                                    <span class="text-xs font-bold text-slate-500">min</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 pt-10 border-t border-slate-50">
                            <div>
                                <p class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Días Laborales</p>
                                <div class="flex flex-wrap gap-2">
                                    <?php 
                                    $dias_semana = [1 => 'Lu', 2 => 'Ma', 3 => 'Mi', 4 => 'Ju', 5 => 'Vi', 6 => 'Sa', 0 => 'Do'];
                                    $laborales = explode(',', $global_config['dias_laborales'] ?? '1,2,3,4,5,6');
                                    foreach($dias_semana as $id => $nombre): 
                                        $checked = in_array($id, $laborales) ? 'checked' : '';
                                        $active_bg = in_array($id, $laborales) ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-400';
                                    ?>
                                    <label class="w-12 h-12 rounded-xl flex items-center justify-center font-black transition-all cursor-pointer border border-slate-100 <?php echo $active_bg; ?>">
                                        <input type="checkbox" name="dias_laborales[]" value="<?php echo $id; ?>" class="hidden" <?php echo $checked; ?> onchange="this.parentElement.classList.toggle('bg-indigo-600'); this.parentElement.classList.toggle('text-white'); this.parentElement.classList.toggle('bg-slate-50'); this.parentElement.classList.toggle('text-slate-400');">
                                        <?php echo $nombre; ?>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <label for="conf_limite_cancelacion_horas" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Política de Cancelación</label>
                                <div class="flex items-center gap-3">
                                    <input type="number" id="conf_limite_cancelacion_horas" name="limite_cancelacion_horas" value="<?php echo $global_config['limite_cancelacion_horas'] ?? 2; ?>" class="w-24 px-4 py-3 rounded-xl border border-slate-200 font-black text-indigo-600 outline-none focus:border-indigo-600">
                                    <label for="conf_unidad_cancelacion" class="sr-only">Unidad de Tiempo</label>
                                    <select id="conf_unidad_cancelacion" name="unidad_cancelacion" class="px-4 py-3 rounded-xl border border-slate-200 font-bold text-slate-600 outline-none focus:border-indigo-600">
                                        <option value="horas" <?php echo (($global_config['unidad_cancelacion'] ?? 'horas') == 'horas') ? 'selected' : ''; ?>>Horas</option>
                                        <option value="minutos" <?php echo (($global_config['unidad_cancelacion'] ?? 'horas') == 'minutos') ? 'selected' : ''; ?>>Minutos</option>
                                    </select>
                                    <span class="text-xs font-bold text-slate-500">antes de la cita</span>
                                </div>
                                <p class="text-[10px] text-slate-400 italic">El cliente no podrá cancelar por sí mismo si falta menos de este tiempo.</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-8 bg-slate-50 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="px-10 py-4 bg-indigo-600 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-100">Guardar Horarios</button>
                    </div>
                </div>
            </div>
        </div>
        </form>
        <!-- PESTAÑA: SERVICIOS -->
<div id="section-servicios" class="config-section hidden">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h4 class="font-bold text-slate-800 flex items-center gap-2"><i class="fas fa-list-ul text-slate-400"></i> Catálogo de Servicios</h4>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Servicios Disponibles</p>
            </div>
            <button onclick="document.getElementById('modalAddServicio').classList.remove('hidden')" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-indigo-100">Nuevo Servicio</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-slate-500 text-[10px] uppercase font-black">
                    <tr>
                        <th class="px-8 py-4">Nombre del Servicio</th>
                        <th class="px-8 py-4 text-center">Duración</th>
                        <th class="px-8 py-4 text-center">Precio</th>
                        <th class="px-8 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 italic">
                    <?php if(empty($servicios)): ?>
                        <tr><td colspan="4" class="px-8 py-10 text-center text-slate-400">No hay servicios registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach($servicios as $sv): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors not-italic">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-4">
                                    <?php 
                                    if(!empty($sv['icono'])): 
                                        $iconClass = $sv['icono'];
                                        if (strpos($iconClass, 'fa') === false) {
                                            $brands = ['twitter', 'facebook', 'instagram', 'linkedin', 'github', 'whatsapp', 'tiktok', 'youtube', 'apple', 'google', 'x-twitter'];
                                            $prefix = in_array(strtolower($iconClass), $brands) ? "fab" : "fas";
                                            $iconClass = "$prefix fa-" . $iconClass;
                                        }
                                    ?>
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-lg shadow-sm border border-indigo-100">
                                        <i class="<?php echo htmlspecialchars($iconClass); ?>"></i>
                                    </div>
                                    <?php endif; ?>
                                    <span class="font-bold text-slate-800"><?php echo htmlspecialchars($sv['nombre']); ?></span>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-center text-slate-500 font-medium"><?php echo $sv['duracion']; ?> min</td>
                            <td class="px-8 py-4 text-center font-black text-indigo-600"><?php echo $global_config['moneda']; ?><?php echo number_format($sv['precio'], 2); ?></td>
                            <td class="px-8 py-4 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <button onclick="openEditService(<?php echo $sv['id']; ?>, '<?php echo addslashes($sv['nombre']); ?>', <?php echo $sv['duracion']; ?>, <?php echo $sv['precio']; ?>, '<?php echo addslashes($sv['icono'] ?? ''); ?>')" class="text-indigo-400 hover:text-indigo-600 transition-colors">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?php echo url('/api/configuracion/actions?delete_service=' . $sv['id']); ?>" onclick="return confirm('¿Eliminar servicio?')" class="text-rose-300 hover:text-rose-600 transition-colors">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- PESTAÑA: EQUIPO -->
<div id="section-equipo" class="config-section hidden">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h4 class="font-bold text-slate-800 flex items-center gap-2"><i class="fas fa-users-cog text-slate-400"></i> Equipo de Trabajo</h4>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Gestión de Personal</p>
            </div>
            <button onclick="document.getElementById('modalAddStaff').classList.remove('hidden')" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-lg shadow-indigo-100">Añadir Staff</button>
        </div>
        <div class="p-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if(empty($colaboradores)): ?>
                <p class="col-span-full text-center text-slate-400 py-10">No hay colaboradores registrados.</p>
            <?php else: ?>
                <?php foreach($colaboradores as $co): ?>
                <div class="bg-indigo-50/30 p-6 rounded-3xl border border-indigo-100/50 relative group">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center overflow-hidden shadow-sm border-2 border-white">
                            <?php if(!empty($co['foto_url'])): ?>
                                <img src="<?php echo htmlspecialchars($co['foto_url']); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-2xl text-indigo-400 bg-indigo-50">
                                    <?php if($co['genero'] == 'Hombre'): ?>
                                        <i class="fas fa-person"></i>
                                    <?php elseif($co['genero'] == 'Mujer'): ?>
                                        <i class="fas fa-person-dress"></i>
                                    <?php else: ?>
                                        <i class="fas fa-user"></i>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="font-black text-slate-800 leading-tight"><?php echo htmlspecialchars($co['nombre']); ?></p>
                            <p class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest"><?php echo htmlspecialchars($co['especialidad']); ?></p>
                        </div>
                    </div>
                    <div class="absolute top-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition-all">
                        <button onclick="openEditStaff(<?php echo $co['id']; ?>, '<?php echo addslashes($co['nombre']); ?>', '<?php echo addslashes($co['especialidad']); ?>', '<?php echo addslashes($co['foto_url'] ?? ''); ?>', '<?php echo $co['genero']; ?>')" class="text-slate-400 hover:text-indigo-600 transition-colors"><i class="fas fa-edit"></i></button>
                        <a href="<?php echo url('/api/configuracion/actions?delete_staff=' . $co['id']); ?>" onclick="return confirm('¿Eliminar miembro?')" class="text-slate-400 hover:text-rose-600 transition-colors"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- PESTAÑA: ESPECIALIDADES -->
<div id="section-especialidades" class="config-section hidden">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h4 class="font-bold text-slate-800 flex items-center gap-2"><i class="fas fa-tag text-slate-400"></i> Especialidades</h4>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Categorías</p>
            </div>
            <form action="<?php echo url('/api/configuracion/actions'); ?>" method="POST" class="flex gap-2">
                <input type="hidden" name="action" value="add_specialty">
                <label for="new_specialty_name" class="sr-only">Nombre de Nueva Especialidad</label>
                <input type="text" id="new_specialty_name" name="nombre_especialidad" required placeholder="Nueva..." class="px-4 py-2 bg-white border border-slate-200 rounded-xl outline-none focus:border-indigo-500 text-xs font-bold w-32">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-xs font-black uppercase"><i class="fas fa-plus"></i></button>
            </form>
        </div>
        <div class="p-8 flex flex-wrap gap-4">
            <?php if(empty($especialidades)): ?>
                <p class="text-center text-slate-400 text-xs w-full italic">No hay especialidades registradas.</p>
            <?php else: ?>
                <?php foreach($especialidades as $es): ?>
                <div class="px-6 py-3 bg-slate-50 border border-slate-100 rounded-2xl flex items-center gap-4 group">
                    <span class="text-xs font-black text-slate-700 uppercase tracking-widest"><?php echo htmlspecialchars($es['nombre']); ?></span>
                    <a href="<?php echo url('/api/configuracion/actions?delete_specialty=' . $es['id']); ?>" onclick="return confirm('¿Eliminar especialidad?')" class="text-slate-300 hover:text-rose-500 opacity-0 group-hover:opacity-100 transition-all text-xs">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- PESTAÑA: PREMIOS -->
<div id="section-premios" class="config-section hidden">
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h4 class="font-bold text-slate-800 flex items-center gap-2"><i class="fas fa-gift text-slate-400"></i> Premios y Canjes</h4>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Catálogo de Recompensas</p>
            </div>
            <form action="<?php echo url('/api/configuracion/actions'); ?>" method="POST" class="flex gap-2">
                <input type="hidden" name="action" value="add_prize">
                <label for="new_prize_name" class="sr-only">Nombre Recompensa</label>
                <input type="text" id="new_prize_name" name="nombre_premio" required placeholder="Nombre Recompensa" class="px-4 py-2 bg-white border border-slate-200 rounded-xl outline-none focus:border-indigo-500 text-xs font-bold w-40">
                <label for="new_prize_type" class="sr-only">Tipo</label>
                <select id="new_prize_type" name="tipo_premio" class="px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-indigo-500 text-xs font-bold text-slate-700">
                    <option value="puntos">Costo en Pts</option>
                    <option value="sellos">Costo en Sellos</option>
                </select>
                <label for="new_prize_cost" class="sr-only">Costo</label>
                <input type="number" id="new_prize_cost" name="puntos_premio" required placeholder="Cantidad" class="px-4 py-2 bg-white border border-slate-200 rounded-xl outline-none focus:border-indigo-500 text-xs font-bold w-24">
                <button type="submit" class="bg-amber-500 text-white px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest"><i class="fas fa-plus"></i> Cargar Recompensa</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-slate-500 text-[10px] uppercase font-black">
                    <tr>
                        <th class="px-8 py-4">Premio</th>
                        <th class="px-8 py-4 text-center">Puntos / Sellos</th>
                        <th class="px-8 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if(empty($premios)): ?>
                        <tr><td colspan="3" class="px-8 py-6 text-center text-slate-400 text-xs italic">No hay premios registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach($premios as $pr): ?>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-8 py-4 font-bold text-slate-700"><?php echo htmlspecialchars($pr['nombre']); ?></td>
                            <td class="px-8 py-4 text-center items-center gap-2">
                                <?php if($pr['tipo_premio'] == 'sellos'): ?>
                                    <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-black border border-indigo-100 flex items-center gap-1 justify-center w-24 mx-auto"><i class="fas fa-stamp"></i> <?php echo $pr['puntos_requeridos']; ?> Sellos</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-black border border-emerald-100 flex items-center gap-1 justify-center w-24 mx-auto"><i class="fas fa-coins"></i> <?php echo $pr['puntos_requeridos']; ?> Pts</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-8 py-4 text-center">
                                <a href="<?php echo url('/api/configuracion/actions?delete_prize=' . $pr['id']); ?>" onclick="return confirm('¿Eliminar premio?')" class="text-slate-300 hover:text-rose-600 transition-colors"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>
<script>
function toggleLoyaltyMode(mode) {
    const p = document.getElementById('settings_puntos');
    const s = document.getElementById('settings_sellos');
    if(mode === 'puntos') {
        p.classList.remove('hidden');
        s.classList.add('hidden');
    } else {
        p.classList.add('hidden');
        s.classList.remove('hidden');
    }
}

function openEditService(id, nombre, duracion, precio, icono) {
    document.getElementById('edit_service_id').value = id;
    document.getElementById('edit_nombre_servicio').value = nombre;
    document.getElementById('edit_duracion_servicio').value = duracion;
    document.getElementById('edit_precio_servicio').value = precio;
    document.getElementById('edit_icono_servicio').value = icono;
    // Trigger preview
    document.getElementById('edit_icono_servicio').dispatchEvent(new Event('input'));
    document.getElementById('modalEditServicio').classList.remove('hidden');
}

    function openEditStaff(id, nombre, espec, foto, genero) {
        document.getElementById('edit_staff_id').value = id;
        document.getElementById('edit_staff_nombre').value = nombre;
        document.getElementById('edit_staff_especialidad').value = espec;
        document.getElementById('edit_staff_foto').value = foto;
        document.getElementById('edit_staff_genero').value = genero;
        document.getElementById('modalEditStaff').classList.remove('hidden');
    }

    function switchConfigTab(tabId) {
        // Hide all sections
        document.querySelectorAll('.config-section').forEach(section => {
            section.classList.add('hidden');
        });
        // Show target section
        document.getElementById('section-' + tabId).classList.remove('hidden');
        
        // Update Buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            if(btn.dataset.tab === tabId) {
                btn.classList.add('sidebar-item-active');
                btn.classList.remove('text-slate-500', 'hover:bg-slate-50');
            } else {
                btn.classList.remove('sidebar-item-active');
                btn.classList.add('text-slate-500', 'hover:bg-slate-50');
            }
        });

        // Save active tab in local storage if desired
        localStorage.setItem('activeSettingsTab', tabId);
    }

    // Restore last active tab
    const savedTab = localStorage.getItem('activeSettingsTab');
    if(savedTab) switchConfigTab(savedTab);
</script>

<!-- MODAL: ADD SERVICE -->
<div id="modalAddServicio" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-6">
    <div class="bg-white rounded-[2.5rem] p-10 max-w-sm w-full shadow-2xl">
        <h4 class="text-xl font-black text-slate-800 mb-6 uppercase tracking-widest text-sm text-indigo-500">Nuevo Servicio</h4>
        <form action="<?php echo url('/api/configuracion/actions'); ?>" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="add_service">
            <div>
                <label for="add_service_nombre" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nombre</label>
                <input type="text" id="add_service_nombre" name="nombre_servicio" required placeholder="Ej. Corte de Cabello" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold outline-none focus:border-indigo-500">
            </div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label for="add_service_icono" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Icono (FontAwesome)</label>
                    <a href="https://fontawesome.com/v6/search?o=r&m=free" target="_blank" class="text-[9px] font-bold text-indigo-400 hover:underline"><i class="fas fa-external-link-alt text-[8px]"></i> Ver catálogo</a>
                </div>
                <div class="relative">
                    <input type="text" id="add_service_icono" name="icono_servicio" placeholder="Ej: cut, whatsapp, x-twitter" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold outline-none focus:border-indigo-500 pr-12"
                        oninput="const brands = ['twitter', 'facebook', 'instagram', 'whatsapp', 'tiktok', 'youtube', 'x-twitter']; const prefix = brands.includes(this.value.toLowerCase()) ? 'fab' : 'fas'; this.nextElementSibling.querySelector('i').className = this.value.includes('fa') ? this.value : prefix + ' fa-' + this.value">
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center text-indigo-500">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="add_service_duracion" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Duración (min)</label>
                    <input type="number" id="add_service_duracion" name="duracion_servicio" value="30" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold">
                </div>
                <div>
                    <label for="add_service_precio" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Precio</label>
                    <input type="number" id="add_service_precio" step="0.01" name="precio_servicio" value="0.00" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold">
                </div>
            </div>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-100">Guardar</button>
                <button type="button" onclick="document.getElementById('modalAddServicio').classList.add('hidden')" class="px-6 py-4 bg-slate-100 text-slate-400 rounded-2xl font-bold">Cerrar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: EDIT SERVICE -->
<div id="modalEditServicio" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-6">
    <div class="bg-white rounded-[2.5rem] p-10 max-w-sm w-full shadow-2xl">
        <h4 class="text-xl font-black text-slate-800 mb-6 uppercase tracking-widest text-sm text-indigo-500">Editar Servicio</h4>
        <form action="<?php echo url('/api/configuracion/actions'); ?>" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="edit_service">
            <input type="hidden" name="service_id" id="edit_service_id">
            <div>
                <label for="edit_nombre_servicio" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nombre</label>
                <input type="text" name="nombre_servicio" id="edit_nombre_servicio" required class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold outline-none focus:border-indigo-500">
            </div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label for="edit_icono_servicio" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Icono (FontAwesome)</label>
                    <a href="https://fontawesome.com/v6/search?o=r&m=free" target="_blank" class="text-[9px] font-bold text-indigo-400 hover:underline"><i class="fas fa-external-link-alt text-[8px]"></i> Buscar icono</a>
                </div>
                <div class="relative">
                    <input type="text" name="icono_servicio" id="edit_icono_servicio" 
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold outline-none focus:border-indigo-500 pr-12"
                        oninput="const brands = ['twitter', 'facebook', 'instagram', 'whatsapp', 'tiktok', 'youtube', 'x-twitter']; const prefix = brands.includes(this.value.toLowerCase()) ? 'fab' : 'fas'; this.nextElementSibling.querySelector('i').className = this.value.includes('fa') ? this.value : prefix + ' fa-' + this.value">
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center text-indigo-500">
                        <i class="fas fa-search text-xs"></i>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="edit_duracion_servicio" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Minutos</label>
                    <input type="number" name="duracion_servicio" id="edit_duracion_servicio" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold">
                </div>
                <div>
                    <label for="edit_precio_servicio" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Precio</label>
                    <input type="number" step="0.01" name="precio_servicio" id="edit_precio_servicio" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold">
                </div>
            </div>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-100">Actualizar</button>
                <button type="button" onclick="document.getElementById('modalEditServicio').classList.add('hidden')" class="px-6 py-4 bg-slate-100 text-slate-400 rounded-2xl font-bold">Cerrar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: ADD STAFF -->
<div id="modalAddStaff" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-6">
    <div class="bg-white rounded-[2.5rem] p-10 max-w-sm w-full shadow-2xl">
        <h4 class="text-xl font-black text-slate-800 mb-6 uppercase tracking-widest text-sm text-indigo-500">Nuevo Colaborador</h4>
        <form action="<?php echo url('/api/configuracion/actions'); ?>" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="add_staff">
            <div>
                <label for="add_staff_nombre" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nombre Completo</label>
                <input type="text" id="add_staff_nombre" name="nombre_staff" required class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold outline-none focus:border-indigo-500">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="add_staff_especialidad" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Especialidad</label>
                    <select id="add_staff_especialidad" name="especialidad_staff" required class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold outline-none focus:border-indigo-500">
                        <?php foreach($especialidades as $es): ?>
                            <option value="<?php echo htmlspecialchars($es['nombre']); ?>"><?php echo htmlspecialchars($es['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="add_staff_genero" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Género</label>
                    <select id="add_staff_genero" name="genero" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold">
                        <option value="Mujer">Mujer</option>
                        <option value="Hombre">Hombre</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="add_staff_foto" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">URL Foto</label>
                <input type="url" id="add_staff_foto" name="foto_url" placeholder="https://..." class="w-full px-4 py-3 rounded-xl border border-slate-200">
            </div>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-100">Registrar</button>
                <button type="button" onclick="document.getElementById('modalAddStaff').classList.add('hidden')" class="px-6 py-4 bg-slate-100 text-slate-400 rounded-2xl font-bold">Cerrar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: EDIT STAFF -->
<div id="modalEditStaff" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-6">
    <div class="bg-white rounded-[2.5rem] p-10 max-w-sm w-full shadow-2xl">
        <h4 class="text-xl font-black text-slate-800 mb-6 uppercase tracking-widest text-sm text-indigo-500">Editar Colaborador</h4>
        <form action="<?php echo url('/api/configuracion/actions'); ?>" method="POST" class="space-y-4">
            <input type="hidden" name="action" value="edit_staff">
            <input type="hidden" name="staff_id" id="edit_staff_id">
            <div>
                <label for="edit_staff_nombre" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nombre</label>
                <input type="text" name="nombre_staff" id="edit_staff_nombre" required class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold outline-none focus:border-indigo-500">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="edit_staff_especialidad" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Especialidad</label>
                    <select name="especialidad_staff" id="edit_staff_especialidad" required class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold">
                        <?php foreach($especialidades as $es): ?>
                            <option value="<?php echo htmlspecialchars($es['nombre']); ?>"><?php echo htmlspecialchars($es['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="edit_staff_genero" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Género</label>
                    <select name="genero" id="edit_staff_genero" class="w-full px-4 py-3 rounded-xl border border-slate-200 font-bold">
                        <option value="Mujer">Mujer</option>
                        <option value="Hombre">Hombre</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="edit_staff_foto" class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">URL Foto</label>
                <input type="url" name="foto_url" id="edit_staff_foto" class="w-full px-4 py-3 rounded-xl border border-slate-200">
            </div>
            <div class="flex gap-3 pt-4">
                <button type="submit" class="flex-1 bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-100">Actualizar</button>
                <button type="button" onclick="document.getElementById('modalEditStaff').classList.add('hidden')" class="px-6 py-4 bg-slate-100 text-slate-400 rounded-2xl font-bold">Cerrar</button>
            </div>
        </form>
    </div>
</div>