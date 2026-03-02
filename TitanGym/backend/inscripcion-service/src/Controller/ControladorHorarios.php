<?php
declare(strict_types=1);

namespace TitanGym\Inscripcion\Controller;

use TitanGym\Inscripcion\Http\Request;
use TitanGym\Inscripcion\Http\RespuestaJson;
use TitanGym\Inscripcion\Service\ServicioInscripcion;

final class ControladorHorarios
{
    public function __construct(private readonly ServicioInscripcion $servicio)
    {
    }

    public function listar(Request $request): void
    {
        $resultado = $this->servicio->listarHorariosDisponibles();
        RespuestaJson::enviar(200, $resultado);
    }
}

