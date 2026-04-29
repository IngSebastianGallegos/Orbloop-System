<?php
global $brand_config;
include_once __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-4xl mx-auto py-10 px-6">
    <div class="flex flex-col md:flex-row gap-8">

        <!-- Tarjeta Principal del Proyecto -->
        <div class="flex-1">
            <div
                class="bg-white rounded-[3rem] p-10 shadow-xl shadow-slate-200/50 border border-slate-100 space-y-8 relative overflow-hidden h-full">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-indigo-50 rounded-full blur-3xl opacity-50"></div>

                <div class="relative">
                    <div
                        class="w-20 h-20 bg-slate-900 text-white rounded-3xl flex items-center justify-center text-3xl shadow-2xl rotate-3">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <div class="mt-8">
                        <h3 class="text-sm font-black text-indigo-500 uppercase tracking-[0.3em] mb-1">Ecosistema
                            Digital</h3>
                        <h2 class="text-5xl font-black text-slate-900 tracking-tighter">
                            <?php echo $brand_config['project_info']['name'] ?? 'Orbloop'; ?>
                        </h2>
                        <div class="flex items-center gap-3 mt-4">
                            <span
                                class="px-3 py-1 bg-indigo-100 text-indigo-600 rounded-full text-[10px] font-black uppercase tracking-widest">v<?php echo $brand_config['project_info']['version'] ?? '1.0.0'; ?></span>
                            <span
                                class="px-3 py-1 bg-amber-100 text-amber-600 rounded-full text-[10px] font-black uppercase tracking-widest"><?php echo $brand_config['project_info']['status'] ?? 'Stable'; ?></span>
                        </div>
                    </div>

                    <p class="text-slate-500 mt-8 leading-relaxed font-medium">
                        <?php echo $brand_config['project_info']['description'] ?? 'Sistema avanzado para la gestión de citas y lealtad de clientes.'; ?>
                    </p>

                    <div class="pt-10 border-t border-slate-50 mt-10 flex justify-between items-end">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Licencia de
                                Uso</p>
                            <div class="flex items-center gap-3">
                                <i class="fas fa-shield-alt text-emerald-500"></i>
                                <span
                                    class="text-sm font-bold text-slate-700"><?php echo $brand_config['project_info']['license'] ?? 'Professional License'; ?></span>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <a href="<?php echo $brand_config['legal_entities']['project_social']['facebook'] ?? '#'; ?>"
                                target="_blank"
                                class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-indigo-600 hover:text-white transition-all">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="<?php echo $brand_config['legal_entities']['project_social']['instagram'] ?? '#'; ?>"
                                target="_blank"
                                class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-rose-600 hover:text-white transition-all">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Columna de Entidades (Dev & Dist) -->
        <div class="w-full md:w-80 space-y-6">

            <!-- Desarrollador -->
            <div
                class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-2xl shadow-slate-900/20 relative overflow-hidden">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <i class="fas fa-code text-6xl"></i>
                </div>
                <p class="text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em] mb-6">Autoría Médula</p>
                <h4 class="text-2xl font-black tracking-tight mb-2">
                    <?php echo $brand_config['legal_entities']['developer']['name'] ?? 'CodeCraftSW'; ?>
                </h4>
                <p class="text-xs text-slate-400 font-medium mb-8 leading-relaxed">
                    <?php echo $brand_config['legal_entities']['developer']['role'] ?? 'Developer'; ?>
                </p>

                <div class="space-y-4">
                    <a href="<?php echo $brand_config['legal_entities']['developer']['contact']['website'] ?? '#'; ?>"
                        target="_blank"
                        class="flex items-center gap-3 text-xs font-bold hover:text-indigo-400 transition-colors">
                        <i class="fas fa-globe-americas w-4"></i> Website Oficial
                    </a>
                    <a href="mailto:<?php echo $brand_config['legal_entities']['developer']['contact']['email'] ?? 'support@example.com'; ?>"
                        class="flex items-center gap-3 text-xs font-bold hover:text-indigo-400 transition-colors">
                        <i class="fas fa-envelope w-4"></i> Soporte Técnico
                    </a>
                    <div class="flex gap-4 pt-4 border-t border-white/10">
                        <a href="<?php echo $brand_config['legal_entities']['developer']['contact']['social']['facebook'] ?? '#'; ?>"
                            target="_blank" class="hover:text-indigo-400 transition-all"><i
                                class="fab fa-facebook text-lg"></i></a>
                        <a href="<?php echo $brand_config['legal_entities']['developer']['contact']['social']['instagram'] ?? '#'; ?>"
                            target="_blank" class="hover:text-indigo-400 transition-all"><i
                                class="fab fa-instagram text-lg"></i></a>
                    </div>
                </div>
            </div>

            <!-- Distribuidor -->
            <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-xl shadow-slate-200/50">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Distribución &
                    Comercial</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tight mb-2">
                    <?php echo $brand_config['legal_entities']['distributor']['name'] ?? 'ClickTj'; ?>
                </h4>
                <p class="text-xs text-slate-400 font-medium mb-8 leading-relaxed">
                    <?php echo $brand_config['legal_entities']['distributor']['role'] ?? 'Distributor'; ?>
                </p>

                <div class="space-y-4">
                    <a href="<?php echo $brand_config['legal_entities']['distributor']['contact']['website'] ?? '#'; ?>"
                        target="_blank"
                        class="flex items-center gap-3 text-xs font-bold text-slate-600 hover:text-indigo-600 transition-colors">
                        <i class="fas fa-shopping-cart w-4"></i> Ventas & Licencias
                    </a>
                    <div class="flex items-center gap-3 text-xs font-bold text-slate-600">
                        <i class="fas fa-map-marker-alt w-4"></i>
                        <?php echo $brand_config['legal_entities']['distributor']['contact']['location'] ?? 'Location'; ?>
                    </div>
                    <div class="flex gap-4 pt-4 border-t border-slate-50">
                        <a href="<?php echo $brand_config['legal_entities']['distributor']['contact']['social']['facebook'] ?? '#'; ?>"
                            target="_blank" class="text-slate-400 hover:text-indigo-600 transition-all"><i
                                class="fab fa-facebook text-lg"></i></a>
                        <a href="<?php echo $brand_config['legal_entities']['distributor']['contact']['social']['instagram'] ?? '#'; ?>"
                            target="_blank" class="text-slate-400 hover:text-indigo-600 transition-all"><i
                                class="fab fa-instagram text-lg"></i></a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Botón de Soporte Flotante / Acceso Rápido -->
    <div class="mt-12 flex justify-center">
        <div class="bg-indigo-50 border border-indigo-100 rounded-full px-8 py-4 flex items-center gap-6">
            <p class="text-xs font-black text-indigo-600 uppercase tracking-widest">¿Necesitas ayuda personalizada?</p>
            <div class="h-4 w-px bg-indigo-200"></div>
            <a href="https://wa.me/<?php echo $brand_config['legal_entities']['distributor']['contact']['phone'] ?? ''; ?>"
                target="_blank"
                class="text-indigo-600 font-black text-sm flex items-center gap-2 hover:scale-110 transition-transform">
                <i class="fab fa-whatsapp text-lg"></i> Contactar Distribuidor
            </a>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>