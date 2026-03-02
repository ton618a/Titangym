<?php
declare(strict_types=1);

namespace TitanGym\Consulta\Service;

use DateTimeImmutable;
use TitanGym\Consulta\Domain\ExcepcionHttp;
use TitanGym\Consulta\Integracion\AuthClient;
use TitanGym\Consulta\Repository\ConsultaSocioRepository;

final class ServicioConsulta
{
    public function __construct(
        private readonly AuthClient $auth,
        private readonly ConsultaSocioRepository $repositorio
    ) {
    }

    public function miPerfil(string $token): array
    {
        $idSocio = $this->auth->validarToken($token);
        $socio = $this->repositorio->obtenerSocio($idSocio);
        if ($socio === null) {
            throw new ExcepcionHttp(404, 'socio_no_encontrado', 'Socio no encontrado');
        }

        $membresia = $this->repositorio->obtenerMembresiaVigente($idSocio);
        $estadoMembresia = 'vencida';
        $fechaVencimiento = null;
        $tipo = null;

        if ($membresia !== null) {
            $tipo = (string)$membresia['tipo'];
            $fechaVencimiento = (string)$membresia['fecha_fin'];
            $hoy = new DateTimeImmutable('today');
            $fin = new DateTimeImmutable($fechaVencimiento);
            if ($fin >= $hoy) {
                $estadoMembresia = 'activa';
            }
        }

        $horarios = $this->repositorio->listarHorariosInscritos($idSocio);

        return [
            'socio' => [
                'id_socio' => (int)$socio['id_socio'],
                'nombres' => (string)$socio['nombres'],
                'apellidos' => (string)$socio['apellidos'],
                'telefono' => $socio['telefono'] !== null ? (string)$socio['telefono'] : null,
                'email' => $socio['email'] !== null ? (string)$socio['email'] : null,
            ],
            'membresia' => [
                'estado' => $estadoMembresia,
                'fecha_vencimiento' => $fechaVencimiento,
                'tipo' => $tipo,
            ],
            'horarios_inscritos' => array_map(static fn(array $h): array => [
                'id_horario' => (int)$h['id_horario'],
                'nombre_clase' => (string)$h['nombre_clase'],
                'dia_semana' => (string)$h['dia_semana'],
                'hora_inicio' => (string)$h['hora_inicio'],
                'hora_fin' => (string)$h['hora_fin'],
            ], $horarios),
        ];
    }
}
