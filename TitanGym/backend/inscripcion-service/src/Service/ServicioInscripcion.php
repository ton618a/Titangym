<?php
declare(strict_types=1);

namespace TitanGym\Inscripcion\Service;

use DateTimeImmutable;
use PDOException;
use TitanGym\Inscripcion\Domain\ExcepcionHttp;
use TitanGym\Inscripcion\Integracion\AuthClient;
use TitanGym\Inscripcion\Repository\InscripcionRepository;

final class ServicioInscripcion
{
    public function __construct(
        private readonly AuthClient $auth,
        private readonly InscripcionRepository $repositorio
    ) {
    }

    public function listarHorariosDisponibles(): array
    {
        $horarios = $this->repositorio->listarHorariosDisponibles();
        return [
            'horarios' => array_map(static fn(array $h): array => [
                'id_horario' => (int)$h['id_horario'],
                'nombre_clase' => (string)$h['nombre_clase'],
                'dia_semana' => (string)$h['dia_semana'],
                'hora_inicio' => (string)$h['hora_inicio'],
                'hora_fin' => (string)$h['hora_fin'],
                'cupo_maximo' => (int)$h['cupo_maximo'],
                'cupos_disponibles' => (int)$h['cupos_disponibles'],
            ], $horarios),
        ];
    }

    public function inscribir(string $token, int $idHorario): array
    {
        $idSocio = $this->auth->validarToken($token);

        if ($idHorario <= 0) {
            throw new ExcepcionHttp(400, 'datos_invalidos', 'id_horario inválido');
        }

        $membresia = $this->repositorio->membresiaActiva($idSocio);
        if ($membresia === null) {
            throw new ExcepcionHttp(403, 'membresia_inactiva', 'Membresía vencida');
        }
        $hoy = new DateTimeImmutable('today');
        $fin = new DateTimeImmutable((string)$membresia['fecha_fin']);
        if ($fin < $hoy) {
            throw new ExcepcionHttp(403, 'membresia_inactiva', 'Membresía vencida');
        }

        $horario = $this->repositorio->obtenerHorario($idHorario);
        if ($horario === null) {
            throw new ExcepcionHttp(404, 'horario_no_encontrado', 'Horario no encontrado');
        }

        $cuposOcupados = $this->repositorio->contarInscripcionesEnHorario($idHorario);
        if ($cuposOcupados >= (int)$horario['cupo_maximo']) {
            throw new ExcepcionHttp(409, 'sin_cupo', 'No hay cupos disponibles');
        }

        try {
            $this->repositorio->crearInscripcion($idSocio, $idHorario);
        } catch (PDOException $e) {
            if ((int)($e->errorInfo[1] ?? 0) === 1062) {
                throw new ExcepcionHttp(409, 'ya_inscrito', 'El socio ya está inscrito en este horario');
            }
            throw $e;
        }

        return [
            'inscripcion' => [
                'id_socio' => $idSocio,
                'id_horario' => (int)$horario['id_horario'],
            ],
        ];
    }

    public function desinscribir(string $token, int $idHorario): array
    {
        $idSocio = $this->auth->validarToken($token);

        if ($idHorario <= 0) {
            throw new ExcepcionHttp(400, 'datos_invalidos', 'id_horario inválido');
        }

        $horario = $this->repositorio->obtenerHorario($idHorario);
        if ($horario === null) {
            throw new ExcepcionHttp(404, 'horario_no_encontrado', 'Horario no encontrado');
        }

        $afectadas = $this->repositorio->eliminarInscripcion($idSocio, $idHorario);
        if ($afectadas === 0) {
            throw new ExcepcionHttp(404, 'no_inscrito', 'El socio no está inscrito en este horario');
        }

        return [
            'desinscripcion' => [
                'id_socio' => $idSocio,
                'id_horario' => (int)$horario['id_horario'],
            ],
        ];
    }
}
