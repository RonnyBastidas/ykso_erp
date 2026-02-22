@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">{{ $receta_preparacion->nombre }}</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('receta.index') }}">Recetas</a>
                </li>

                <li class="breadcrumb-item active">
                    <a href="{{ route('receta.show', $receta_preparacion->receta) }}">{{ $receta_preparacion->receta->nombre }}
                    </a>
                </li>

                <li class="breadcrumb-item active">{{ $receta_preparacion->nombre }}</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Editando preparación</h3>
                </div>

                <form action="{{ route('receta.preparacion.update', $receta_preparacion) }}" method="POST">
                    @method('PUT')
                    @csrf

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="orden">Orden</label>
                                    <input type="number" class="form-control form-control-border" id="orden"
                                        name="orden" min="1" required
                                        value="{{ old('orden', $receta_preparacion->orden) }}">
                                </div>
                            </div>

                            <div class="col-md-10">
                                <div class="form-group">
                                    <label for="nombre">Nombre</label>
                                    <input type="text" class="form-control form-control-border" id="nombre"
                                        name="nombre" maxlength="100" required
                                        value="{{ old('nombre', $receta_preparacion->nombre) }}">
                                </div>
                            </div>

                        </div>

                        <div class="form-group">
                            <label for="preparacion">Preparación</label>
                            <textarea class="form-control" rows="20" id="preparacion" name="preparacion" maxlength="2000" required>{{ old('preparacion', $receta_preparacion->preparacion) }}</textarea>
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
                    <p>¿Estás seguro de que deseas borrar la preparación <strong>{{ $receta_preparacion->nombre }}</strong>?
                    </p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('receta.preparacion.destroy', $receta_preparacion) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Si</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
