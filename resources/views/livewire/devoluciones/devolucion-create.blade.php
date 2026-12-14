<div>
    <button type="button" class="btn btn-sm bg-success btn-icon-text text-white border ml-3"
        wire:click="$set('open_modal', true)">
        <i class="mdi mdi-backup-restore btn-icon-prepend"></i>
        Registrar devolución
    </button>

    @if ($open_modal)
        <!-- Modal -->
        <div class="modal-backdrop fade show"></div>
        <div class="modal fade show" id="devolucionModal" style="padding-right: 17px; display: block;" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="devolucionModalLabel">Registrar devolución</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" wire:click="$set('open_modal', false);">×</span>
                        </button>
                    </div>
                    <form class="forms-sample" wire:submit="store">
                        <div class="modal-body">
                            <div class="card mb-0">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="devolucionArtificio">Selecciona el artificio</label>
                                        <select class="form-control" id="devolucionArtificio" wire:model="artificio_id">
                                            <option value="" selected>Seleccionar</option>
                                            @foreach ($artificios as $artificio)
                                                <option value="{{ $artificio->id }}">{{ $artificio->name }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error for="artificio_id" style="color:red"></x-input-error>
                                    </div>

                                    <div class="form-group">
                                        <label for="devolucionRetiro">Retiro relacionado <span class="text-muted">(opcional)</span></label>
                                        <select class="form-control" id="devolucionRetiro" wire:model="retiro_id">
                                            <option value="">Sin retiro asociado</option>
                                            @foreach ($retiros as $retiro)
                                                @php
                                                    $destino = $retiro->coordinacion?->name_coordinacion
                                                        ?? $retiro->beneficiario?->nombre
                                                        ?? $retiro->jornada?->descripcion
                                                        ?? $retiro->ente?->descripcion;
                                                @endphp
                                                <option value="{{ $retiro->id }}">
                                                    Retiro #{{ $retiro->id }} - {{ $destino ?? 'Sin destino' }}
                                                    ({{ $retiro->created_at?->format('d/m/Y') }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <x-input-error for="retiro_id" style="color:red"></x-input-error>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="devolucionFecha">Fecha de devolución</label>
                                            <input type="date" class="form-control" id="devolucionFecha" wire:model="fecha">
                                            <x-input-error for="fecha" style="color:red"></x-input-error>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="devolucionCantidad">Cantidad</label>
                                            <input type="number" min="1" class="form-control" id="devolucionCantidad"
                                                wire:model="cantidad" placeholder="Cantidad devuelta">
                                            <x-input-error for="cantidad" style="color:red"></x-input-error>
                                        </div>
                                    </div>

                                    <div class="form-group mb-0">
                                        <label for="devolucionCausa">Causa</label>
                                        <textarea class="form-control" id="devolucionCausa" rows="3" wire:model="causa"
                                            placeholder="Describe el daño o desperfecto"></textarea>
                                        <x-input-error for="causa" style="color:red"></x-input-error>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                wire:click="$set('open_modal', false);">Close</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                                wire:loading.class="d-none">Guardar</button>
                            <button class="btn btn-primary" type="button" disabled wire:loading
                                wire:target="store">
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
