<?php
declare(strict_types=1);

namespace TitanGym\Inscripcion\Controller;

use TitanGym\Inscripcion\Domain\ExcepcionHttp;
use TitanGym\Inscripcion\Http\Request;
use TitanGym\Inscripcion\Http\RespuestaJson;
use TitanGym\Inscripcion\Service\ServicioInscripcion;

final class ControladorInscripcion
{
    public function __construct(private readonly ServicioInscripcion $servicio)
    {
    }

    public function crear(Request $request): void
    {
        $token = $this->extraerBearer($request);
        if ($token === '') {
            throw new ExcepcionHttp(401, 'token_faltante', 'Token faltante');
        }

        $json = $request->json();
        $idHorario = (int)($json['id_horario'] ?? 0);

        $resultado = $this->servicio->inscribir($token, $idHorario);
        RespuestaJson::enviar(201, $resultado);
    }

    public function cancelar(Request $request): void
    {
        $token = $this->extraerBearer($request);
        if ($token === '') {
            throw new ExcepcionHttp(401, 'token_faltante', 'Token faltante');
        }

        $json = $request->json();
        $idHorario = (int)($json['id_horario'] ?? 0);

        $resultado = $this->servicio->desinscribir($token, $idHorario);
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
