<?php
declare(strict_types=1);

namespace TitanGym\Auth\Http;

final class Request
{
    private string $metodo;
    private string $ruta;
    private array $headers;
    private string $cuerpo;

    private function __construct(string $metodo, string $ruta, array $headers, string $cuerpo)
    {
        $this->metodo = strtoupper($metodo);
        $this->ruta = $ruta;
        $this->headers = $headers;
        $this->cuerpo = $cuerpo;
    }

    public static function desdeGlobals(string $basePath): self
    {
        $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
        $ruta = parse_url($uri, PHP_URL_PATH) ?: '/';

        if ($basePath !== '' && str_starts_with($ruta, $basePath)) {
            $ruta = substr($ruta, strlen($basePath)) ?: '/';
        }

        $posIndex = strpos($ruta, '/index.php');
        if ($posIndex !== false) {
            $ruta = substr($ruta, $posIndex + strlen('/index.php')) ?: '/';
        }

        $headers = [];
        foreach ($_SERVER as $k => $v) {
            if (str_starts_with($k, 'HTTP_')) {
                $nombre = str_replace('_', '-', strtolower(substr($k, 5)));
                $headers[$nombre] = (string)$v;
            }
        }

        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? null);
        if (is_string($auth) && $auth !== '') {
            $headers['authorization'] = $auth;
        }

        if (function_exists('getallheaders')) {
            $h = getallheaders();
            if (is_array($h)) {
                foreach ($h as $k => $v) {
                    if (!is_string($k) || !is_string($v)) {
                        continue;
                    }
                    $headers[strtolower($k)] = $v;
                }
            }
        }

        $cuerpo = file_get_contents('php://input') ?: '';

        return new self($metodo, $ruta, $headers, $cuerpo);
    }

    public function metodo(): string
    {
        return $this->metodo;
    }

    public function ruta(): string
    {
        return $this->ruta;
    }

    public function header(string $nombre): ?string
    {
        $k = strtolower($nombre);
        return $this->headers[$k] ?? null;
    }

    public function json(): array
    {
        if (trim($this->cuerpo) === '') {
            return [];
        }
        $decodificado = json_decode($this->cuerpo, true);
        return is_array($decodificado) ? $decodificado : [];
    }
}
