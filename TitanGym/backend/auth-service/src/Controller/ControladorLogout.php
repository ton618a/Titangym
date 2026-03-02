<?php
declare(strict_types=1);

namespace TitanGym\Auth\Controller;

use TitanGym\Auth\Http\Request;
use TitanGym\Auth\Service\ServicioAutenticacion;

final class ControladorLogout
{
    public function __construct(private readonly ServicioAutenticacion $servicio)
    {
    }

    public function ejecutar(Request $request): void
    {
        $auth = $request->header('authorization') ?? '';
        $token = (stripos($auth, 'Bearer ') === 0) ? trim(substr($auth, 7)) : '';
        $this->servicio->logout($token);
        http_response_code(204);
        header('Cache-Control: no-store');
    }
}

