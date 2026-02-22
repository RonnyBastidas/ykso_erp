@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Crear usuario</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item">
                    <a href="{{ route('empresa.index') }}">Panel de control</a>
                </li>
                <li class="breadcrumb-item active">Crear usuario</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Creando usuario</h3>
                </div>

                <form action="{{ route('user.store') }}" method="POST">
                    @csrf

                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Nombre</label>
                            <input type="text" class="form-control form-control-border" id="name" name="name"
                                maxlength="100" required value="{{ old('name') }}">
                        </div>

                        <div class="form-group">
                            <label for="password">Contraseña</label>
                            <input type="password" class="form-control form-control-border" id="password" name="password"
                                maxlength="250" required>
                        </div>

                        <div class="form-group">
                            <label for="permisos">Permisos</label>
                            <div class="select2-primary">
                                <select class="select2" multiple="multiple" data-placeholder="Selecciona los permisos"
                                    required name="permisos[]" id="permisos" data-dropdown-css-class="select2-primary"
                                    style="width: 100%;">
                                    @foreach ($permisos as $permiso)
                                        <option value="{{ $permiso->id }}">{{ $permiso->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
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
