<?php
declare(strict_types=1);

$cargarEnvRaiz = static function (): void {
    $ruta = __DIR__ . '/../../.env';
    if (!is_file($ruta) || !is_readable($ruta)) {
        return;
    }
    $lineas = file($ruta, FILE_IGNORE_NEW_LINES);
    if (!is_array($lineas)) {
        return;
    }
    foreach ($lineas as $linea) {
        $linea = trim((string)$linea);
        if ($linea === '' || str_starts_with($linea, '#')) {
            continue;
        }
        $pos = strpos($linea, '=');
        if ($pos === false) {
            continue;
        }
        $k = trim(substr($linea, 0, $pos));
        $v = trim(substr($linea, $pos + 1));
        if ($k === '') {
            continue;
        }
        $v = trim($v, "\"'");
        if (getenv($k) === false) {
            putenv($k . '=' . $v);
            $_ENV[$k] = $v;
            $_SERVER[$k] = $v;
        }
    }
};
$cargarEnvRaiz();

return [
    'http' => [
        'base_path' => getenv('INSCRIPCION_BASE_PATH') ?: '',
    ],
    'bd' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'puerto' => getenv('DB_PORT') ?: '3306',
        'nombre' => getenv('DB_NAME') ?: 'titangym',
        'usuario' => getenv('DB_USER') ?: 'root',
        'contrasena' => getenv('DB_PASS') ?: '',
        'charset' => getenv('DB_CHARSET') ?: 'utf8mb4',
    ],
    'integraciones' => [
        'auth_service' => [
            'base_url' => getenv('AUTH_SERVICE_BASE_URL') ?: '',
            'timeout_segundos' => (int)(getenv('AUTH_SERVICE_TIMEOUT') ?: 2),
        ],
    ],
];
