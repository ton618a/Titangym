<?php
declare(strict_types=1);

namespace TitanGym\Inscripcion\Http;

final class RespuestaJson
{
    public static function enviar(int $codigoHttp, array $data): void
    {
        http_response_code($codigoHttp);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}

