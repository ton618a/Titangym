<?php
declare(strict_types=1);

namespace TitanGym\Auth\Repository;

use DateTimeImmutable;
use TitanGym\Auth\Database\Conexion;

final class SesionRepository
{
    public function __construct(private readonly Conexion $conexion)
    {
    }

    public function crear(int $idSocio, string $tokenHash, DateTimeImmutable $expiraEn): void
    {
        $sql = 'INSERT INTO sesion (id_socio, token_hash, expira_en) VALUES (:id_socio, :token_hash, :expira_en)';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute([
            'id_socio' => $idSocio,
            'token_hash' => $tokenHash,
            'expira_en' => $expiraEn->format('Y-m-d H:i:s'),
        ]);
    }

    public function buscarValidaPorTokenHash(string $tokenHash): ?array
    {
        $sql = 'SELECT id_socio, expira_en, revocado_en
                FROM sesion
                WHERE token_hash = :token_hash
                LIMIT 1';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['token_hash' => $tokenHash]);
        $fila = $stmt->fetch();
        if (!is_array($fila)) {
            return null;
        }
        return $fila;
    }

    public function revocar(string $tokenHash): int
    {
        $sql = 'UPDATE sesion SET revocado_en = NOW() WHERE token_hash = :token_hash AND revocado_en IS NULL';
        $stmt = $this->conexion->pdo()->prepare($sql);
        $stmt->execute(['token_hash' => $tokenHash]);
        return $stmt->rowCount();
    }
}

