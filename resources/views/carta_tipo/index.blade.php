@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Carta</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('carta.index') }}">Carta</a>
                </li>
                <li class="breadcrumb-item active">Tipos</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!--DESKTOP-->
                    <div class="btn-group d-none d-md-inline-flex">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal-tipo-create">
                            Crear tipo
                        </button>
                    </div>

                    <!--MOBIL-->
                    <div class="btn-group-vertical w-100 d-md-none">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal-tipo-create">
                            Crear tipo
                        </button>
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
                                <th>Nombre</th>
                                <th class="text-center">Nº de elementos</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tipos as $tipo)
                                <tr>
                                    <td>
                                        {{ $tipo->nombre }}
                                    </td>
                                    <td class="text-center">{{ $tipo->cartas->count() }}</td>
                                    <td class="text-center">
                                        @if ($tipo->cartas->count() == 0)
                                            <a class="btn btn-sm btn-danger" href="{{ route('carta.tipo.destroy', $tipo) }}">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- MODAL PARA CREAR CARTA TIPO --}}
    <div class="modal fade" id="modal-tipo-create" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h3 class="card-title">Creando tipo</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('carta.tipo.store') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre') }}">
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>

                </form>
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
                "buttons": ["copy", "csv", "excel", "pdf", "print"],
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

    <script>
        document.querySelectorAll('.clickable-row').forEach(row => {
            row.addEventListener('click', () => {
                window.location = row.dataset.href
            })
        })
    </script>
@endsection
