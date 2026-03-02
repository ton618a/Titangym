<?php
declare(strict_types=1);

namespace TitanGym\Auth\Repository;

use TitanGym\Auth\Database\Conexion;

final class SocioRepository
{
    public function __construct(private readonly Conexion $conexion)
    {
    }

    public function buscarPorDni(string $dni): ?array
    {
        $sql = 'SELECT id_socio, dni, contrasena_hash, nombres, apellidos
                FROM socio
                WHERE dni = :dni
                LIMIT 1';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['dni' => $dni]);
        $fila = $stmt->fetch();
        return is_array($fila) ? $fila : null;
    }
}
