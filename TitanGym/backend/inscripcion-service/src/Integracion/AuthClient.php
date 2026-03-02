<?php
declare(strict_types=1);

namespace TitanGym\Inscripcion\Integracion;

use TitanGym\Inscripcion\Domain\ExcepcionHttp;

final class AuthClient
{
    public function __construct(private readonly array $config)
    {
    }

    public function validarToken(string $token): int
    {
        $url = rtrim($this->config['base_url'], '/') . '/v1/sesiones/validar';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => (int)$this->config['timeout_segundos'],
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Authorization: Bearer ' . $token,
            ],
        ]);

        $cuerpo = curl_exec($ch);
        $codigo = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($cuerpo === false) {
            throw new ExcepcionHttp(502, 'auth_no_disponible', $curlError !== '' ? $curlError : 'No se pudo contactar al servicio de autenticación');
        }

        if ($codigo !== 200) {
            throw new ExcepcionHttp(401, 'no_autorizado', 'No autorizado');
        }

        $json = json_decode($cuerpo ?: '', true);
        if (!is_array($json) || !isset($json['id_socio'])) {
            throw new ExcepcionHttp(502, 'respuesta_auth_invalida', 'Respuesta inválida del servicio de autenticación');
        }

        return (int)$json['id_socio'];
    }
}
