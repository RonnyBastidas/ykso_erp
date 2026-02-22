@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0"><b>{{ $producto->nombre }}</b> <small>({{ $producto->categoria->nombre }})</small></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('producto.index') }}">Productos</a>
                </li>
                <li class="breadcrumb-item active">{{ $producto->nombre }}</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Editando producto</h3>
                </div>

                <form action="{{ route('producto.update', $producto) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <div class="form-group">
                            <label for="nombre">Nombre del poducto</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre', $producto->nombre ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <textarea class="form-control" rows="3" id="descripcion" name="descripcion" maxlength="500">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="categoria_id">Categoría</label>
                            <select class="custom-select form-control-border" id="categoria_id" name="categoria_id"
                                required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}"
                                        {{ old('categoria_id', $producto->categoria_id ?? '') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Cantidad</label>
                            <input type="number" class="form-control form-control-border" step="0.01" min="1"
                                required disabled value="{{ $producto->cantidad }}">
                        </div>

                        <div class="form-group">
                            <label for="cantidad_min">Cantidad mínima</label>
                            <input type="number" class="form-control form-control-border" id="cantidad_min"
                                name="cantidad_min" step="0.01" min="1" required
                                value="{{ old('cantidad_min', $producto->cantidad_min ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="unidad_medida_id">Unidad de medida</label>
                            <select class="custom-select form-control-border" id="unidad_medida_id" name="unidad_medida_id"
                                required>
                                {{-- <option selected disabled value="">{{$producto->nombre_unidad_medida}}</option> --}}

                                @foreach ($unidadesMedida as $unidadMedida)
                                    <option value="{{ $unidadMedida->id }}"
                                        {{ old('unidad_medida_id', $producto->nombre_unidad_medida ?? '') == $unidadMedida->nombre ? 'selected' : '' }}>
                                        {{ $unidadMedida->nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="button" class="btn btn-danger " data-toggle="modal" data-target="#modal-delete">
                            Borrar
                        </button>
                        <button type="submit" class="btn btn-primary float-right">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-delete">
        <div class="modal-dialog">
            <div class="modal-content bg-default">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmar eliminación</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas borrar el producto <strong>{{ $producto->nombre }}</strong>?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('producto.destroy', $producto) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Si</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
