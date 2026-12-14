<div>
    <button type="button" class="btn btn-sm bg-white btn-icon-text border ml-2 text-dark"
        wire:click="$set('open_modal', true)">
        <i class="mdi mdi-printer btn-icon-prepend"></i>
        Imprimir devoluciones
    </button>

    @if ($open_modal)
        <div class="modal-backdrop fade show"></div>
        <div class="modal fade show" id="devolucionesPdfModal" style="padding-right: 17px; display: block;" aria-modal="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="devolucionesPdfModalLabel">Imprimir devoluciones</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" wire:click="$set('open_modal', false);">×</span>
                        </button>
                    </div>
                    <form class="forms-sample" wire:submit="export">
                        <div class="modal-body">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Reporte por período</h4>
                                    <p class="card-description">Selecciona si deseas imprimir por día, mes o año.</p>

                                    <div class="form-group">
                                        <label for="devolucionesTipoReporte">Tipo de reporte</label>
                                        <select class="form-control" id="devolucionesTipoReporte" wire:model.live="tipo">
                                            <option value="dia">Por día</option>
                                            <option value="mes">Por mes</option>
                                            <option value="anio">Por año</option>
                                        </select>
                                        <x-input-error for="tipo" style="color:red"></x-input-error>
                                    </div>

                                    @if ($tipo === 'dia')
                                        <div class="form-group">
                                            <label for="devolucionesFecha">Fecha</label>
                                            <input type="date" class="form-control" id="devolucionesFecha" wire:model="fecha">
                                            <x-input-error for="fecha" style="color:red"></x-input-error>
                                        </div>
                                    @elseif ($tipo === 'mes')
                                        <div class="form-group">
                                            <label for="devolucionesMes">Mes</label>
                                            <input type="month" class="form-control" id="devolucionesMes" wire:model="mes">
                                            <x-input-error for="mes" style="color:red"></x-input-error>
                                        </div>
                                    @else
                                        <div class="form-group">
                                            <label for="devolucionesAnio">Año</label>
                                            <input type="number" min="2000" max="2100" class="form-control"
                                                id="devolucionesAnio" wire:model="anio">
                                            <x-input-error for="anio" style="color:red"></x-input-error>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                wire:click="$set('open_modal', false);">Cerrar</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                                wire:loading.class="d-none">Generar PDF</button>
                            <button class="btn btn-primary" type="button" disabled wire:loading
                                wire:target="export">
                                <span class="spinner-border spinner-border-sm" role="status"
                                    aria-hidden="true"></span>
                                Loading...
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
