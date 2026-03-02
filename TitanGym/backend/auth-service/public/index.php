<?php
declare(strict_types=1);

spl_autoload_register(function (string $clase): void {
    $prefijo = 'TitanGym\\Auth\\';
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

$conexion = new TitanGym\Auth\Database\Conexion($config['bd']);
$reposSocios = new TitanGym\Auth\Repository\SocioRepository($conexion);
$reposSesiones = new TitanGym\Auth\Repository\SesionRepository($conexion);
$servicio = new TitanGym\Auth\Service\ServicioAutenticacion($reposSocios, $reposSesiones, $config['sesion']);

$request = TitanGym\Auth\Http\Request::desdeGlobals($config['http']['base_path']);


try {
    $method = $request->metodo();
    $path = $request->ruta();

    if ($method === 'GET' && $path === '/v1/diagnostico') {
        TitanGym\Auth\Http\RespuestaJson::enviar(200, [
            'ok' => true,
            'script_name' => $_SERVER['SCRIPT_NAME'] ?? null,
            'request_uri' => $_SERVER['REQUEST_URI'] ?? null,
        ]);
        return;
    }

    if ($method === 'POST' && $path === '/v1/login') {
        (new TitanGym\Auth\Controller\ControladorLogin($servicio))->ejecutar($request);
        return;
    }

    if ($method === 'GET' && $path === '/v1/sesiones/validar') {
        (new TitanGym\Auth\Controller\ControladorSesion($servicio))->validar($request);
        return;
    }

    if ($method === 'POST' && $path === '/v1/logout') {
        (new TitanGym\Auth\Controller\ControladorLogout($servicio))->ejecutar($request);
        return;
    }

    TitanGym\Auth\Http\RespuestaJson::enviar(404, ['error' => 'no_encontrado']);
} catch (TitanGym\Auth\Domain\ExcepcionHttp $e) {
    TitanGym\Auth\Http\RespuestaJson::enviar($e->codigoHttp(), ['error' => $e->codigoError(), 'mensaje' => $e->getMessage()]);
} catch (Throwable $e) {
    TitanGym\Auth\Http\RespuestaJson::enviar(500, ['error' => 'error_interno']);
}
