<?php
// Archivo que contiene la clase Livewire para mostrar el historial de stock
namespace App\Livewire\Stock;

use App\Models\StockHistorial;
use Livewire\Component;
use Livewire\WithPagination;

class StockHistorialTable extends Component
{
    use WithPagination;

    public $search = '';
    public $filtroFecha = '';

    protected $paginationTheme = 'bootstrap';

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

    public function delete($id)
    {
        if (!auth()->user()?->can('Stock.destroy')) {
            $this->dispatch('error', 'No tienes permiso para eliminar registros del historial');
            return;
        }

        $registro = StockHistorial::find($id);

        if (!$registro) {
            $this->dispatch('error', 'El registro no existe o ya fue eliminado');
            return;
        }

        $registro->delete();
        $this->dispatch('artificioAdded', 'Registro eliminado del historial');
    }

    public function render()
    {
        $query = StockHistorial::with('artificio:id,name');

        if (!empty($this->search)) {
            $searchTerm = '%' . $this->search . '%';
            $query->whereHas('artificio', function ($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm);
            });
        }

        if (!empty($this->filtroFecha)) {
            $query->whereDate('created_at', $this->filtroFecha);
        }

        $totalAgregado = $query->clone()->sum('cantidad');
        $historial = $query->clone()->latest()->paginate(10);

        if ($historial->isEmpty() && $historial->currentPage() > 1) {
            $this->setPage($historial->lastPage());
            $historial = $query->clone()->latest()->paginate(10);
        }

        return view('livewire.stock.stock-historial-table', compact('historial', 'totalAgregado'));
    }
}
