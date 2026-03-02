<?php
declare(strict_types=1);

namespace TitanGym\Consulta\Controller;

use TitanGym\Consulta\Domain\ExcepcionHttp;
use TitanGym\Consulta\Http\Request;
use TitanGym\Consulta\Http\RespuestaJson;
use TitanGym\Consulta\Service\ServicioConsulta;

final class ControladorPerfil
{
    public function __construct(private readonly ServicioConsulta $servicio)
    {
    }

    public function ejecutar(Request $request): void
    {
        $token = $this->extraerBearer($request);
        if ($token === '') {
            throw new ExcepcionHttp(401, 'token_faltante', 'Token faltante');
        }

        $resultado = $this->servicio->miPerfil($token);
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

