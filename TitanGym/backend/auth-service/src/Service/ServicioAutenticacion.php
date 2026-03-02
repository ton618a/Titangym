<?php
declare(strict_types=1);

namespace TitanGym\Auth\Service;

use DateInterval;
use DateTimeImmutable;
use TitanGym\Auth\Domain\ExcepcionHttp;
use TitanGym\Auth\Repository\SocioRepository;
use TitanGym\Auth\Repository\SesionRepository;

final class ServicioAutenticacion
{
    public function __construct(
        private readonly SocioRepository $socios,
        private readonly SesionRepository $sesiones,
        private readonly array $configSesion
    ) {
    }

    public function login(string $dni, string $contrasena): array
    {
        $dni = trim($dni);
        if ($dni === '' || $contrasena === '') {
            throw new ExcepcionHttp(400, 'datos_invalidos', 'DNI y contraseña son obligatorios');
        }

        $socio = $this->socios->buscarPorDni($dni);
        if ($socio === null) {
            throw new ExcepcionHttp(401, 'credenciales_invalidas', 'Credenciales inválidas');
        }

        if (!password_verify($contrasena, (string)$socio['contrasena_hash'])) {
            throw new ExcepcionHttp(401, 'credenciales_invalidas', 'Credenciales inválidas');
        }

        $token = $this->generarToken();
        $tokenHash = hash('sha256', $token);
        $expiraEn = (new DateTimeImmutable())->add(new DateInterval('PT' . (int)$this->configSesion['ttl_segundos'] . 'S'));
        $this->sesiones->crear((int)$socio['id_socio'], $tokenHash, $expiraEn);

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expira_en' => $expiraEn->format(DATE_ATOM),
            'socio' => [
                'id_socio' => (int)$socio['id_socio'],
                'dni' => (string)$socio['dni'],
                'nombres' => (string)$socio['nombres'],
                'apellidos' => (string)$socio['apellidos'],
            ],
        ];
    }

    public function validar(string $token): array
    {
        $token = trim($token);
        if ($token === '') {
            throw new ExcepcionHttp(401, 'token_faltante', 'Token faltante');
        }

        $tokenHash = hash('sha256', $token);
        $sesion = $this->sesiones->buscarValidaPorTokenHash($tokenHash);
        if ($sesion === null) {
            throw new ExcepcionHttp(401, 'token_invalido', 'Token inválido');
        }

        if ($sesion['revocado_en'] !== null) {
            throw new ExcepcionHttp(401, 'token_invalido', 'Token inválido');
        }

        $ahora = new DateTimeImmutable();
        $expiraEn = new DateTimeImmutable((string)$sesion['expira_en']);
        if ($expiraEn <= $ahora) {
            throw new ExcepcionHttp(401, 'token_expirado', 'Token expirado');
        }

        return [
            'valido' => true,
            'id_socio' => (int)$sesion['id_socio'],
        ];
    }

    public function logout(string $token): void
    {
        $token = trim($token);
        if ($token === '') {
            throw new ExcepcionHttp(401, 'token_faltante', 'Token faltante');
        }

        $tokenHash = hash('sha256', $token);
        $this->sesiones->revocar($tokenHash);
    }

    private function generarToken(): string
    {
        $bytes = random_bytes(32);
        return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '=');
    }
}
