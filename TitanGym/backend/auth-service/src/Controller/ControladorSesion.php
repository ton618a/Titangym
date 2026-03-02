<?php
declare(strict_types=1);

namespace TitanGym\Auth\Controller;

use TitanGym\Auth\Http\Request;
use TitanGym\Auth\Http\RespuestaJson;
use TitanGym\Auth\Service\ServicioAutenticacion;

final class ControladorSesion
{
    public function __construct(private readonly ServicioAutenticacion $servicio)
    {
    }

    public function validar(Request $request): void
    {
        $token = $this->extraerBearer($request);
        $resultado = $this->servicio->validar($token);
        RespuestaJson::enviar(200, $resultado);
    }

    private function extraerBearer(Request $request): string
    {
        $auth = $request->header('authorization') ?? '';
        if (stripos($auth, 'Bearer ') !== 0) {
            return '';
        }
        return trim(substr($auth, 7));
    }
}

