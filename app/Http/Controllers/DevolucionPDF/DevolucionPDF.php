<?php

namespace App\Http\Controllers\DevolucionPDF;

use App\Http\Controllers\Controller;
use App\Services\DevolucionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Throwable;

class DevolucionPDF extends Controller
{
    protected $devolucionService;

    public function __construct(DevolucionService $devolucionService)
    {
        $this->devolucionService = $devolucionService;
    }

    public function export($tipo, $periodo)
    {
        try {
            $reporte = $this->devolucionService->reportePorPeriodo($tipo, $periodo);
        } catch (Throwable $e) {
            abort(404);
        }

        $data = [
            'title' => 'Reporte de devoluciones',
            'date' => date('d/m/Y H:i'),
            'devoluciones' => $reporte['devoluciones'],
            'subtitulo' => $reporte['subtitulo'],
        ];

        $pdf = Pdf::loadView('livewire.devoluciones.pdf.export-devoluciones', $data)
            ->setPaper('A4', 'portrait');

        return $pdf->stream('devoluciones_' . $tipo . '_' . $periodo . '.pdf');
    }
}
