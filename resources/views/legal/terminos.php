<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Términos y Condiciones Legales - <?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Negocio NO CONFIGURADO]'; ?></title>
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
            <span class="text-xs text-slate-400 font-medium uppercase tracking-widest">Documento Legal Ref: ORB-TC-2024</span>
        </div>
        
        <div class="bg-white rounded-[2rem] md:rounded-[3rem] p-8 md:p-20 shadow-2xl border border-slate-100">
            <header class="border-b border-slate-100 pb-10 mb-12">
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 mb-6 tracking-tighter leading-tight">Términos y Condiciones de Uso del Software y Plataforma Digital</h1>
                <p class="text-slate-500 max-w-2xl text-lg font-medium">Contrato de adhesión regulador del acceso, licenciamiento y prestación de servicios digitales.</p>
            </header>
            
            <div class="space-y-12">
                <!-- Preámbulo -->
                <section>
                    <p class="text-justify font-medium leading-relaxed">
                        El presente documento (en lo sucesivo, el "Contrato") establece los términos y condiciones legales vinculantes que rigen el uso de la infraestructura tecnológica, software y servicios (la "Plataforma") proporcionados por <strong><?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Nombre de Negocio NO CONFIGURADO]'; ?></strong> a través del dominio <strong><?php echo !empty($global_config['dominio_web']) ? htmlspecialchars($global_config['dominio_web']) : '[Dominio NO CONFIGURADO]'; ?></strong> y subdominios vinculados. Al acceder, registrarse o utilizar cualquier componente de la Plataforma, usted (en lo sucesivo, el "Usuario" o el "Cliente") reconoce haber leído, comprendido y aceptado en su totalidad las cláusulas aquí expuestas.
                    </p>
                </section>

                <!-- Definiciones -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm"><i class="fas fa-book text-[10px]"></i></span>
                        Definiciones Contractuales
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-50 p-8 rounded-3xl border border-slate-100">
                        <div>
                            <h3 class="font-bold text-slate-800 mb-2">Plataforma:</h3>
                            <p class="text-sm text-slate-600">Conjunto de activos digitales, código fuente, interfaces y bases de datos que componen el sistema de gestión de citas y lealtad.</p>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800 mb-2">Cliente Contratante:</h3>
                            <p class="text-sm text-slate-600">Persona física o moral que adquiere el licenciamiento para la implementación individual o acceso SaaS.</p>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800 mb-2">Usuario Final:</h3>
                            <p class="text-sm text-slate-600">Persona física que interactúa con la plataforma para agendar citas o consultar programas de fidelidad.</p>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-800 mb-2">SaaS:</h3>
                            <p class="text-sm text-slate-600">Modalidad de Software como Servicio prestado a través de infraestructura en la nube.</p>
                        </div>
                    </div>
                </section>

                <!-- Naturaleza del Servicio y Modalidades -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm"><i class="fas fa-laptop text-[10px]"></i></span>
                        Naturaleza del Servicio y Modalidades
                    </h2>
                    <p class="mb-6 text-justify">La Plataforma opera bajo dos esquemas de implementación técnica, cada uno con implicaciones legales diferenciadas:</p>
                    <div class="space-y-4">
                        <div class="p-6 border-l-4 border-indigo-500 bg-indigo-50/30 rounded-r-2xl">
                            <h4 class="font-bold text-indigo-900 mb-2">A) Implementación Individual (Local/Privada)</h4>
                            <p class="text-sm text-indigo-800/80">En esta modalidad, el Cliente aloja la Plataforma en infraestructura propia. El Cliente es el único responsable de la seguridad del servidor, respaldos de información, mantenimiento técnico y cumplimiento normativo ante sus Usuarios Finales. <?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Nombre de Negocio NO CONFIGURADO]'; ?> actúa únicamente como licenciante del software "as-is".</p>
                        </div>
                        <div class="p-6 border-l-4 border-emerald-500 bg-emerald-50/30 rounded-r-2xl">
                            <h4 class="font-bold text-emerald-900 mb-2">B) Modalidad SaaS (Multiusuario en la Nube)</h4>
                            <p class="text-sm text-emerald-800/80">El servicio es prestado desde los servidores de <?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Nombre de Negocio NO CONFIGURADO]'; ?> vinculados al dominio oficial <strong><?php echo !empty($global_config['dominio_web']) ? htmlspecialchars($global_config['dominio_web']) : '[Dominio NO CONFIGURADO]'; ?></strong>. La responsabilidad de la infraestructura recae en el proveedor, limitándose a los niveles de servicio y disponibilidad establecidos en las cláusulas de responsabilidad.</p>
                        </div>
                    </div>
                </section>

                <!-- Licenciamiento y Propiedad Intelectual -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm"><i class="fas fa-copyright text-[10px]"></i></span>
                        Propiedad Intelectual y Licenciamiento
                    </h2>
                    <p class="text-justify">
                        La Plataforma, incluyendo de manera enunciativa más no limitativa: código fuente, algoritmos, diseños, marcas, logotipos y arquitectura, es propiedad exclusiva de <strong><?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Nombre de Negocio NO CONFIGURADO]'; ?></strong> y/o sus licenciantes originales. 
                        <strong>No se otorga transferencia alguna de propiedad intelectual</strong>. El uso de la Plataforma constituye la concesión de una licencia de uso personal, revocable, no exclusiva y no transferible, limitada estrictamente a la gestión operativa del negocio. Queda prohibida la ingeniería inversa, descompilación o redistribución del software.
                    </p>
                </section>

                <!-- Limitación de Responsabilidad -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm"><i class="fas fa-shield-alt text-[10px]"></i></span>
                        Exclusión de Garantías y Limitación de Responsabilidad
                    </h2>
                    <div class="bg-rose-50 border border-rose-100 p-8 rounded-3xl text-rose-900">
                        <p class="font-bold mb-4 uppercase text-xs tracking-widest">Cláusula de Exención Crítica:</p>
                        <p class="text-sm text-justify leading-relaxed">
                            LA PLATAFORMA SE PROPORCIONA "TAL CUAL" (AS-IS) Y "SEGÚN DISPONIBILIDAD" (AS-AVAILABLE). <strong><?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Nombre de Negocio NO CONFIGURADO]'; ?></strong> NO OTORGA GARANTÍAS DE NINGÚN TIPO, YA SEAN EXPRESAS O IMPLÍCITAS, SOBRE LA COMERCIALIZACIÓN O APTITUD PARA UN PROPÓSITO PARTICULAR.
                            <br><br>
                            BAJO NINGUNA CIRCUNSTANCIA EL PROVEEDOR SERÁ RESPONSABLE POR:
                        </p>
                        <ul class="list-disc ml-6 mt-4 text-xs space-y-2 font-medium">
                            <li>Pérdida de datos, corrupción de bases de datos o fallos en el almacenamiento.</li>
                            <li>Interrupciones del servicio, caídas de servidor o fallas técnicas ajenas o propias.</li>
                            <li>Uso indebido de la plataforma por parte del Cliente o de terceros.</li>
                            <li>Errores en el cálculo de puntos, citas o cualquier lógica de negocio.</li>
                            <li>Daños indirectos, incidentales, punitivos o consecuentes derivados del uso del sistema.</li>
                        </ul>
                    </div>
                </section>

                <!-- Programa de Lealtad y Puntos -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm"><i class="fas fa-star text-[10px]"></i></span>
                        Programa de Lealtad y Fidelización
                    </h2>
                    <p class="text-justify">
                        El sistema de puntos y recompensas es una herramienta de gestión discrecional. <strong><?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Nombre de Negocio NO CONFIGURADO]'; ?></strong> se reserva el derecho de modificar, suspender o eliminar puntos, niveles o beneficios en cualquier momento, sin previo aviso y sin que esto genere derecho a compensación económica alguna a favor del Usuario Final. Los puntos no poseen valor monetario fuera de la Plataforma.
                    </p>
                </section>

                <!-- Usos Prohibidos -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm"><i class="fas fa-ban text-[10px]"></i></span>
                        Usos Prohibidos y Conducta del Usuario
                    </h2>
                    <p class="mb-4 text-justify">El Usuario se compromete a utilizar la Plataforma de manera lícita. Queda estrictamente prohibido:</p>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-slate-600">
                        <li class="flex items-start gap-2 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <i class="fas fa-times-circle text-rose-500 mt-1"></i>
                            <span>Intentar vulnerar la seguridad, realizar escaneos de puertos o ataques de denegación de servicio.</span>
                        </li>
                        <li class="flex items-start gap-2 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <i class="fas fa-times-circle text-rose-500 mt-1"></i>
                            <span>Utilizar la Plataforma para el envío de SPAM o comunicaciones no solicitadas masivas.</span>
                        </li>
                        <li class="flex items-start gap-2 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <i class="fas fa-times-circle text-rose-500 mt-1"></i>
                            <span>Suplantar la identidad de otros usuarios o del personal administrativo del negocio.</span>
                        </li>
                        <li class="flex items-start gap-2 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <i class="fas fa-times-circle text-rose-500 mt-1"></i>
                            <span>Extraer datos de forma automatizada (scraping) sin autorización previa por escrito.</span>
                        </li>
                    </ul>
                </section>

                <!-- Suspensión y Rescisión -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm"><i class="fas fa-user-slash text-[10px]"></i></span>
                        Vigencia, Suspensión y Rescisión
                    </h2>
                    <p class="text-justify mb-4">
                        Este Contrato tiene una vigencia indefinida mientras el Usuario mantenga su cuenta activa o utilice los servicios. <strong><?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Nombre de Negocio NO CONFIGURADO]'; ?></strong> se reserva el derecho unilateral de suspender temporalmente o rescindir de forma definitiva el acceso a la Plataforma, sin responsabilidad alguna, en caso de detectar violaciones a estos términos, conductas fraudulentas o impago en la modalidad SaaS.
                    </p>
                    <p class="text-justify text-sm text-slate-500 bg-slate-100 p-4 rounded-2xl italic">
                        En caso de rescisión por incumplimiento, el Usuario no tendrá derecho al reembolso de puntos, beneficios o saldos pendientes en el programa de lealtad.
                    </p>
                </section>

                <!-- Fuerza Mayor -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm"><i class="fas fa-cloud-showers-heavy text-[10px]"></i></span>
                        Caso Fortuito y Fuerza Mayor
                    </h2>
                    <p class="text-justify">
                        Ninguna de las partes será responsable por el incumplimiento o demora en sus obligaciones derivado de eventos de fuerza mayor o caso fortuito, incluyendo de manera enunciativa: desastres naturales, fallos generales en la infraestructura de Internet, ataques cibernéticos de escala masiva, pandemias, huelgas o actos gubernamentales. En tales casos, las obligaciones quedarán suspendidas durante el tiempo que dure el impedimento.
                    </p>
                </section>

                <!-- Indemnización y Disputas -->
                <section>
                    <h2 class="text-2xl font-black text-slate-900 mb-6 flex items-center">
                        <span class="bg-indigo-600 text-white w-8 h-8 rounded-lg flex items-center justify-center mr-3 text-sm"><i class="fas fa-balance-scale text-[10px]"></i></span>
                        Jurisdicción y Resolución de Disputas
                    </h2>
                    <p class="text-justify mb-4">
                        El Usuario se obliga a indemnizar y sacar en paz y a salvo a <strong><?php echo !empty($global_config['nombre_negocio']) ? htmlspecialchars($global_config['nombre_negocio']) : '[Nombre de Negocio NO CONFIGURADO]'; ?></strong> frente a cualquier reclamo, demanda o acción legal interpuesta por terceros derivada del uso indebido de la Plataforma por parte del Usuario o Cliente.
                    </p>
                    <p class="text-justify italic text-sm text-slate-500">
                        Para la interpretación y cumplimiento de este Contrato, las partes se someten expresamente a la jurisdicción de los tribunales competentes en la Ciudad de México, México, y/o según aplique por la naturaleza de la transacción, a las leyes del Estado de California o Delaware en los Estados Unidos de América, renunciando a cualquier otro fuero que pudiera corresponderles por razón de sus domicilios presentes o futuros.
                    </p>
                </section>

                <!-- Deslinde de Responsabilidad Tecnológica -->
                <section class="bg-slate-50 p-8 rounded-3xl border border-slate-100">
                    <h2 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Aviso de Autonomía y Deslinde Tecnológico</h2>
                    <p class="text-[10px] text-slate-500 leading-relaxed text-justify italic">
                        La infraestructura de software denominada <strong>Orbloop</strong> es una obra intelectual provista por <strong>CodeCraftSW</strong> y comercializada/distribuida por <strong>ClickTj</strong> bajo la modalidad de licencia de uso técnico. Se establece de manera imperativa que el uso de esta plataforma no constituye, bajo ningún concepto, una asociación, sociedad, representación o vínculo de responsabilidad solidaria entre el titular del dominio y los proveedores tecnológicos. <strong>CodeCraftSW</strong> y <strong>ClickTj</strong> se deslindan formalmente de toda responsabilidad relacionada con la naturaleza de los servicios prestados, el cumplimiento de obligaciones fiscales, penales o mercantiles, y la licitud de las operaciones ejecutadas a través de esta herramienta, cuya gestión y cumplimiento normativo recaen exclusivamente sobre el usuario final.
                    </p>
                </section>

                <!-- Finalización y Contacto -->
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
                            <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] mb-1">Actualizado el:</p>
                            <p class="text-slate-600 font-bold"><?php echo date('d \d\e F, Y'); ?></p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

</body>
</html>
