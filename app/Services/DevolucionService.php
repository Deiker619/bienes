<?php

namespace App\Services;

use App\Models\Devolucion;
use App\Models\retiro;
use App\Models\Retiro_artificio;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class DevolucionService
{
    /**
     * Registra una devolución de un artificio dañado o descompuesto.
     * No modifica el stock: las unidades devueltas no están aptas para entregar.
     */
    public function registrar(array $data): Devolucion
    {
        return DB::transaction(function () use ($data) {
            $this->validarRetiroOpcional($data);

            return Devolucion::create([
                'artificio_id' => $data['artificio_id'],
                'retiro_id' => $data['retiro_id'] ?? null,
                'cantidad' => (int) $data['cantidad'],
                'fecha' => $data['fecha'],
                'causa' => $data['causa'],
            ]);
        });
    }

    /**
     * Actualiza una devolución existente.
     * No modifica el stock: las unidades devueltas no están aptas para entregar.
     */
    public function actualizar(Devolucion $devolucion, array $data): Devolucion
    {
        return DB::transaction(function () use ($devolucion, $data) {
            $this->validarRetiroOpcional($data, $devolucion->id);

            $devolucion->update([
                'artificio_id' => $data['artificio_id'],
                'retiro_id' => $data['retiro_id'] ?? null,
                'cantidad' => (int) $data['cantidad'],
                'fecha' => $data['fecha'],
                'causa' => $data['causa'],
            ]);

            return $devolucion;
        });
    }

    /**
     * Consulta base para el listado de devoluciones.
     */
    public function consulta(string $search = '', ?string $fecha = null)
    {
        $query = Devolucion::with([
            'artificio:id,name',
            'retiro:id,lugar_destino,beneficiario_id,jornada_id,ente_id,created_at',
            'retiro.beneficiario:id,nombre',
            'retiro.coordinacion:id,name_coordinacion',
            'retiro.jornada:id,descripcion',
            'retiro.ente:id,descripcion',
        ]);

        if ($search !== '') {
            $searchTerm = '%' . $search . '%';
            $query->whereHas('artificio', function ($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm);
            });
        }

        if (!empty($fecha)) {
            $query->whereDate('fecha', $fecha);
        }

        return $query;
    }

    /**
     * Obtiene las devoluciones de un día, mes o año para el reporte PDF.
     */
    public function reportePorPeriodo(string $tipo, string $periodo): array
    {
        $query = Devolucion::with([
            'artificio:id,name',
            'retiro:id,lugar_destino,beneficiario_id,jornada_id,ente_id,created_at',
            'retiro.beneficiario:id,nombre',
            'retiro.coordinacion:id,name_coordinacion',
            'retiro.jornada:id,descripcion',
            'retiro.ente:id,descripcion',
        ]);

        $fecha = Carbon::parse($periodo);

        switch ($tipo) {
            case 'dia':
                $query->whereDate('fecha', $fecha->toDateString());
                $subtitulo = 'Día: ' . $fecha->format('d/m/Y');
                break;

            case 'mes':
                $query->whereBetween('fecha', [
                    $fecha->copy()->startOfMonth()->toDateString(),
                    $fecha->copy()->endOfMonth()->toDateString(),
                ]);
                $subtitulo = 'Mes: ' . $fecha->format('m/Y');
                break;

            case 'anio':
                $query->whereYear('fecha', $fecha->year);
                $subtitulo = 'Año: ' . $fecha->format('Y');
                break;

            default:
                throw new InvalidArgumentException('Tipo de reporte inválido.');
        }

        return [
            'devoluciones' => $query->orderBy('fecha')->orderBy('id')->get(),
            'subtitulo' => $subtitulo,
        ];
    }

    /**
     * Retiros disponibles para asociar opcionalmente a una devolución.
     */
    public function retirosDisponibles()
    {
        return retiro::query()
            ->with([
                'beneficiario:id,nombre',
                'coordinacion:id,name_coordinacion',
                'jornada:id,descripcion',
                'ente:id,descripcion',
            ])
            ->select('id', 'lugar_destino', 'beneficiario_id', 'jornada_id', 'ente_id', 'created_at')
            ->latest()
            ->get();
    }

    /**
     * Valida que la devolución corresponda a un artificio retirado y que
     * no se devuelva más cantidad de la pendiente por ese retiro.
     */
    private function validarRetiroOpcional(array $data, ?int $ignorarDevolucionId = null): void
    {
        if (empty($data['retiro_id'])) {
            return;
        }

        $retiro = retiro::find($data['retiro_id']);

        if (!$retiro) {
            throw ValidationException::withMessages([
                'retiro_id' => 'El retiro seleccionado no existe.',
            ]);
        }

        $cantidadRetirada = (int) Retiro_artificio::where('retiro_id', $data['retiro_id'])
            ->where('artificio_id', $data['artificio_id'])
            ->sum('cantidad');

        if ($cantidadRetirada <= 0) {
            throw ValidationException::withMessages([
                'retiro_id' => 'El artificio seleccionado no pertenece al retiro indicado.',
            ]);
        }

        $cantidadDevuelta = (int) Devolucion::where('retiro_id', $data['retiro_id'])
            ->where('artificio_id', $data['artificio_id'])
            ->when($ignorarDevolucionId !== null, function ($query) use ($ignorarDevolucionId) {
                $query->where('id', '!=', $ignorarDevolucionId);
            })
            ->sum('cantidad');

        if (($cantidadDevuelta + (int) $data['cantidad']) > $cantidadRetirada) {
            throw ValidationException::withMessages([
                'cantidad' => 'La cantidad devuelta supera la cantidad pendiente por devolver de este retiro.',
            ]);
        }
    }
}
