@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Productos</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Productos</li>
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
                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal-create">
                            Crear manual
                        </button>

                        <button class="btn bg-olive" data-toggle="modal" data-target="#modal-producto-excel-create">
                            Descargar plantilla excel
                        </button>

                        <button class="btn btn-success" data-toggle="modal" data-target="#modal-producto-excel-create">
                            Crear con excel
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
                                <th>Categoria</th>
                                <th>Cantidad</th>
                                <th>Cantidad mín</th>
                                <th>Medida</th>
                                <th>Reposición</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($productos as $producto)
                                <tr>
                                    <td>
                                        <a href="{{ route('producto.edit', $producto) }}">
                                            {{ $producto->nombre }}
                                        </a>
                                    </td>
                                    <td>{{ $producto->categoria->nombre }}</td>
                                    <td class="{{ !$producto->estado ? 'bg-danger' : '' }}">
                                        {{ $producto->cantidad }}
                                    </td>
                                    <td>{{ $producto->cantidad_min }}</td>
                                    <td>{{ $producto->nombre_unidad_medida }}</td>
                                    <td>{{ $producto->reposicion }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="modal-create" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h3 class="card-title">Creando producto</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('producto.store') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre">Nombre del poducto</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre') }}">
                        </div>

                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <textarea class="form-control" rows="3" id="descripcion" name="descripcion" maxlength="500">{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="categoria_id">Categoría</label>
                            <select class="custom-select form-control-border" id="categoria_id" name="categoria_id"
                                required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}"
                                        {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="cantidad_min">Cantidad mínima</label>
                            <input type="number" class="form-control form-control-border" id="cantidad_min"
                                name="cantidad_min" step="0.01" min="1" required
                                value="{{ old('cantidad_min') }}">
                        </div>

                        <div class="form-group">
                            <label for="unidad_medida_id">Unidad de medida</label>
                            <select class="custom-select form-control-border" id="unidad_medida_id" name="unidad_medida_id"
                                required>
                                <option selected disabled value="">Seleccionar</option>
                                @foreach ($unidadesMedida as $unidadMedida)
                                    <option value="{{ $unidadMedida->id }}"
                                        {{ old('unidad_medida_id') == $unidadMedida->nombre ? 'selected' : '' }}>
                                        {{ $unidadMedida->nombre }}
                                    </option>
                                @endforeach

                            </select>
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
