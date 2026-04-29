<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aviso de Privacidad Integral - <?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Negocio NO CONFIGURADO]'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="<?php echo url($global_config['favicon'] ?? 'assets/images/favicon.ico'); ?>">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-700 leading-relaxed">

    <div class="max-w-5xl mx-auto px-6 py-12 md:py-20">
        <div class="mb-10 flex justify-between items-center">
            <a href="<?php echo url('/'); ?>" class="text-indigo-600 font-bold hover:text-indigo-800 transition-colors">Volver al Inicio</a>
            <span class="text-xs text-slate-400 font-medium uppercase tracking-widest">Aviso de Privacidad v2.1</span>
        </div>
        
        <div class="bg-white rounded-[2rem] md:rounded-[3rem] p-8 md:p-20 shadow-2xl border border-slate-100">
            <header class="border-b border-slate-100 pb-10 mb-12">
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 mb-6 tracking-tighter leading-tight">Aviso de Privacidad Integral</h1>
                <p class="text-slate-500 max-w-2xl text-lg font-medium">Cumplimiento con LFPDPPP (México), CCPA (EE.UU.) y estándares internacionales de protección de datos.</p>
            </header>
            
            <div class="space-y-12 text-justify">
                <!-- Identidad del Responsable -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm">01</span>
                        Identidad y Domicilio del Responsable
                    </h2>
                    <p>
                        El presente Aviso de Privacidad Integral se emite en cumplimiento con la Ley Federal de Protección de Datos Personales en Posesión de los Particulares (México) y estándares internacionales. <strong><?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Nombre de Negocio NO CONFIGURADO]'; ?></strong> (en lo sucesivo, el "Responsable"), con presencia digital en el dominio <strong><?php echo !empty($global_config['dominio_web']) ? htmlspecialchars($global_config['dominio_web']) : '[Dominio NO CONFIGURADO]'; ?></strong>, es el responsable del tratamiento, uso y protección de sus datos personales, garantizando el derecho a la autodeterminación informativa conforme a la legislación vigente.
                    </p>
                </section>

                <!-- Datos Personales Recabados -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm">02</span>
                        Categorías de Datos Sujetos a Tratamiento
                    </h2>
                    <p class="mb-4">Para la prestación de los servicios de la Plataforma, recabamos las siguientes categorías de datos personales:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-4 shadow-sm text-indigo-500"><i class="fas fa-id-card text-xs"></i></div>
                            <span class="font-bold text-slate-700 text-sm">Datos de Identificación (Nombre completo)</span>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-4 shadow-sm text-indigo-500"><i class="fas fa-phone text-xs"></i></div>
                            <span class="font-bold text-slate-700 text-sm">Datos de Contacto (Teléfono y Email)</span>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-4 shadow-sm text-indigo-500"><i class="fas fa-calendar-alt text-xs"></i></div>
                            <span class="font-bold text-slate-700 text-sm">Datos Demográficos (Fecha de nacimiento)</span>
                        </div>
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-4 shadow-sm text-indigo-500"><i class="fas fa-laptop-code text-xs"></i></div>
                            <span class="font-bold text-slate-700 text-sm">Datos Tecnológicos (IP, Cookies, Rastreo)</span>
                        </div>
                    </div>
                </section>

                <!-- Finalidades del Tratamiento -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm">03</span>
                        Finalidades del Tratamiento
                    </h2>
                    <div class="space-y-6">
                        <div>
                            <h3 class="font-black text-slate-800 text-sm uppercase tracking-widest mb-3 text-indigo-600">Finalidades Primarias (Necesarias):</h3>
                            <ul class="list-disc ml-6 space-y-2 text-slate-600">
                                <li>Gestión, administración y confirmación de citas programadas.</li>
                                <li>Operación del programa de lealtad, asignación de puntos y canje de beneficios.</li>
                                <li>Creación y gestión de cuentas de usuario en la Plataforma.</li>
                                <li>Validación de identidad para seguridad informática.</li>
                                <li>Cumplimiento de obligaciones contractuales derivadas de la modalidad SaaS o implementación individual.</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-sm uppercase tracking-widest mb-3 text-indigo-600">Finalidades Secundarias (Opcionales):</h3>
                            <ul class="list-disc ml-6 space-y-2 text-slate-600">
                                <li>Envío de comunicaciones comerciales, promociones y boletines informativos.</li>
                                <li>Felicitaciones de aniversario y ofertas personalizadas.</li>
                                <li>Análisis estadístico de comportamiento del consumidor.</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <!-- Transferencias y Proveedores -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm">04</span>
                        Transferencia de Datos y Proveedores Externos
                    </h2>
                    <p class="mb-4">
                        Informamos que el Responsable realiza transferencias de datos nacionales e internacionales con proveedores de servicios esenciales para la operación de la Plataforma (Hosting, APIs de mensajería, servicios de analítica). Estos terceros actúan en calidad de "Encargados" y están obligados contractualmente a mantener los mismos estándares de seguridad y confidencialidad descritos en este aviso.
                    </p>
                    <p class="text-sm p-4 bg-amber-50 border border-amber-100 rounded-xl text-amber-800 font-medium italic">
                        Nota sobre Implementación Individual: En implementaciones locales o privadas, el Cliente Contratante es el único Responsable de la transferencia de datos y deberá contar con su propio aviso de privacidad complementario.
                    </p>
                </section>

                <!-- Cookies y Tecnologías de Rastreo -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm">05</span>
                        Uso de Cookies y Tecnologías de Rastreo
                    </h2>
                    <p>
                        La Plataforma vinculada al dominio <strong><?php echo !empty($global_config['dominio_web']) ? htmlspecialchars($global_config['dominio_web']) : '[Dominio NO CONFIGURADO]'; ?></strong> utiliza cookies técnicas y de sesión necesarias para el funcionamiento del sistema, así como tecnologías de rastreo analítico para mejorar la experiencia del usuario. Usted puede deshabilitar el uso de cookies a través de la configuración de su navegador, reconociendo que esto podría limitar ciertas funcionalidades del servicio.
                    </p>
                </section>

                <!-- Derechos ARCO -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm">06</span>
                        Ejercicio de Derechos ARCO y Revocación
                    </h2>
                    <p class="mb-4 text-justify">
                        Usted tiene el derecho constitucional de Acceso, Rectificación, Cancelación y Oposición (Derechos ARCO). Para que su solicitud sea procesada, deberá enviarla al correo <strong><?php echo htmlspecialchars(($global_config['acepta_correos'] == 1) ? (!empty($global_config['email_principal']) ? $global_config['email_principal'] : '[CORREO NO CONFIGURADO]') : (!empty($global_config['email_contacto']) ? $global_config['email_contacto'] : '[CORREO DE CONTACTO NO CONFIGURADO]')); ?></strong> incluyendo:
                    </p>
                    <ul class="list-disc ml-6 mb-6 text-sm text-slate-600 space-y-1">
                        <li>Nombre del titular y documento que acredite su identidad (INE, Pasaporte).</li>
                        <li>Descripción clara de los datos sobre los que busca ejercer el derecho.</li>
                        <li>Cualquier otro elemento que facilite la localización de los datos.</li>
                    </ul>
                    <div class="p-6 bg-indigo-50 border border-indigo-100 rounded-3xl mb-6">
                        <p class="text-xs font-bold text-indigo-900 uppercase mb-2">Plazos de Respuesta:</p>
                        <p class="text-sm text-indigo-800">
                            El Responsable comunicará al titular, en un plazo máximo de <strong>veinte (20) días hábiles</strong>, contados desde la fecha en que se recibió la solicitud, la determinación adoptada. Si resulta procedente, se hará efectiva dentro de los quince (15) días hábiles siguientes a la fecha en que se comunica la respuesta.
                        </p>
                    </div>
                </section>

                <!-- Seguridad y Retención -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm">07</span>
                        Seguridad, Retención y Brechas de Datos
                    </h2>
                    <p class="mb-4 text-justify">
                        Implementamos protocolos de cifrado SSL/TLS para el tránsito de datos y almacenamiento seguro en servidores con acceso restringido. No obstante, en caso de ocurrir una vulneración de seguridad que afecte de forma significativa sus derechos patrimoniales o morales, el Responsable le notificará de forma inmediata a través del correo electrónico registrado para que pueda tomar las medidas preventivas necesarias.
                    </p>
                    <p class="text-justify font-medium text-slate-800 text-sm">
                        Los datos se conservarán durante un periodo de 5 años posteriores a la última interacción, tras lo cual serán bloqueados y posteriormente suprimidos de forma definitiva.
                    </p>
                </section>

                <!-- Menores de Edad -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm">08</span>
                        Tratamiento de Datos de Menores
                    </h2>
                    <p>
                        La Plataforma no está dirigida intencionalmente a menores de edad sin el consentimiento de sus padres o tutores. En caso de recabar datos de menores, se hará bajo el consentimiento expreso del tutor legal y con medidas de seguridad reforzadas.
                    </p>
                </section>

                <!-- Cambios al Aviso -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm">09</span>
                        Modificaciones al Aviso de Privacidad
                    </h2>
                    <p>
                        El Responsable se reserva el derecho de efectuar en cualquier momento modificaciones o actualizaciones al presente Aviso de Privacidad, para la atención de novedades legislativas o políticas internas. Estas modificaciones estarán disponibles al público a través de la sección "Aviso de Privacidad" en la Plataforma.
                    </p>
                </section>

                <!-- Deslinde de Responsabilidad -->
                <section class="bg-slate-50 p-8 rounded-3xl border border-slate-100 mt-12">
                    <h2 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2"></i> Aviso de Deslinde Tecnológico
                    </h2>
                    <p class="text-[11px] text-slate-500 leading-relaxed text-justify italic">
                        <strong>Aviso de Deslinde Tecnológico y Exención de Responsabilidad Solidaria:</strong> La presente infraestructura digital es provista por <strong>CodeCraftSW</strong> y <strong>ClickTj</strong> en su calidad exclusiva de proveedores de servicios tecnológicos y de licenciamiento de software. Se hace constar que los prestadores de la plataforma actúan estrictamente como facilitadores de la herramienta técnica, careciendo de toda injerencia, control, acceso o responsabilidad sobre la licitud, veracidad o integridad de los datos personales, acuerdos o transacciones celebradas entre el usuario titular y sus clientes finales. En consecuencia, se exonera de toda responsabilidad civil, penal, administrativa o mercantil a los desarrolladores, distribuidores y comercializadores del software por cualquier uso indebido, omisión legal o incumplimiento normativo en que pudiera incurrir el titular de este dominio, quien asume la plena y absoluta responsabilidad como único Responsable del Tratamiento de los Datos ante las autoridades competentes.
                    </p>
                </section>

                <section class="pt-10 border-t border-slate-100 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] mb-2">Canal Legal:</p>
                            <p class="text-xs text-slate-600 font-bold"><?php echo !empty($global_config['email_legal']) ? htmlspecialchars($global_config['email_legal']) : '[NO CONFIGURADO]'; ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] mb-2">Canal Información:</p>
                            <p class="text-xs text-slate-600 font-bold"><?php echo !empty($global_config['email_info']) ? htmlspecialchars($global_config['email_info']) : '[NO CONFIGURADO]'; ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] mb-2">Canal Soporte / Contacto:</p>
                            <p class="text-xs text-slate-600 font-bold"><?php echo !empty($global_config['email_contacto']) ? htmlspecialchars($global_config['email_contacto']) : '[NO CONFIGURADO]'; ?></p>
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 pt-6 border-t border-slate-50">
                        <div>
                            <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] mb-1">Última actualización:</p>
                            <p class="text-slate-600 font-bold"><?php echo date('d \d\e F, Y'); ?></p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 italic max-w-sm">Al registrarse y hacer uso de la plataforma, el Titular consiente tácitamente el tratamiento de sus datos personales bajo los términos aquí expuestos.</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

</body>
</html>
