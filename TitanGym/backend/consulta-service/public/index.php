<?php
declare(strict_types=1);

spl_autoload_register(function (string $clase): void {
    $prefijo = 'TitanGym\\Consulta\\';
    if (!str_starts_with($clase, $prefijo)) {
        return;
    }
    $relativa = substr($clase, strlen($prefijo));
    $ruta = __DIR__ . '/../src/' . str_replace('\\', '/', $relativa) . '.php';
    if (is_file($ruta)) {
        require $ruta;
    }
});

$config = require __DIR__ . '/../config/config.php';

$conexion = new TitanGym\Consulta\Database\Conexion($config['bd']);
$authCfg = $config['integraciones']['auth_service'];
if (empty($authCfg['base_url'])) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $root = preg_replace('#/consulta-service/public/index\.php$#', '', $script);
    $authCfg['base_url'] = $scheme . '://' . $host . $root . '/auth-service/public/index.php';
}
$clienteAuth = new TitanGym\Consulta\Integracion\AuthClient($authCfg);
$reposConsulta = new TitanGym\Consulta\Repository\ConsultaSocioRepository($conexion);
$servicio = new TitanGym\Consulta\Service\ServicioConsulta($clienteAuth, $reposConsulta);

$request = TitanGym\Consulta\Http\Request::desdeGlobals($config['http']['base_path']);


try {
    $method = $request->metodo();
    $path = $request->ruta();

    if ($method === 'GET' && $path === '/v1/diagnostico') {
        TitanGym\Consulta\Http\RespuestaJson::enviar(200, [
            'ok' => true,
            'script_name' => $_SERVER['SCRIPT_NAME'] ?? null,
            'request_uri' => $_SERVER['REQUEST_URI'] ?? null,
            'auth_base_url' => $authCfg['base_url'],
        ]);
        return;
    }

    if ($method === 'GET' && $path === '/v1/mi-perfil') {
        (new TitanGym\Consulta\Controller\ControladorPerfil($servicio))->ejecutar($request);
        return;
    }

    TitanGym\Consulta\Http\RespuestaJson::enviar(404, ['error' => 'no_encontrado']);
} catch (TitanGym\Consulta\Domain\ExcepcionHttp $e) {
    TitanGym\Consulta\Http\RespuestaJson::enviar($e->codigoHttp(), ['error' => $e->codigoError(), 'mensaje' => $e->getMessage()]);
} catch (Throwable $e) {
    TitanGym\Consulta\Http\RespuestaJson::enviar(500, ['error' => 'error_interno']);
}
