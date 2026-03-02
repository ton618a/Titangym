<?php
declare(strict_types=1);

namespace TitanGym\Inscripcion\Database;

use PDO;

final class Conexion
{
    private PDO $pdo;

    public function __construct(array $configBd)
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $configBd['host'],
            $configBd['puerto'],
            $configBd['nombre'],
            $configBd['charset']
        );

        $this->pdo = new PDO($dsn, $configBd['usuario'], $configBd['contrasena'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }
}

