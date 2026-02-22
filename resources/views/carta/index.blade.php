@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Carta</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Carta</li>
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

                        <a class="btn btn-primary" href="{{ route('carta.tipo.index') }}">
                            Ver tipos creados
                        </a>

                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal-tipo-create">
                            Crear tipo
                        </button>

                        <button class="btn btn-success" data-toggle="modal" data-target="#modal-carta-create">
                            Crear elemento carta
                        </button>
                    </div>

                    <!--MOBIL-->
                    <div class="btn-group-vertical w-100 d-md-none">
                        <button class="btn btn-success" data-toggle="modal" data-target="#modal-carta-create">
                            Crear elemento carta
                        </button>

                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal-tipo-create">
                            Crear tipo
                        </button>

                        <a class="btn btn-primary" href="{{ route('carta.tipo.index') }}">
                            Ver tipos creados
                        </a>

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
                                <th class="text-center">Activo</th>
                                <th>Nombre</th>
                                <th>Nombre comercial</th>
                                <th>Tipo</th>
                                <th class="text-center">Precio de venta</th>
                                <th class="text-center">Ganancia Neta</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($carta as $carta_elemento)
                                <tr class="clickable-row" data-href="{{ route('carta.edit', $carta_elemento) }}">
                                    <td class="text-center">{{ $carta_elemento->es_activo }}</td>
                                    <td>
                                        {{ $carta_elemento->nombre }}
                                    </td>
                                    <td>
                                        {{ $carta_elemento->nombre_comercial }}
                                    </td>
                                    <td>{{ $carta_elemento->carta_tipo->nombre }}</td>
                                    <td class="text-center">{{ $carta_elemento->precio_venta_con_impuesto }}</td>
                                    <td class="text-center">{{ $carta_elemento->ganancia_neta }}</td>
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

    {{-- MODAL PARA CREAR ELEMENTO  --}}
    <div class="modal fade" id="modal-carta-create" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h3 class="card-title">Creando elemento carta</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('carta.store.1') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre') }}">
                        </div>

                        <div class="form-group">
                            <label for="nombre_comercial">Nombre comercial</label>
                            <input type="text" class="form-control form-control-border" id="nombre_comercial"
                                name="nombre_comercial" maxlength="100" required value="{{ old('nombre_comercial') }}">
                        </div>

                        <div class="form-group">
                            <label for="tipo_id">Tipo</label>
                            <select class="custom-select form-control-border" id="tipo_id" name="tipo_id" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($tipos as $tipo)
                                    <option value="{{ $tipo->id }}"
                                        {{ old('tipo_id') == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Continuar</button>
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
