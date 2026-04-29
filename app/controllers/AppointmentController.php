<?php
// src/Controllers/AppointmentController.php

namespace App\Controllers;
use App\Models\BaseModel;
use App\Services\LoyaltyService;


use Exception;

class AppointmentController extends BaseModel {
    private $loyaltyService;
    private $globalConfig;

    public function __construct($globalConfig) {
        parent::__construct();
        $this->globalConfig = $globalConfig;
        $this->loyaltyService = new LoyaltyService($globalConfig);
    }

    /**
     * Finaliza una cita, acredita puntos y gestiona canjes de premios.
     * Acceso: Administrativo.
     */
    public function complete($id, $premioId = null) {
        try {
            $this->pdo->beginTransaction();

            $sql = "SELECT c.id, c.cliente_id, c.estado, cl.puntos_acumulados, cl.tipo_tarjeta 
                    FROM citas c JOIN clientes cl ON c.cliente_id = cl.id 
                    WHERE c.id = ? FOR UPDATE";
            $stmt = $this->query($sql, [$id]);
            $cita = $stmt->fetch();

            if (!$cita) throw new Exception("La cita especificada no existe.");
            if ($cita['estado'] === 'Completada') throw new Exception("Esta cita ya fue procesada.");

            $puntosGanados = $this->loyaltyService->calculatePoints();
            
            $deduccion = 0;
            $nombrePremio = '';
            
            if ($premioId) {
                $stmtP = $this->query("SELECT nombre, puntos_requeridos, tipo_premio FROM premios WHERE id = ?", [$premioId]);
                $premio = $stmtP->fetch();
                
                if ($premio) {
                    $nombrePremio = $premio['nombre'];
                    $deduccion = ($premio['tipo_premio'] === 'sellos') 
                        ? ($premio['puntos_requeridos'] * ($this->globalConfig['valor_sello_puntos'] ?? 100))
                        : $premio['puntos_requeridos'];

                    if (($cita['puntos_acumulados'] + $puntosGanados) < $deduccion) {
                        throw new Exception("Saldo insuficiente para canjear '" . $nombrePremio . "'.");
                    }

                    $this->query("INSERT INTO canjes (cliente_id, puntos_canjeados, tipo_tarjeta) VALUES (?, ?, ?)", 
                                [$cita['cliente_id'], $deduccion, $cita['tipo_tarjeta']]);
                }
            }

            $this->query("UPDATE clientes SET puntos_acumulados = puntos_acumulados + ? - ?, ultima_visita = NOW() WHERE id = ?", 
                        [$puntosGanados, $deduccion, $cita['cliente_id']]);
            
            $this->query("UPDATE citas SET estado = 'Completada', puntos_generados = ? WHERE id = ?", 
                        [$puntosGanados, $id]);

            $desc = "Cita #$id finalizada. +" . $puntosGanados . " pts.";
            if ($nombrePremio) $desc .= " Canje: $nombrePremio (-$deduccion pts).";
            
            $this->query("INSERT INTO historial_eventos (cliente_id, tipo_evento, descripcion) VALUES (?, 'cita_completada', ?)", 
                        [$cita['cliente_id'], $desc]);

            // Notificación para el Admin
            $this->query("INSERT INTO notificaciones (tipo, mensaje) VALUES ('completada', ?)", [$desc]);

            $this->pdo->commit();
            
            $msg = ($cita['tipo_tarjeta'] === 'sellos') ? "Cita completada. +1 Sello marcado." : "Cita completada y puntos acreditados.";
            if ($nombrePremio) $msg .= " Premio entregado: $nombrePremio.";
            
            return ['success' => true, 'message' => $msg];

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Permite al cliente confirmar su propia cita.
     */
    public function confirmByClient($citaId, $clientId) {
        return $this->updateStatus($citaId, 'Confirmada', $clientId, "Confirmación via tarjeta digital (Cliente).");
    }

    /**
     * Permite al administrador confirmar una cita.
     */
    public function confirmByAdmin($citaId) {
        return $this->updateStatus($citaId, 'Confirmada', null, "Confirmada por administrador.");
    }

    /**
     * Permite al cliente cancelar su propia cita (con validación de tiempo).
     */
    public function cancelByClient($citaId, $clientId) {
        return $this->cancel($citaId, $clientId);
    }

    /**
     * Cancela una cita validando tiempos (para clientes) o forzada (para admins).
     */
    public function cancel($citaId, $clientId = null) {
        try {
            $sql = "SELECT cliente_id, fecha, hora FROM citas WHERE id = ?";
            $stmt = $this->query($sql, [$citaId]);
            $cita = $stmt->fetch();

            if (!$cita) throw new Exception("La cita no existe.");

            // Si es cliente, validar tiempo
            if ($clientId) {
                if ($cita['cliente_id'] != $clientId) throw new Exception("No autorizado.");
                
                $fechaCita = strtotime($cita['fecha'] . " " . $cita['hora']);
                $limiteSegundos = ($this->globalConfig['unidad_cancelacion'] ?? 'horas' === 'horas') 
                    ? (($this->globalConfig['limite_cancelacion_horas'] ?? 2) * 3600) 
                    : (($this->globalConfig['limite_cancelacion_horas'] ?? 2) * 60);

                if (($fechaCita - time()) < $limiteSegundos) {
                    throw new Exception("Cancelación fuera de plazo permitido.");
                }
            }

            $res = $this->updateStatus($citaId, 'Cancelada', $cita['cliente_id'], $clientId ? "Cancelada por cliente." : "Cancelada por administrador.");
            
            if ($res['success']) {
                $this->query("INSERT INTO notificaciones (tipo, mensaje) VALUES ('cancelacion', ?)", ["Cita #$citaId cancelada"]);
            }
            return $res;

        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Registra una nueva cita.
     */
    public function book($clientId, $data) {
        try {
            $fecha = $data['fecha'] ?? '';
            $hora = $data['hora'] ?? '';
            $servicio = $data['servicio'] ?? 'Cita General';
            $colabId = !empty($data['colaborador_id']) ? $data['colaborador_id'] : null;

            // 1. Validaciones
            if (empty($fecha) || empty($hora)) throw new Exception("Debe seleccionar una fecha y un horario.");
            if (strtotime("$fecha $hora") < (time() - 300)) throw new Exception("No puedes agendar citas en el pasado.");

            // 2. Colisión
            $sqlCheck = "SELECT id FROM citas WHERE fecha = ? AND hora = ? AND estado NOT IN ('Cancelada', 'Completada') " . ($colabId ? "AND colaborador_id = ?" : "");
            $params = $colabId ? [$fecha, $hora, $colabId] : [$fecha, $hora];
            if ($this->query($sqlCheck, $params)->fetch()) throw new Exception("Horario ocupado.");

            // 3. Insert
            $this->pdo->beginTransaction();
            $this->query("INSERT INTO citas (cliente_id, fecha, hora, servicio, colaborador_id, notas) VALUES (?, ?, ?, ?, ?, ?)", 
                        [$clientId, $fecha, $hora, $servicio, $colabId, $data['notas'] ?? '']);
            $citaId = $this->pdo->lastInsertId();

            $this->query("INSERT INTO notificaciones (tipo, mensaje) VALUES ('cita', ?)", ["Nueva cita #$citaId"]);
            $this->pdo->commit();

            return ['success' => true, 'id' => $citaId, 'message' => "Cita agendada."];

        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Helper para actualizar estados y registrar en historial.
     */
    private function updateStatus($citaId, $status, $clientId = null, $logDesc = "") {
        try {
            $this->pdo->beginTransaction();
            
            $this->query("UPDATE citas SET estado = ?, canceled_at = " . ($status === 'Cancelada' ? "NOW()" : "NULL") . " WHERE id = ?", [$status, $citaId]);
            
            if ($clientId) {
                $this->query("INSERT INTO historial_eventos (cliente_id, tipo_evento, descripcion) VALUES (?, ?, ?)", 
                            [$clientId, 'status_change', $logDesc]);
            }

            $this->pdo->commit();
            return ['success' => true, 'message' => "Cita actualizada a $status."];
        } catch (Exception $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
