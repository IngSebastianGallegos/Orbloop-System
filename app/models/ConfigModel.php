<?php
// src/Models/ConfigModel.php

namespace App\Models;

use PDO;
use Exception;

class ConfigModel extends BaseModel {
    
    /**
     * Obtiene la configuración global del sistema (ID 1).
     */
    public function getSettings() {
        return $this->query("SELECT * FROM configuracion WHERE id = 1")->fetch();
    }

    /**
     * Obtiene el catálogo completo de recompensas.
     */
    public function getPrizes() {
        return $this->query("SELECT * FROM premios ORDER BY puntos_requeridos ASC")->fetchAll();
    }

    /**
     * Aliado de los catálogos para UI (Nombres en español para compatibilidad)
     */
    public function getPremios() { return $this->getPrizes(); }

    /**
     * Obtiene todos los servicios registrados.
     */
    public function getServicios() {
        return $this->query("SELECT * FROM servicios ORDER BY nombre ASC")->fetchAll();
    }

    /**
     * Obtiene todos los colaboradores.
     */
    public function getColaboradores() {
        return $this->query("SELECT * FROM colaboradores ORDER BY nombre ASC")->fetchAll();
    }

    /**
     * Obtiene el catálogo de especialidades.
     */
    public function getEspecialidades() {
        return $this->query("SELECT * FROM especialidades ORDER BY nombre ASC")->fetchAll();
    }

    public function addService($data) {
        return $this->query("INSERT INTO servicios (nombre, icono, precio, duracion) VALUES (?, ?, ?, ?)", [
            $data['nombre_servicio'], $data['icono_servicio'] ?? null, $data['precio_servicio'], $data['duracion_servicio']
        ]);
    }

    public function updateService($data) {
        return $this->query("UPDATE servicios SET nombre = ?, icono = ?, precio = ?, duracion = ? WHERE id = ?", [
            $data['nombre_servicio'], $data['icono_servicio'] ?? null, $data['precio_servicio'], $data['duracion_servicio'], $data['service_id']
        ]);
    }

    public function deleteService($id) {
        return $this->query("DELETE FROM servicios WHERE id = ?", [$id]);
    }

    public function addStaff($data) {
        return $this->query("INSERT INTO colaboradores (nombre, especialidad, foto_url, genero) VALUES (?, ?, ?, ?)", [
            $data['nombre_staff'], $data['especialidad_staff'], $data['foto_url'], $data['genero']
        ]);
    }

    public function updateStaff($data) {
        return $this->query("UPDATE colaboradores SET nombre = ?, especialidad = ?, foto_url = ?, genero = ? WHERE id = ?", [
            $data['nombre_staff'], $data['especialidad_staff'], $data['foto_url'], $data['genero'], $data['staff_id']
        ]);
    }

    public function deleteStaff($id) {
        return $this->query("DELETE FROM colaboradores WHERE id = ?", [$id]);
    }

    public function addSpecialty($name) {
        return $this->query("INSERT INTO especialidades (nombre) VALUES (?)", [$name]);
    }

    public function deleteSpecialty($id) {
        return $this->query("DELETE FROM especialidades WHERE id = ?", [$id]);
    }

    public function addPrize($data) {
        return $this->query("INSERT INTO premios (nombre, puntos_requeridos, tipo_premio) VALUES (?, ?, ?)", [
            $data['nombre_premio'], $data['puntos_premio'], $data['tipo_premio'] ?? 'puntos'
        ]);
    }

    public function deletePrize($id) {
        return $this->query("DELETE FROM premios WHERE id = ?", [$id]);
    }

    /**
     * Realiza un guardado atómico de la configuración general.
     */
    public function updateGeneralConfig($data) {
        $sql = "UPDATE configuracion SET 
                nombre_negocio = ?, logo = ?, favicon = ?, icono = ?,
                direccion = ?, whatsapp_phone = ?, facebook_url = ?, instagram_url = ?,
                dominio_web = ?, email_info = ?, email_legal = ?, email_contacto = ?,
                moneda = ?, timezone = ?, format_time = ?, format_date = ?,
                modo_lealtad = ?, puntos_por_cita = ?, puntos_propaganda = ?, 
                max_sellos = ?, valor_sello_puntos = ?,
                hora_inicio = ?, hora_fin = ?, almuerzo_inicio = ?, almuerzo_fin = ?, 
            dias_laborales = ?, limite_cancelacion_horas = ?, unidad_cancelacion = ?, 
            intervalo_citas = ?, app_env = ?
            WHERE id = 1";
    
    $params = [
        $data['nombre_negocio'], 
        $data['logo'] ?? $data['logo_url'] ?? null, 
        $data['favicon'] ?? null, 
        $data['icono'] ?? null,
        $data['direccion'],
        $data['whatsapp_phone'], $data['facebook_url'], $data['instagram_url'],
        $data['dominio_web'] ?? null, $data['email_info'] ?? null, $data['email_legal'] ?? null,
        $data['email_contacto'] ?? null,
        $data['moneda'], $data['timezone'], $data['format_time'], $data['format_date'],
        $data['modo_lealtad'], $data['puntos_por_cita'], $data['puntos_propaganda'],
        $data['max_sellos'], $data['valor_sello_puntos'],
        $data['hora_inicio'], $data['hora_fin'], $data['almuerzo_inicio'], $data['almuerzo_fin'],
        implode(',', $data['dias_laborales'] ?? []), $data['limite_cancelacion_horas'], $data['unidad_cancelacion'],
        $data['intervalo_citas'] ?? 30,
        $data['app_env'] ?? 'production'
    ];

        return $this->query($sql, $params);
    }
}
