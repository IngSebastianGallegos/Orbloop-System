<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Tarjeta de Fidelidad - <?php echo htmlspecialchars($global_config['nombre_negocio'] ?? 'Orbloop'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="<?php echo !empty($global_config['favicon']) ? url($global_config['favicon']) : url('assets/images/icono_orbloop.png'); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: <?php echo $global_config['color_primario'] ?? '#4f46e5'; ?>;
            --secondary-color: <?php echo $global_config['color_secundario'] ?? '#7c3aed'; ?>;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; }
        .card-gradient { background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); }
        .patterns { opacity: 0.1; background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px; }
        .text-primary { color: var(--primary-color); }
        .border-primary { border-color: var(--primary-color); }
        #qrcode img { margin: 0 auto; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar:hover::-webkit-scrollbar-thumb { background-color: #94a3b8; }
    </style>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>const APP_URL = "<?php echo url('/'); ?>";</script>
</head>
<body class="p-6 flex flex-col items-center justify-center min-h-screen">

    <div class="w-full max-w-sm">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-8 px-2">
            <a href="<?php echo url('/'); ?>" class="text-slate-400 hover:text-indigo-600 transition-colors flex items-center gap-1">
                <i class="fas fa-chevron-left text-[10px]"></i> <span class="text-[10px] font-black uppercase tracking-widest">Inicio</span>
            </a>
            <a href="<?php echo url('/logout'); ?>" class="text-slate-400 hover:text-rose-600 transition-colors flex items-center gap-2 group">
                <span class="text-[10px] font-black uppercase tracking-widest group-hover:mr-1 transition-all">Salir</span> 
                <i class="fas fa-sign-out-alt text-xs"></i>
            </a>
        </div>

        <!-- Notifications -->
        <?php if(isset($_GET['msg'])): ?>
            <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl mb-6 text-xs font-bold border border-emerald-100 flex items-center gap-3">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
            <div class="bg-rose-50 text-rose-600 p-4 rounded-2xl mb-6 text-xs font-bold border border-rose-100 flex items-center gap-3">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Loyalty Card -->
        <div class="card-gradient rounded-[2rem] p-8 text-white shadow-2xl relative overflow-hidden mb-10 mx-auto aspect-[1.6/1] flex flex-col justify-between">
            <div class="patterns absolute inset-0"></div>
            
            <div class="relative z-10 flex justify-between items-start">
                <div class="flex items-center gap-3">
                    <?php if(!empty($global_config['logo'])): ?>
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center p-1 shadow-inner overflow-hidden">
                            <img src="<?php echo url($global_config['logo']); ?>" alt="Logo" class="max-h-full object-contain">
                        </div>
                    <?php endif; ?>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-60">Fidelidad</p>
                        <h2 class="text-xl font-bold mt-1 leading-tight"><?php echo htmlspecialchars($global_config['nombre_negocio'] ?? 'CDE Appointments'); ?></h2>
                    </div>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-md">
                    <i class="fas fa-star text-amber-300"></i>
                </div>
            </div>

            <div class="relative z-10 px-2">
                <?php if(($cliente['tipo_tarjeta'] ?? 'puntos') == 'puntos'): ?>
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-[10px] uppercase opacity-60 font-bold tracking-widest leading-none mb-1">Puntos Acumulados</p>
                            <p class="text-5xl font-black tabular-nums tracking-tighter <?php echo ($cliente['puntos_acumulados'] >= 100) ? 'text-amber-300' : ''; ?>"><?php echo $cliente['puntos_acumulados']; ?></p>
                            <?php if($cliente['puntos_acumulados'] >= 100): ?>
                                <p class="text-[9px] font-black uppercase tracking-widest bg-white/20 inline-block px-2 py-0.5 rounded-full mt-1">¡Premio Disponible!</p>
                            <?php endif; ?>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black uppercase tracking-widest opacity-60">ID Cliente</p>
                            <p class="font-mono text-sm">#<?php echo str_pad($cliente['id'], 6, '0', STR_PAD_LEFT); ?></p>
                        </div>
                    </div>
<?php 
// Nota: El umbral de 100 puntos es un ejemplo, se puede hacer configurable.
?>
                <?php else: ?>
                    <!-- MODO SELLOS PERSISTENTE -->
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <p class="text-[10px] uppercase font-black tracking-widest opacity-60">Tarjeta de Sellos (<?php echo $visualBalance; ?>/<?php echo $global_config['max_sellos'] ?? 10; ?>)</p>
                            <p class="text-[10px] font-black tracking-widest opacity-60">#<?php echo str_pad($cliente['id'], 4, '0', STR_PAD_LEFT); ?></p>
                        </div>
                        
                        <?php if($visualBalance >= ($global_config['max_sellos'] ?? 10)): ?>
                            <!-- ESTADO: PREMIO LISTO -->
                            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 text-center border-2 border-white/30 animate-bounce">
                                <i class="fas fa-gift text-4xl mb-2 text-amber-300 drop-shadow-[0_0_15px_rgba(252,211,77,0.8)]"></i>
                                <h3 class="text-xl font-black uppercase tracking-tighter">¡Premio Listo!</h3>
                                <p class="text-[10px] font-medium opacity-80">Muestra este código al encargado para canjear tu recompensa.</p>
                            </div>
                        <?php else: ?>
                            <div class="grid grid-cols-5 gap-3">
                                <?php 
                                $max = $global_config['max_sellos'] ?? 10;
                                $valor_sello = $global_config['valor_sello_puntos'] ?? 100;
                                
                                // CORE MATH: Unificamos Puntos -> Sellos
                                // Ejemplo: 250 puntos acumulados / 100 = 2.5 Sellos (Se redondea a 2 sellos prendidos)
                                $current_sellos = $visualBalance;
                                
                                for($i=1; $i<=$max; $i++): 
                                ?>
                                    <div class="aspect-square rounded-full flex items-center justify-center border-2 <?php echo ($i <= $current_sellos) ? 'bg-white text-indigo-600 border-white' : 'border-white/20 bg-black/10'; ?> transition-all duration-500">
                                        <?php if($i <= $current_sellos): ?>
                                            <i class="fas fa-check text-xs"></i>
                                        <?php else: ?>
                                            <span class="text-[10px] font-bold opacity-30"><?php echo $i; ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Action Button -->
        <div class="mb-8">
            <a href="<?php echo url('/agendar?cliente_id=' . $clientId); ?>" class="w-full bg-white text-indigo-600 border-2 border-indigo-600 rounded-2xl py-5 flex items-center justify-center gap-3 font-black text-lg transition-all hover:bg-indigo-600 hover:text-white shadow-xl shadow-indigo-200">
                <i class="fas fa-calendar-plus"></i>
                Agendar mi Cita
            </a>
        </div>

        <!-- Muestra este código (QR) -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200 mb-8 shadow-sm">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-qrcode"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-800">Muestra este código</p>
                    <p class="text-[10px] text-slate-400">Presenta tu ID al pagar para sumar puntos.</p>
                </div>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl flex justify-center overflow-hidden">
                <div id="qrcode" class="p-2 bg-white rounded-xl shadow-inner"></div>
            </div>
        </div>

        <!-- Mis Citas Section -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200 mb-8 shadow-sm">
            <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-6 flex items-center gap-2">
                <i class="fas fa-clock text-indigo-500"></i> Mis Próximas Citas
            </h3>
            <?php 
            // Carga de citas próximas usando el nuevo método del modelo modular
            $appointmentModel = new \App\Models\AppointmentModel();
            $mis_citas = $appointmentModel->getClientAppointments($clientId);
            
            if($mis_citas):
                foreach($mis_citas as $c):
                    $fecha_fmt = date('d M', strtotime($c['fecha']));
                    $hora_fmt = date('H:i', strtotime($c['hora']));
            ?>
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl mb-3 border border-slate-100 last:mb-0">
                        <div class="flex items-center gap-4">
                            <div class="bg-white px-3 py-2 rounded-xl text-center shadow-sm border border-slate-100">
                                <p class="text-[10px] font-black uppercase text-indigo-600 leading-tight"><?php echo $fecha_fmt; ?></p>
                                <p class="text-xs font-bold text-slate-500 mt-0.5"><?php echo $hora_fmt; ?></p>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs font-black text-slate-800 leading-tight mb-1"><?php echo htmlspecialchars($c['servicio']); ?></p>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[10px] font-black px-2 py-0.5 rounded-full uppercase tracking-widest <?php echo ($c['estado'] == 'Confirmada') ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600'; ?>">
                                        <?php echo $c['estado']; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php if($c['estado'] == 'Pendiente'): ?>
                        <div class="flex gap-2 mt-[-10px] mb-4 px-2">
                            <a href="<?php echo url('/mi_tarjeta?id=' . $clientId . '&confirm_my_cita=' . $c['id']); ?>" class="flex-1 bg-indigo-600 text-white py-3 rounded-xl text-[10px] font-black uppercase tracking-widest text-center shadow-lg shadow-indigo-100 hover:bg-slate-900 transition-all">
                                <i class="fas fa-check-double mr-1"></i> Confirmar Asistencia
                            </a>
                            <a href="<?php echo url('/mi_tarjeta?id=' . $clientId . '&cancel_my_cita=' . $c['id']); ?>" onclick="return confirm('¿De verdad deseas cancelar esta cita?')" class="px-4 bg-white text-rose-500 border border-rose-100 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest text-center hover:bg-rose-50 transition-all">
                                Cancelar
                            </a>
                        </div>
                    <?php endif; ?>
                <?php endforeach; else: ?>
                <p class="text-xs text-slate-400 text-center py-4 font-medium italic">No tienes citas pendientes.</p>
            <?php endif; ?>
        </div>

        <!-- Recompensas Catalog -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200 mt-8 mb-8 shadow-sm">
            <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-6 flex items-center gap-2">
                <i class="fas fa-gift text-indigo-500"></i> Metas y Recompensas
            </h3>
            <?php if(empty($premios_disp)): ?>
                <p class="text-xs text-slate-400 text-center py-4 font-medium italic">Catálogo en construcción.</p>
            <?php else: ?>
                <div class="space-y-3 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar relative">
                    <?php 
                    foreach($premios_disp as $pr):
                        $req = $pr['puntos_requeridos'];
                        $tipo_card = $cliente['tipo_tarjeta'] ?? 'puntos';
                        $tipo_lbl = ($tipo_card == 'sellos') ? 'Sellos' : 'Pts';
                        
                        // CÁLCULO INTELIGENTE DE COSTO
                        // Si el premio es de tipo sellos, su costo real es requerimiento * valor_sello (ej: 2 * 100 = 200)
                        $valor_sello_config = $global_config['valor_sello_puntos'] ?? 100;
                        $costo_real_puntos = ($pr['tipo_premio'] === 'sellos') ? ($req * $valor_sello_config) : $req;
                        $balance_real_puntos = $cliente['puntos_acumulados'];

                        if ($balance_real_puntos >= $costo_real_puntos) {
                            $status_color = "bg-emerald-50 border-emerald-200";
                            $status_text = "<span class='text-emerald-600 font-black text-[10px] uppercase flex items-center gap-1'><i class='fas fa-check-circle'></i> Desbloqueado</span>";
                            $icon_color = "text-emerald-500";
                        } else {
                            // CÁLCULO INTELIGENTE DE LO QUE FALTA
                            $puntos_faltantes = $costo_real_puntos - $balance_real_puntos;

                            if ($tipo_card == 'sellos') {
                                // Si mi tarjeta es de sellos, dime cuántos sellos me faltan
                                $falta = ceil($puntos_faltantes / $valor_sello_config);
                            } else {
                                // Si mi tarjeta es de puntos, dime cuántos puntos me faltan
                                $falta = $puntos_faltantes;
                            }
                            
                            $status_color = "bg-white border-slate-100 opacity-60";
                            $status_text = "<span class='text-slate-400 font-bold text-[10px] uppercase'>Faltan $falta $tipo_lbl</span>";
                            $icon_color = "text-slate-300";
                        }
                    ?>
                    <div class="flex items-center justify-between p-4 rounded-xl border <?php echo $status_color; ?> transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm border border-slate-50 <?php echo $icon_color; ?>">
                                <i class="fas fa-gift text-sm"></i>
                            </div>
                            <div>
                                <p class="text-xs font-black text-slate-800 leading-tight"><?php echo htmlspecialchars($pr['nombre']); ?></p>
                                <p class="text-[10px] font-bold text-slate-400">Requisito: <?php echo $req; ?> <?php echo ($pr['tipo_premio'] === 'sellos' ? 'Sellos' : 'Pts'); ?></p>
                            </div>
                        </div>
                        <div class="text-right pl-2">
                            <?php echo $status_text; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>



        </div>

        <footer class="mt-12 text-center pb-20">
            <?php if(!empty($global_config['direccion'])): ?>
                <div class="mb-4">
                    <p class="text-[10px] uppercase font-black text-slate-400 tracking-widest mb-1">Encuéntranos</p>
                    <p class="text-xs text-slate-500 italic max-w-xs mx-auto"><?php echo htmlspecialchars($global_config['direccion']); ?></p>
                </div>
            <?php endif; ?>

            <div class="flex items-center justify-center gap-4 mb-6">
                <?php if(!empty($global_config['facebook_url'])): ?>
                    <a href="<?php echo $global_config['facebook_url']; ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-indigo-600 shadow-sm border border-slate-100"><i class="fab fa-facebook-f"></i></a>
                <?php endif; ?>
                <?php if(!empty($global_config['instagram_url'])): ?>
                    <a href="<?php echo $global_config['instagram_url']; ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-rose-500 shadow-sm border border-slate-100"><i class="fab fa-instagram"></i></a>
                <?php endif; ?>
                <?php if(!empty($global_config['whatsapp_phone'])): ?>
                    <a href="https://wa.me/<?php echo $global_config['whatsapp_phone']; ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-green-500 shadow-sm border border-slate-100"><i class="fab fa-whatsapp"></i></a>
                <?php endif; ?>
            </div>

            <p class="text-[10px] text-slate-400 font-bold tracking-[0.2em] uppercase">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($global_config['nombre_negocio'] ?? 'Orbloop'); ?>
            </p>
        </footer>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        // Generar QR Real con solo el ID (Privacidad mejorada)
        new QRCode(document.getElementById("qrcode"), {
            text: "<?php echo $cliente['id']; ?>", 
            width: 160,
            height: 160,
            colorDark : "#1e293b",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.H
        });

        function saveToGoogleWallet() {
            // Esto requiere una integración real con Google Cloud Console y el API de Google Wallet.
            // Los pasos técnicos son:
            // 1. Crear un 'Pass Class' en Google Pay & Wallet Console.
            // 2. Generar un JWT firmado con tu clave privada de Service Account.
            // 3. Redirigir a https://pay.google.com/gp/v/save/[JWT]
            
            alert('Configuración de Google Wallet:\n\n1. Regístrate en Google Pay & Wallet Console.\n2. Crea una clase de fidelidad.\n3. Implementa la firma de JWT en el backend.\n\nEsta es una simulación visual premium.');
        }
    </script>
</body>
</html>