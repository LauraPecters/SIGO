<?php

namespace App\Services;

use App\Models\Curso;
use App\Models\ProcesoIngreso;
use App\Models\Solicitud;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Recomendador de plan de formación (HU19).
 *
 * Modelo predictivo que puntúa cada curso activo combinando tres señales:
 *  1. Historial: con qué frecuencia se asignó el curso a ingresos anteriores
 *     del mismo cargo (peso alto) y de la misma área (peso medio).
 *  2. Reglas de la cooperativa: cursos obligatorios del catálogo o del cargo
 *     y cursos de cumplimiento normativo transversal (SARLAFT, datos, SST).
 *  3. Afinidad de perfil: coincidencia entre el cargo/área y el tema del curso.
 *
 * La recomendación es una sugerencia: el responsable de Formación la revisa
 * y decide qué asignar. Cuantos más ingresos se registran, mejor aprende.
 */
class RecomendadorFormacion
{
    private const PESO_CARGO = 0.6;
    private const PESO_AREA = 0.3;
    private const PESO_OBLIGATORIO = 0.6;
    private const PESO_TRANSVERSAL = 0.35;
    private const PESO_AFINIDAD = 0.4;
    private const UMBRAL = 0.35;
    private const MAXIMO = 10;

    /** Palabras del cargo/área => palabras que identifican cursos afines. */
    private const AFINIDADES = [
        'comercial|ventas|asesor|captacion|agencia|oficina' => ['venta', 'negociacion', 'captacion', 'portafolio', 'servicio al cliente'],
        'credito|riesgo|cartera|cobranza|analista' => ['capacidad de pago', 'centrales de riesgo', 'garantias', 'cobranza', 'riesgo operativo'],
        'financier|contab|tesorer|caja|presupuesto' => ['niif', 'flujo de caja', 'excel', 'entes de control'],
        'tecnolog|software|sistemas|desarrollo|infraestructura|soporte|datos|ti\b' => ['ciberseguridad', 'core financiero', 'proteccion de datos'],
        'talento|humano|seleccion|formacion|bienestar|nomina' => ['inteligencia emocional', 'comunicacion asertiva', 'acoso laboral', 'liderazgo'],
        'servicio al|atencion|pqrs|cliente' => ['protocolo de servicio', 'clientes dificiles', 'pqrs', 'comunicacion asertiva'],
        'servicios generales|mantenimiento|aseo|sede' => ['quimicos', 'mantenimiento preventivo', 'extintores', 'primeros auxilios'],
        'compras|bienes|proveedor|administra|logistica' => ['compras y proveedores', 'excel'],
        'cumplimiento|control interno|auditoria|juridic|legal' => ['entes de control', 'sarlaft', 'riesgo operativo', 'proteccion de datos'],
        'jefe|coordinador|gerente|director|lider|supervisor' => ['liderazgo', 'comunicacion asertiva', 'inteligencia emocional'],
    ];

    /** Cursos que toda persona de una entidad financiera debería tomar. */
    private const TRANSVERSALES = ['sarlaft', 'proteccion de datos', 'seguridad y salud'];

    /**
     * @return array{cursos: Collection, ingresos_cargo: int, ingresos_area: int}
     */
    public function recomendar(ProcesoIngreso $proceso, ?int $excluirSolicitudId = null): array
    {
        $cursos = Curso::activos()->with('cargos')->get();
        $perfil = $this->normalizar(($proceso->cargo->nombre ?? '') . ' ' . ($proceso->area->nombre ?? ''));

        [$frecCargo, $ingresosCargo] = $this->frecuencias('cargo_id', $proceso->cargo_id, $proceso->id, $excluirSolicitudId);
        [$frecArea, $ingresosArea] = $this->frecuencias('area_id', $proceso->area_id, $proceso->id, $excluirSolicitudId);

        $temas = $this->temasAfines($perfil);

        $resultado = $cursos->map(function (Curso $curso) use ($frecCargo, $frecArea, $ingresosCargo, $ingresosArea, $temas, $proceso) {
            $texto = $this->normalizar($curso->nombre . ' ' . $curso->descripcion . ' ' . $curso->objetivo);
            $puntaje = 0.0;
            $razones = [];

            if (isset($frecCargo[$curso->id])) {
                $f = $frecCargo[$curso->id];
                $puntaje += self::PESO_CARGO * $f;
                $razones[] = round($f * 100) . " % de los ingresos anteriores del cargo lo tomaron ({$ingresosCargo})";
            }
            if (isset($frecArea[$curso->id])) {
                $f = $frecArea[$curso->id];
                $puntaje += self::PESO_AREA * $f;
                $razones[] = round($f * 100) . " % de los ingresos del área lo tomaron ({$ingresosArea})";
            }

            $obligatorioCargo = $curso->cargos->contains(fn ($c) => $c->id == $proceso->cargo_id && $c->pivot->es_obligatorio);
            if ($curso->categoria === 'Obligatorio' || $obligatorioCargo) {
                $puntaje += self::PESO_OBLIGATORIO;
                $razones[] = $obligatorioCargo ? 'Obligatorio para este cargo' : 'Obligatorio para todo colaborador';
            } elseif (Str::contains($texto, self::TRANSVERSALES)) {
                $puntaje += self::PESO_TRANSVERSAL;
                $razones[] = 'Cumplimiento normativo de la cooperativa';
            }

            if ($temas && Str::contains($texto, $temas)) {
                $puntaje += self::PESO_AFINIDAD;
                $razones[] = 'Afín al perfil del cargo y del área';
            }

            return (object) [
                'curso' => $curso,
                'puntaje' => $puntaje,
                'confianza' => (int) min(98, round($puntaje * 100)),
                'razones' => $razones,
            ];
        })
            ->filter(fn ($r) => $r->puntaje >= self::UMBRAL)
            ->sortByDesc('puntaje')
            ->take(self::MAXIMO)
            ->values();

        return [
            'cursos' => $resultado,
            'ingresos_cargo' => $ingresosCargo,
            'ingresos_area' => $ingresosArea,
        ];
    }

    /**
     * Frecuencia de cada curso en solicitudes de Formación anteriores
     * de procesos con el mismo cargo o área.
     *
     * @return array{0: array<int, float>, 1: int}
     */
    private function frecuencias(string $campo, $valor, $procesoId, ?int $excluirSolicitudId): array
    {
        if (!$valor) {
            return [[], 0];
        }

        $solicitudes = Solicitud::where('tipo', 'Formación')
            ->when($excluirSolicitudId, fn ($q) => $q->where('id', '!=', $excluirSolicitudId))
            ->whereHas('proceso', fn ($q) => $q->where($campo, $valor)->where('id', '!=', $procesoId))
            ->whereHas('cursos')
            ->with('cursos')
            ->get();

        $total = $solicitudes->pluck('proceso_ingreso_id')->unique()->count();
        if ($total === 0) {
            return [[], 0];
        }

        $conteo = [];
        foreach ($solicitudes as $s) {
            foreach ($s->cursos as $c) {
                $conteo[$c->id][$s->proceso_ingreso_id] = true;
            }
        }

        return [array_map(fn ($procesos) => count($procesos) / $total, $conteo), $total];
    }

    private function temasAfines(string $perfil): array
    {
        $temas = [];
        foreach (self::AFINIDADES as $patron => $palabras) {
            if (preg_match('/' . $patron . '/', $perfil)) {
                $temas = array_merge($temas, $palabras);
            }
        }
        return array_values(array_unique($temas));
    }

    private function normalizar(?string $texto): string
    {
        return Str::lower(Str::ascii((string) $texto));
    }
}
