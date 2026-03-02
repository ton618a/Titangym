<?php
declare(strict_types=1);

namespace TitanGym\Consulta\Repository;

use TitanGym\Consulta\Database\Conexion;

final class ConsultaSocioRepository
{
    public function __construct(private readonly Conexion $conexion)
    {
    }

    public function obtenerSocio(int $idSocio): ?array
    {
        $sql = 'SELECT id_socio, nombres, apellidos, telefono, email
                FROM socio
                WHERE id_socio = :id_socio
                LIMIT 1';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['id_socio' => $idSocio]);
        $fila = $stmt->fetch();
        return is_array($fila) ? $fila : null;
    }

    public function obtenerMembresiaVigente(int $idSocio): ?array
    {
        $sql = 'SELECT tipo, fecha_inicio, fecha_fin
                FROM membresia
                WHERE id_socio = :id_socio
                LIMIT 1';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['id_socio' => $idSocio]);
        $fila = $stmt->fetch();
        return is_array($fila) ? $fila : null;
    }

    public function listarHorariosInscritos(int $idSocio): array
    {
        $sql = 'SELECT h.id_horario, h.nombre_clase, h.dia_semana, h.hora_inicio, h.hora_fin
                FROM inscripcion_horario i
                INNER JOIN horario h ON h.id_horario = i.id_horario
                WHERE i.id_socio = :id_socio
                ORDER BY FIELD(h.dia_semana, \'lunes\',\'martes\',\'miercoles\',\'jueves\',\'viernes\',\'sabado\',\'domingo\'), h.hora_inicio';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['id_socio' => $idSocio]);
        $filas = $stmt->fetchAll();
        return is_array($filas) ? $filas : [];
    }
}
