<?php
declare(strict_types=1);

namespace TitanGym\Inscripcion\Domain;

use RuntimeException;

final class ExcepcionHttp extends RuntimeException
{
    public function __construct(
        private readonly int $codigoHttp,
        private readonly string $codigoError,
        string $mensaje
    ) {
        parent::__construct($mensaje);
    }

    public function codigoHttp(): int
    {
        return $this->codigoHttp;
    }

    public function codigoError(): string
    {
        return $this->codigoError;
    }
}

