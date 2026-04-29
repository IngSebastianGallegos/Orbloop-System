<?php

namespace App\Helpers;

/**
 * Clase de utilidad para el manejo y normalización de teléfonos.
 */
class PhoneHelper {
    /**
     * Sanitiza un número de teléfono eliminando caracteres no numéricos.
     * 
     * @param string $phone
     * @return string Solo dígitos.
     */
    public static function sanitize($phone) {
        if (!$phone) return '';
        // Eliminar todo lo que no sea número
        return preg_replace('/[^0-9]/', '', $phone);
    }

    /**
     * Formatea un número de 10 dígitos a (XXX) XXX-XXXX
     * 
     * @param string $phone
     * @return string
     */
    public static function format($phone) {
        $phone = self::sanitize($phone);
        if (strlen($phone) === 10) {
            return "(" . substr($phone, 0, 3) . ") " . substr($phone, 3, 3) . "-" . substr($phone, 6);
        }
        return $phone;
    }
}
