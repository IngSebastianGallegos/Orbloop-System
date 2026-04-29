<?php
// src/Models/ClientModel.php

namespace App\Models;

use PDO;
use Exception;
use App\Helpers\PhoneHelper;

class ClientModel extends BaseModel
{
    // Validation helpers
    /**
     * Valida el nombre del cliente.
     * @param string|null $name
     * @return string
     * @throws Exception
     */
    private function validateName(?string $name): string
    {
        $name = trim($name ?? '');
        if (strlen($name) < 2 || strlen($name) > 100) {
            throw new Exception('El nombre debe tener entre 2 y 100 caracteres.');
        }
        if (!preg_match('/^[\p{L} .\'-]+$/u', $name)) {
            throw new Exception('El nombre contiene caracteres no permitidos.');
        }
        return $this->sanitize($name);
    }

    /**
     * Valida el correo electrónico del cliente.
     * @param string|null $email
     * @return string
     * @throws Exception
     */
    private function validateEmail(?string $email): string
    {
        $email = trim($email ?? '');
        if (empty($email)) {
             throw new Exception('El correo electrónico es obligatorio.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('El correo electrónico no tiene un formato válido.');
        }
        return $this->sanitize($email);
    }

    /**
     * Valida la fecha de nacimiento (formato Y-m-d y no futura).
     * @param string|null $date
     * @return string|null
     * @throws Exception
     */
    private function validateDate(?string $date)
    {
        if ($date === null || $date === '') {
            return null;
        }
        $d = \DateTime::createFromFormat('Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date) {
            throw new Exception('La fecha no tiene un formato válido (AAAA-MM-DD).');
        }
        
        // No permitir fechas futuras para nacimiento
        if ($d > new \DateTime()) {
            throw new Exception('La fecha de nacimiento no puede ser en el futuro.');
        }

        // Validar rango razonable (ej. no más de 120 años)
        $diff = (new \DateTime())->diff($d);
        if ($diff->y > 120) {
            throw new Exception('La fecha de nacimiento no es razonable.');
        }

        return $date;
    }

    /**
     * Obtiene todos los clientes o filtra por búsqueda (nombre, teléfono o ID).
     * @param string|null $search
     * @return array
     */
    public function getAll($search = null)
    {
        if ($search) {
            $sql = "SELECT * FROM clientes WHERE nombre LIKE :s1 OR telefono LIKE :s2 OR id = :id_search ORDER BY nombre ASC";
            $stmt = $this->pdo->prepare($sql);
            $searchPattern = "%$search%";
            $stmt->bindValue(':s1', $searchPattern, PDO::PARAM_STR);
            $stmt->bindValue(':s2', $searchPattern, PDO::PARAM_STR);
            $stmt->bindValue(':id_search', is_numeric($search) ? (int)$search : 0, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        }

        return $this->query("SELECT * FROM clientes ORDER BY nombre ASC")->fetchAll();
    }

    /**
     * Obtiene un cliente estrictamente por su ID.
     */
    public function findById($id)
    {
        $sql = "SELECT * FROM clientes WHERE id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Obtiene un cliente estrictamente por su teléfono (sanitizado).
     */
    public function findByPhone($phone)
    {
        $cleanPhone = \App\Helpers\PhoneHelper::sanitize($phone);
        $sql = "SELECT * FROM clientes WHERE telefono = :tel LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':tel', $cleanPhone, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Obtiene un cliente por ID o teléfono (Búsqueda exacta de 2 campos).
     */
    public function findByIdOrPhone($query)
    {
        $res = $this->findById($query);
        if ($res) return $res;
        return $this->findByPhone($query);
    }

    /**
     * Identifica un cliente de forma robusta por ID, Teléfono o Nombre.
     * Ideal para el buscador del Dashboard (donde queremos ser "inteligentes").
     * 
     * @param string $query
     * @return array|null
     */
    public function identifyClient($query)
    {
        $query = trim($query);
        if (empty($query)) return null;

        // 1. Intentar ID Exacto
        if (is_numeric($query) && strlen($query) < 7) {
            $res = $this->findById($query);
            if ($res) return $res;
        }

        // 2. Intentar Teléfono Exacto o Parcial
        $res = $this->findByPhone($query);
        if ($res) return $res;

        // 3. Caso: Búsqueda borrosa por Nombre (Aproximado)
        $sql = "SELECT * FROM clientes WHERE nombre LIKE :nombre ORDER BY ultima_visita DESC LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nombre', "%$query%", PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Obtiene la próxima cita pendiente de un cliente.
     */
    public function getNextAppointment($clientId)
    {
        $sql = "SELECT id, fecha, hora, servicio FROM citas 
                WHERE cliente_id = ? AND estado NOT IN ('Cancelada', 'Completada') 
                AND (fecha > CURDATE() OR (fecha = CURDATE() AND hora >= CURTIME()))
                ORDER BY fecha ASC, hora ASC LIMIT 1";
        return $this->query($sql, [$clientId])->fetch();
    }

    /**
     * Obtiene premios canjeables según balance real.
     */
    public function getRedeemablePrizes($score, $type, $stampValue = 100)
    {
        if ($type === 'sellos') {
            // Lógica de sellos: puntos_requeridos (en unidades de sellos) * stampValue (valor de cada sello)
            $sql = "SELECT id, nombre, puntos_requeridos 
                    FROM premios 
                    WHERE tipo_premio = 'sellos' 
                    AND (puntos_requeridos * ?) <= ?
                    ORDER BY puntos_requeridos ASC";
            $params = [$stampValue, $score];
        } else {
            // Lógica de puntos: puntos_requeridos <= balance de puntos
            $sql = "SELECT id, nombre, puntos_requeridos 
                    FROM premios 
                    WHERE tipo_premio = 'puntos' 
                    AND puntos_requeridos <= ?
                    ORDER BY puntos_requeridos ASC";
            $params = [$score];
        }

        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Registra un nuevo cliente en el sistema.
     * @param array $data Datos del cliente (nombre, lada, telefono, email, fecha_nacimiento, publicidad).
     * @param array $config Configuración global para determinar bonos de lealtad.
     * @return array ['success' => bool, 'id' => int|null, 'error' => string|null]
     */
    public function register($data, $config)
    {
        try {
            $this->pdo->beginTransaction();
            // Validate inputs
            $nombre = $this->validateName($data['nombre'] ?? '');
            $email = $this->validateEmail($data['email'] ?? '');
            $fecha = $this->validateDate($data['fecha_nacimiento'] ?? null);
            $telefono = \App\Helpers\PhoneHelper::sanitize($data['telefono'] ?? '');

            if (strlen($telefono) !== 10) {
                throw new Exception("El teléfono debe tener exactamente 10 dígitos.");
            }

            if ($this->findByPhone($telefono)) {
                throw new Exception("El número telefónico ($telefono) ya está registrado en el sistema.");
            }

            $bonus = 0;
            if (isset($data['publicidad'])) {
                // Bono unificado: Si acepta publicidad, recibe el equivalente a 1 cita o 1 sello (100 pts)
                $bonus = $config['puntos_propaganda'] ?? 100;
            }

            $sql = "INSERT INTO clientes (nombre, lada, telefono, email, fecha_nacimiento, tipo_tarjeta, puntos_acumulados) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $this->query($sql, [
                $nombre,
                $data['lada'] ?? '+52',
                $telefono,
                $email,
                $fecha,
                $config['modo_lealtad'] ?? 'puntos',
                $bonus
            ]);

            $id = $this->pdo->lastInsertId();
            $this->query("INSERT INTO notificaciones (tipo, mensaje) VALUES ('cliente', ?)", ["Nuevo cliente: $nombre"]);

            $this->pdo->commit();
            return ['success' => true, 'id' => $id];
        } catch (Exception $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Actualiza los datos de un cliente existente.
     * @param int $id ID del cliente.
     * @param array $data Nuevos datos (nombre, lada, telefono, email, fecha_nacimiento).
     * @return \PDOStatement|array
     */
    public function update($id, $data)
    {
        try {
            // Validate inputs
            $nombre = $this->validateName($data['nombre'] ?? '');
            $email = $this->validateEmail($data['email'] ?? '');
            $fecha = $this->validateDate($data['fecha_nacimiento'] ?? null);
            $telefono = \App\Helpers\PhoneHelper::sanitize($data['telefono'] ?? '');

            if (strlen($telefono) !== 10) {
                return ['success' => false, 'error' => 'El teléfono debe tener exactamente 10 dígitos.'];
            }

            $sql = "UPDATE clientes SET nombre = ?, lada = ?, telefono = ?, email = ?, fecha_nacimiento = ? WHERE id = ?";
            $this->query($sql, [
                $nombre,
                $data['lada'] ?? '+52',
                $telefono,
                $email,
                $fecha,
                $id
            ]);
            
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Elimina cliente y devuelve resultado estándar.
     */
    public function delete($id): array
    {
        try {
            $this->query("DELETE FROM clientes WHERE id = ?", [$id]);
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Gestiona el canje de premios debitando puntos del balance.
     * @param int $clientId
     * @param int $prizeId
     * @param array $config
     * @return array
     */
    public function redeem($clientId, $prizeId, $config)
    {
        try {
            $this->pdo->beginTransaction();
            $client = $this->query("SELECT * FROM clientes WHERE id = ? FOR UPDATE", [$clientId])->fetch();
            $prize = $this->query("SELECT * FROM premios WHERE id = ?", [$prizeId])->fetch();

            if (!$client || !$prize)
                throw new Exception("Datos no válidos.");

            $cost = ($prize['tipo_premio'] === 'sellos')
                ? ($prize['puntos_requeridos'] * ($config['valor_sello_puntos'] ?? 100))
                : $prize['puntos_requeridos'];

            if ($client['puntos_acumulados'] < $cost)
                throw new Exception("Saldo insuficiente.");

            $this->query("UPDATE clientes SET puntos_acumulados = puntos_acumulados - ? WHERE id = ?", [$cost, $clientId]);
            $this->query("INSERT INTO canjes (cliente_id, puntos_canjeados, tipo_tarjeta) VALUES (?, ?, ?)", [$clientId, $cost, $client['tipo_tarjeta']]);
            $this->query("INSERT INTO historial_eventos (cliente_id, tipo_evento, descripcion) VALUES (?, 'canje', ?)", [$clientId, "Canje: " . $prize['nombre']]);
            
            // Notificación para el Admin
            $this->query("INSERT INTO notificaciones (tipo, mensaje) VALUES ('canje', ?)", ["Canje realizado: " . $prize['nombre'] . " por " . $client['nombre']]);

            $this->pdo->commit();
            return ['success' => true, 'message' => 'Canje realizado.'];
        } catch (Exception $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
