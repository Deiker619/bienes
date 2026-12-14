<?php

namespace App\Livewire\Devoluciones;

use App\Models\Artificio;
use App\Models\Devolucion;
use App\Services\DevolucionService;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class DevolucionesTable extends Component
{
    use WithPagination;

    public $search = '';
    public $filtroFecha = '';

    public $open_edit = false;
    public $edit_id, $artificio_id, $retiro_id, $cantidad, $fecha, $causa;

    protected $paginationTheme = 'bootstrap';
    protected $devolucionService;

    public function boot(DevolucionService $devolucionService)
    {
        $this->devolucionService = $devolucionService;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFiltroFecha()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'filtroFecha']);
        $this->resetPage();
    }

    #[On('devolucionAdded')]
    public function refrescarTabla()
    {
        $this->resetPage();
    }

    public function edit($id)
    {
        if (!auth()->user()?->can('Stock.destroy')) {
            $this->dispatch('error', 'No tienes permiso para editar devoluciones');
            return;
        }

        $registro = Devolucion::find($id);

        if (!$registro) {
            $this->dispatch('error', 'La devolución no existe o ya fue eliminada');
            return;
        }

        $this->edit_id = $registro->id;
        $this->artificio_id = $registro->artificio_id;
        $this->retiro_id = $registro->retiro_id;
        $this->cantidad = $registro->cantidad;
        $this->fecha = $registro->fecha ? $registro->fecha->toDateString() : null;
        $this->causa = $registro->causa;
        $this->resetValidation();
        $this->open_edit = true;
    }

    public function update()
    {
        if (!auth()->user()?->can('Stock.destroy')) {
            $this->dispatch('error', 'No tienes permiso para editar devoluciones');
            return;
        }

        $this->validate([
            'artificio_id' => 'required|exists:artificios,id',
            'retiro_id' => 'nullable|exists:retiros,id',
            'cantidad' => 'required|integer|min:1',
            'fecha' => 'required|date',
            'causa' => 'required|string|max:1000',
        ]);

        try {
            $registro = Devolucion::find($this->edit_id);

            if (!$registro) {
                $this->dispatch('error', 'La devolución no existe o ya fue eliminada');
                return;
            }

            $this->devolucionService->actualizar($registro, [
                'artificio_id' => $this->artificio_id,
                'retiro_id' => $this->retiro_id ?: null,
                'cantidad' => $this->cantidad,
                'fecha' => $this->fecha,
                'causa' => $this->causa,
            ]);
        } catch (ValidationException $e) {
            foreach ($e->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }
            return;
        } catch (\Throwable $th) {
            $this->dispatch('error', 'No se pudo actualizar la devolución');
            return;
        }

        $this->open_edit = false;
        $this->reset(['edit_id', 'artificio_id', 'retiro_id', 'cantidad', 'fecha', 'causa']);
        $this->resetValidation();
        $this->dispatch('artificioAdded', 'Se modificó la devolución');
    }

    public function delete($id)
    {
        if (!auth()->user()?->can('Stock.destroy')) {
            $this->dispatch('error', 'No tienes permiso para eliminar devoluciones');
            return;
        }

        $registro = Devolucion::find($id);

        if (!$registro) {
            $this->dispatch('error', 'La devolución no existe o ya fue eliminada');
            return;
        }

        $registro->delete();

        if ($this->open_edit && (int) $this->edit_id === (int) $id) {
            $this->open_edit = false;
        }

        $this->dispatch('artificioAdded', 'Devolución eliminada');
    }

    public function render()
    {
        $query = $this->devolucionService->consulta($this->search, $this->filtroFecha);
        $totalDevuelto = $query->clone()->sum('cantidad');
        $devoluciones = $query->clone()
            ->latest('fecha')
            ->latest('id')
            ->paginate(10);

        if ($devoluciones->isEmpty() && $devoluciones->currentPage() > 1) {
            $this->setPage($devoluciones->lastPage());
            $devoluciones = $query->clone()
                ->latest('fecha')
                ->latest('id')
                ->paginate(10);
        }

        $artificios = $this->open_edit
            ? Artificio::select('id', 'name')->orderBy('name', 'asc')->get()
            : collect();

        $retiros = $this->open_edit
            ? $this->devolucionService->retirosDisponibles()
            : collect();

        return view('livewire.devoluciones.devoluciones-table', compact('devoluciones', 'totalDevuelto', 'artificios', 'retiros'));
    }
}
