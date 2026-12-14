<div>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }

        .nota-title img {
            width: 116%;
            max-width: none;
            height: auto;
            display: block;
            margin-left: -8%;
            position: relative;
            top: -30px;
        }

        .table-container {
            width: 100%;
            margin: 0 auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: left;
            vertical-align: middle;
            word-wrap: break-word;
        }

        th {
            background-color: #f2f2f2;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0 0 10px 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .header p {
            margin: 3px 0;
            font-size: 12px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-weight-bold {
            font-weight: bold;
        }
    </style>

    <div class="nota-title">
        <img src="assets/images/cintillo2.png" alt="">
    </div>

    <div class="header">
        <h1>Reporte de Devoluciones</h1>
        @if(isset($subtitulo) && $subtitulo)
            <p><strong>Detalle:</strong> {{ $subtitulo }}</p>
        @endif
        <p><strong>Fecha de emisión:</strong> {{ date('d/m/Y H:i') }}</p>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;" class="text-center">ID</th>
                    <th>Nombre del Artificio</th>
                    <th style="width: 90px;" class="text-center">Cantidad</th>
                    <th style="width: 110px;" class="text-center">Fecha</th>
                    <th>Causa</th>
                    <th style="width: 170px;">Retiro / Destino</th>
                </tr>
            </thead>
            <tbody>
                @php $sumaTotal = 0; @endphp
                @forelse ($devoluciones as $devolucion)
                    @php
                        $retiro = $devolucion->retiro;
                        $destino = $retiro?->coordinacion?->name_coordinacion
                            ?? $retiro?->beneficiario?->nombre
                            ?? $retiro?->jornada?->descripcion
                            ?? $retiro?->ente?->descripcion;
                        $sumaTotal += (int) $devolucion->cantidad;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $devolucion->id }}</td>
                        <td>{{ $devolucion->artificio?->name ?? 'N/A' }}</td>
                        <td class="text-center font-weight-bold">{{ $devolucion->cantidad }}</td>
                        <td class="text-center">{{ $devolucion->fecha ? $devolucion->fecha->format('d/m/Y') : '—' }}</td>
                        <td>{{ $devolucion->causa }}</td>
                        <td>
                            @if ($retiro)
                                Retiro #{{ $retiro->id }}<br>
                                <span>{{ $destino ?? 'Sin destino registrado' }}</span>
                            @else
                                Sin retiro asociado
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No se encontraron devoluciones en el período seleccionado.</td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($devoluciones) > 0)
                <tfoot>
                    <tr style="background-color: #e9ecef;">
                        <td colspan="2" class="text-right font-weight-bold">
                            Total de Artificios Devueltos:
                        </td>
                        <td colspan="4" class="text-center font-weight-bold" style="font-size: 13px;">
                            {{ $sumaTotal }} ({{ count($devoluciones) }} registros)
                        </td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
