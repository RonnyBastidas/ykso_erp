@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Recetas</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Recetas</li>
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
                        <a class="btn btn-primary" data-toggle="modal" data-target="#modal-receta-create">Crear receta</a>

                        @if (session()->has('receta'))
                            <a class="btn btn-danger" href="{{ route('receta.productos') }}">Receta sin terminar.</a>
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
                                <th>Nombre</th>
                                <th>Nº Pasos</th>
                                <th>Productos</th>
                                <th>Precio compra</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recetas as $receta)
                                <tr>
                                    <td>
                                        <a href="{{ route('receta.show', $receta) }}">
                                            {{ $receta->nombre }}
                                        </a>
                                    </td>
                                    <td>
                                        {{ $receta->receta_preparaciones->count() }}
                                    </td>
                                    <td>
                                        {{ $receta->receta_productos->count() }}
                                    </td>
                                    <td>{{ $receta->precio_compra_con_impuesto }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- MODAL PARA CREAR RECETA  --}}
    <div class="modal fade" id="modal-receta-create" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-sm">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h3 class="card-title">Creando receta</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('receta.store1') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre">Nombre de la receta</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre') }}">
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
