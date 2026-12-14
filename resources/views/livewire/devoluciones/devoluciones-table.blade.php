<div>
    <div class="page-header flex-wrap">
        <h3 class="mb-0">Hola!, <b>{{ Auth::user()->name }}</b>
            <span class="pl-0 h6 pl-sm-2 text-muted d-inline-block">Registro de artificios devueltos dañados o descompuestos.</span>
        </h3>
        <div class="d-flex align-items-center">
            @livewire('devoluciones.pdf.export')
            @can('Stock.store')
                @livewire('devoluciones.devolucion-create')
            @endcan
            <a href="{{ route('stock_show') }}" class="btn btn-sm bg-white btn-icon-text border ml-2 text-dark">
                <i class="mdi mdi-arrow-left btn-icon-prepend"></i> Volver a Stock
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <div>
                            <h4 class="card-title mb-1">Devoluciones registradas</h4>
                            <div class="card-description">Total de artificios devueltos: <label class="badge badge-info">{{ $totalDevuelto }}</label></div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center mt-2 mt-md-0" style="gap: 10px;">
                            <div class="form-group mb-0">
                                <input type="text" class="form-control form-control-sm" placeholder="Buscar artificio..."
                                    wire:model.live.debounce.300ms="search">
                            </div>
                            <div class="form-group mb-0">
                                <input type="date" class="form-control form-control-sm" title="Filtrar por fecha de devolución"
                                    wire:model.live="filtroFecha">
                            </div>
                            @if(!empty($search) || !empty($filtroFecha))
                                <button type="button" class="btn btn-sm btn-light border" wire:click="resetFilters" title="Limpiar filtros">
                                    <i class="mdi mdi-filter-remove"></i> Limpiar
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="table-responsive" x-data="{
                        confirmarEliminacion(id, nombre) {
                            if (typeof Swal === 'undefined') {
                                if (window.confirm('¿Estás seguro de eliminarlo?')) {
                                    $wire.delete(id);
                                }
                                return;
                            }

                            Swal.fire({
                                title: '¿Estás seguro de eliminarlo?',
                                text: nombre
                                    ? 'Se eliminará la devolución del artificio: ' + nombre
                                    : 'Se eliminará esta devolución de forma permanente.',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#d33',
                                cancelButtonColor: '#6c757d',
                                confirmButtonText: 'Eliminar',
                                cancelButtonText: 'Cancelar',
                                reverseButtons: true
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    $wire.delete(id);
                                }
                            });
                        }
                    }">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre del artificio</th>
                                    <th>Cantidad</th>
                                    <th>Fecha de devolución</th>
                                    <th>Causa</th>
                                    <th>Retiro relacionado</th>
                                    <th>Registrado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($devoluciones as $devolucion)
                                    @php
                                        $retiro = $devolucion->retiro;
                                        $destino = $retiro?->coordinacion?->name_coordinacion
                                            ?? $retiro?->beneficiario?->nombre
                                            ?? $retiro?->jornada?->descripcion
                                            ?? $retiro?->ente?->descripcion;
                                    @endphp
                                    <tr wire:key="devolucion-{{ $devolucion->id }}">
                                        <td class="py-1">{{ $devolucion->id }}</td>
                                        <td>{{ $devolucion->artificio?->name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge badge-info text-white ml-3 rounded">{{ $devolucion->cantidad }}</span>
                                        </td>
                                        <td>{{ $devolucion->fecha ? $devolucion->fecha->format('d/m/Y') : '—' }}</td>
                                        <td>{{ $devolucion->causa }}</td>
                                        <td>
                                            @if ($retiro)
                                                <span class="badge badge-secondary">Retiro #{{ $retiro->id }}</span>
                                                <div class="text-muted small">{{ $destino ?? 'Sin destino registrado' }}</div>
                                            @else
                                                <span class="text-muted">Sin retiro asociado</span>
                                            @endif
                                        </td>
                                        <td>{{ $devolucion->created_at ? $devolucion->created_at->format('d/m/Y H:i') : '—' }}</td>
                                        <td class="text-center">
                                            @can('Stock.destroy')
                                                <span class="dropdown dropleft d-inline-block">
                                                    <span id="dropdownDevolucionMenu{{ $devolucion->id }}"
                                                        data-toggle="dropdown" role="button"
                                                        aria-haspopup="true" aria-expanded="false"
                                                        title="Más opciones">
                                                        <span><i class="mdi mdi-dots-vertical"
                                                                style="cursor: pointer"></i></span>
                                                    </span>
                                                    <span class="dropdown-menu"
                                                        aria-labelledby="dropdownDevolucionMenu{{ $devolucion->id }}">
                                                        <a class="dropdown-item"
                                                            wire:click="edit({{ $devolucion->id }})"
                                                            style="cursor: pointer">Editar</a>
                                                        <a class="dropdown-item"
                                                            data-id="{{ $devolucion->id }}"
                                                            data-name="{{ $devolucion->artificio?->name ?? '' }}"
                                                            x-on:click="confirmarEliminacion(Number($el.dataset.id), $el.dataset.name)"
                                                            style="cursor: pointer">Eliminar</a>
                                                    </span>
                                                </span>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="mdi mdi-alert-circle-outline mr-1"></i> No se encontraron devoluciones registradas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        @if ($devoluciones->hasPages())
                            <div class="mt-3">
                                {{ $devoluciones->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($open_edit)
        <div class="modal-backdrop fade show"></div>
        <div class="modal fade show" id="devolucionEditModal" style="padding-right: 17px; display: block;" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="devolucionEditModalLabel">Editar devolución</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true" wire:click="$set('open_edit', false);">×</span>
                        </button>
                    </div>
                    <form class="forms-sample" wire:submit="update">
                        <div class="modal-body">
                            <div class="card mb-0">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="devolucionEditArtificio">Selecciona el artificio</label>
                                        <select class="form-control" id="devolucionEditArtificio" wire:model="artificio_id">
                                            <option value="">Seleccionar</option>
                                            @foreach ($artificios as $artificio)
                                                <option value="{{ $artificio->id }}">{{ $artificio->name }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error for="artificio_id" style="color:red"></x-input-error>
                                    </div>

                                    <div class="form-group">
                                        <label for="devolucionEditRetiro">Retiro relacionado <span class="text-muted">(opcional)</span></label>
                                        <select class="form-control" id="devolucionEditRetiro" wire:model="retiro_id">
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
                                            <label for="devolucionEditFecha">Fecha de devolución</label>
                                            <input type="date" class="form-control" id="devolucionEditFecha" wire:model="fecha">
                                            <x-input-error for="fecha" style="color:red"></x-input-error>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="devolucionEditCantidad">Cantidad</label>
                                            <input type="number" min="1" class="form-control" id="devolucionEditCantidad"
                                                wire:model="cantidad" placeholder="Cantidad devuelta">
                                            <x-input-error for="cantidad" style="color:red"></x-input-error>
                                        </div>
                                    </div>

                                    <div class="form-group mb-0">
                                        <label for="devolucionEditCausa">Causa</label>
                                        <textarea class="form-control" id="devolucionEditCausa" rows="3" wire:model="causa"
                                            placeholder="Describe el daño o desperfecto"></textarea>
                                        <x-input-error for="causa" style="color:red"></x-input-error>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                wire:click="$set('open_edit', false);">Close</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled"
                                wire:loading.class="d-none">Guardar cambios</button>
                            <button class="btn btn-primary" type="button" disabled wire:loading
                                wire:target="update">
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
