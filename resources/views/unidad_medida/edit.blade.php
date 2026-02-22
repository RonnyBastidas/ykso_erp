@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">{{ $unidad_medida->nombre }}</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('unidad_medida.index') }}">Unidades de medida</a>
                </li>
                <li class="breadcrumb-item active">{{ $unidad_medida->nombre }}</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Editando unidad de medida</h3>
                </div>

                <form action="{{ route('unidad_medida.update', $unidad_medida) }}" method="POST">
                    @method('PUT')
                    @csrf

                    <div class="card-body">
                        <div class="form-group">
                            <label for="nombre">Nombre de unidad de medida</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre', $unidad_medida->nombre ?? '') }}">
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
                    <p>¿Estás seguro de que deseas borrar la categoría <strong>{{ $unidad_medida->nombre }}</strong>?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('unidad_medida.destroy', $unidad_medida) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Si</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
