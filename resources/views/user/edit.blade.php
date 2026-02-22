@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Editar usuario</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item">
                    <a href="{{ route('empresa.index') }}">Panel de control</a>
                </li>
                <li class="breadcrumb-item active">{{ $usuario->name }}</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Editando usuario {{ $usuario->name }}</h3>
                </div>

                <form action="{{ route('user.update', $usuario) }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Nombre</label>
                            <input type="text" class="form-control form-control-border" id="name" name="name"
                                maxlength="100" required value="{{ old('name', $usuario->name) }}">
                        </div>

                        <div class="form-group">
                            <label for="password">Nueva contraseña </label>
                            <input type="password" class="form-control form-control-border" id="password" name="password"
                                maxlength="250" placeholder="Dejar vacío para mantener la actual.">
                        </div>

                        <div class="form-group">
                            <label for="permisos">Permisos</label>
                            <div class="select2-primary">
                                <select class="select2" multiple="multiple" data-placeholder="Selecciona los permisos"
                                    required name="permisos[]" id="permisos" data-dropdown-css-class="select2-primary"
                                    style="width: 100%;">

                                    @foreach ($permisos as $permiso)
                                        <option value="{{ $permiso->id }}"
                                            {{ $usuario->permisoExists($permiso->id) ? 'selected' : '' }}>
                                            {{ $permiso->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="button" class="btn btn-danger " data-toggle="modal" data-target="#modal-delete">
                            Borrar
                        </button>
                        <button type="submit" class="btn btn-primary float-right">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL PARA BORRAR --}}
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
                    <p>¿Estás seguro de que deseas borrar a <strong>{{ $usuario->name }}</strong>?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('user.destroy', $usuario) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Si</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        //Initialize Select2 Elements
        $('.select2').select2()

        //Initialize Select2 Elements
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        })
    </script>
@endsection
