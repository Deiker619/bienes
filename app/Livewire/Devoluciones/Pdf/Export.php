<?php

namespace App\Livewire\Devoluciones\Pdf;

use Livewire\Component;

class Export extends Component
{
    public $open_modal = false;
    public $tipo = 'dia';
    public $fecha, $mes, $anio;

    public function mount()
    {
        $this->fecha = now()->toDateString();
        $this->mes = now()->format('Y-m');
        $this->anio = now()->year;
    }

    public function updatedTipo()
    {
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.devoluciones.pdf.export');
    }

    public function export()
    {
        $rules = [
            'tipo' => 'required|in:dia,mes,anio',
        ];

        if ($this->tipo === 'dia') {
            $rules['fecha'] = 'required|date';
        } elseif ($this->tipo === 'mes') {
            $rules['mes'] = 'required|date_format:Y-m';
        } else {
            $rules['anio'] = 'required|integer|min:2000|max:2100';
        }

        $this->validate($rules);

        $periodo = match ($this->tipo) {
            'dia' => $this->fecha,
            'mes' => $this->mes,
            'anio' => (string) $this->anio,
        };

        return redirect()->route('devoluciones_pdf', [
            'tipo' => $this->tipo,
            'periodo' => $periodo,
        ]);
    }
}
