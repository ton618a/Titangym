<?php
declare(strict_types=1);

namespace TitanGym\Auth\Controller;

use TitanGym\Auth\Http\Request;
use TitanGym\Auth\Http\RespuestaJson;
use TitanGym\Auth\Service\ServicioAutenticacion;

final class ControladorLogin
{
    public function __construct(private readonly ServicioAutenticacion $servicio)
    {
    }

    public function ejecutar(Request $request): void
    {
        $json = $request->json();
        $resultado = $this->servicio->login((string)($json['dni'] ?? ''), (string)($json['contrasena'] ?? ''));
        RespuestaJson::enviar(200, $resultado);
    }
}

