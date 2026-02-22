@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Facturas</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    Facturas
                </li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="btn-group">

                        <a class="btn btn-primary" href="{{ route('factura.createStep1') }}">Crear nueva factura</a>

                        @if (session()->has('factura'))
                            <a class="btn btn-danger" href="{{ route('factura.createStep2') }}">Factura sin terminar.</a>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-body">
                    <table id="indextable" class="table table-borderless table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Nª Factura</th>
                                <th>Fecha emisión</th>
                                <th>Importe base</th>
                                <th>Impuestos</th>
                                <th>Importe total</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($facturas as $factura)
                                <tr>
                                    <td>
                                        <a href="{{ route('factura.show', $factura) }}">
                                            {{ $factura->numero_factura }}
                                        </a>
                                    </td>
                                    <td>{{ $factura->fecha_emision }}</td>
                                    <td>{{ $factura->importe_base }}</td>
                                    <td>{{ $factura->impuestos }}</td>
                                    <td>{{ $factura->importe_total }}</td>
                                    <td>{{ $factura->estado }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('script')
    <script>
        $(function() {
            $("#indextable").DataTable({
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
                "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"],
                language: {
                    search: "Buscar:",
                    lengthMenu: "Mostrar _MENU_ registros",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "No hay registros disponibles",
                    infoFiltered: "(filtrado de _MAX_ registros totales)",
                    paginate: {
                        first: "Primero",
                        last: "Último",
                        next: "Siguiente",
                        previous: "Anterior"
                    },
                    zeroRecords: "No se encontraron coincidencias",
                    emptyTable: "No hay datos disponibles en la tabla"
                }
            }).buttons().container().appendTo('#indextable_wrapper .col-md-6:eq(0)');
        });
    </script>
@endsection
