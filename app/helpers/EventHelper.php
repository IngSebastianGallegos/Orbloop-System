<?php
// app/helpers/EventHelper.php

namespace App\Helpers;

class EventHelper {
    /**
     * Mapa maestro de estilos para eventos y notificaciones de Orbloop.
     * Centraliza iconos, colores y etiquetas para todo el sistema.
     */
    private static $config = [
        // Notificaciones & Citas
        'cita'           => ['icon' => 'fa-calendar-plus',  'color' => 'text-blue-600',    'bg' => 'bg-blue-50',    'label' => 'Cita'],
        'completada'     => ['icon' => 'fa-check-double',   'color' => 'text-indigo-600',  'bg' => 'bg-indigo-50',  'label' => 'Servicio'],
        'cita_completada' => ['icon' => 'fa-check-double',   'color' => 'text-indigo-600',  'bg' => 'bg-indigo-50',  'label' => 'Finalizado'],
        'cancelacion'    => ['icon' => 'fa-calendar-times', 'color' => 'text-rose-600',    'bg' => 'bg-rose-50',    'label' => 'Cancelación'],
        'cita_cancelada' => ['icon' => 'fa-times-circle',   'color' => 'text-rose-600',    'bg' => 'bg-rose-50',    'label' => 'Cancelado'],
        
        // Clientes
        'cliente'        => ['icon' => 'fa-user-plus',      'color' => 'text-emerald-600', 'bg' => 'bg-emerald-50', 'label' => 'Cliente'],
        
        // Lealtad & Canjes
        'canje'          => ['icon' => 'fa-gift',           'color' => 'text-amber-600',   'bg' => 'bg-amber-50',   'label' => 'Canje'],
        
        // Otros
        'status_change'  => ['icon' => 'fa-sync-alt',       'color' => 'text-slate-500',   'bg' => 'bg-slate-50',   'label' => 'Estado'],
        'default'        => ['icon' => 'fa-info-circle',    'color' => 'text-slate-400',   'bg' => 'bg-slate-50',   'label' => 'Info']
    ];

    /**
     * Obtiene la configuración visual de un evento.
     * @param string $type Tipo de evento o notificación
     * @return array
     */
    public static function getStyle($type) {
        return self::$config[$type] ?? self::$config['default'];
    }

    /**
     * Renderiza un badge HTML basado en el tipo de evento.
     */
    public static function renderBadge($type) {
        $conf = self::getStyle($type);
        return "<span class='text-[8px] font-black uppercase px-1.5 py-0.5 rounded {$conf['bg']} {$conf['color']}'>{$conf['label']}</span>";
    }
}
