<?php

namespace App\Livewire\Devoluciones;

use App\Models\Artificio;
use App\Services\DevolucionService;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class DevolucionCreate extends Component
{
    public $open_modal = false;
    public $artificio_id, $retiro_id, $cantidad, $fecha, $causa;

    protected $devolucionService;

    public $rules = [
        'artificio_id' => 'required|exists:artificios,id',
        'retiro_id' => 'nullable|exists:retiros,id',
        'cantidad' => 'required|integer|min:1',
        'fecha' => 'required|date',
        'causa' => 'required|string|max:1000',
    ];

    public function boot(DevolucionService $devolucionService)
    {
        $this->devolucionService = $devolucionService;
    }

    public function mount()
    {
        $this->fecha = now()->toDateString();
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function render()
    {
        $artificios = Artificio::select('id', 'name')->orderBy('name', 'asc')->get();
        $retiros = $this->devolucionService->retirosDisponibles();

        return view('livewire.devoluciones.devolucion-create', compact('artificios', 'retiros'));
    }

    public function store()
    {
        if (!auth()->user()?->can('Stock.store')) {
            $this->dispatch('error', 'No tienes permiso para registrar devoluciones');
            return;
        }

        $this->validate();

        try {
            $this->devolucionService->registrar([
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
            $this->dispatch('error', 'No se pudo registrar la devolución');
            return;
        }

        $this->dispatch('devolucionAdded');
        $this->dispatch('artificioAdded', 'Se registró la devolución correctamente');
        $this->reset(['artificio_id', 'retiro_id', 'cantidad', 'causa']);
        $this->fecha = now()->toDateString();
        $this->resetValidation();
        $this->open_modal = false;
    }
}
