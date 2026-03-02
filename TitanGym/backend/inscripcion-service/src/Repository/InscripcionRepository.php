<?php
declare(strict_types=1);

namespace TitanGym\Inscripcion\Repository;

use TitanGym\Inscripcion\Database\Conexion;

final class InscripcionRepository
{
    public function __construct(private readonly Conexion $conexion)
    {
    }

    public function membresiaActiva(int $idSocio): ?array
    {
        $sql = 'SELECT fecha_fin
                FROM membresia
                WHERE id_socio = :id_socio
                LIMIT 1';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['id_socio' => $idSocio]);
        $fila = $stmt->fetch();
        return is_array($fila) ? $fila : null;
    }

    public function obtenerHorario(int $idHorario): ?array
    {
        $sql = 'SELECT id_horario, nombre_clase, dia_semana, hora_inicio, hora_fin, cupo_maximo
                FROM horario
                WHERE id_horario = :id_horario
                LIMIT 1';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['id_horario' => $idHorario]);
        $fila = $stmt->fetch();
        return is_array($fila) ? $fila : null;
    }

    public function contarInscripcionesEnHorario(int $idHorario): int
    {
        $sql = 'SELECT COUNT(*) AS cantidad FROM inscripcion_horario WHERE id_horario = :id_horario';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['id_horario' => $idHorario]);
        $fila = $stmt->fetch();
        return (int)($fila['cantidad'] ?? 0);
    }

    public function crearInscripcion(int $idSocio, int $idHorario): void
    {
        $sql = 'INSERT INTO inscripcion_horario (id_socio, id_horario) VALUES (:id_socio, :id_horario)';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['id_socio' => $idSocio, 'id_horario' => $idHorario]);
    }

    public function eliminarInscripcion(int $idSocio, int $idHorario): int
    {
        $sql = 'DELETE FROM inscripcion_horario WHERE id_socio = :id_socio AND id_horario = :id_horario';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['id_socio' => $idSocio, 'id_horario' => $idHorario]);
        return $stmt->rowCount();
    }

    public function listarHorariosDisponibles(): array
    {
        $sql = 'SELECT h.id_horario, h.nombre_clase, h.dia_semana, h.hora_inicio, h.hora_fin,
                       h.cupo_maximo,
                       (h.cupo_maximo - IFNULL(i.cantidad, 0)) AS cupos_disponibles
                FROM horario h
                LEFT JOIN (
                    SELECT id_horario, COUNT(*) AS cantidad
                    FROM inscripcion_horario
                    GROUP BY id_horario
                ) i ON i.id_horario = h.id_horario
                ORDER BY FIELD(h.dia_semana, \'lunes\',\'martes\',\'miercoles\',\'jueves\',\'viernes\',\'sabado\',\'domingo\'), h.hora_inicio';
        $stmt = $this->conexion->pdo()->query($sql);
        $filas = $stmt->fetchAll();
        return is_array($filas) ? $filas : [];
    }
}
