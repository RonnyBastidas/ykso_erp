@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Editar datos generales</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item">
                    <a href="{{ route('home.index') }}">Home</a>
                </li>
                <li class="breadcrumb-item active">
                    <a href="{{ route('empresa.index') }}">Panel de control</a>
                </li>
                <li class="breadcrumb-item active">Editar datos generales</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Editando datos generales</h3>
                </div>

                <form action="{{ route('empresa.update', $empresa) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre', $empresa->nombre ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="cifnif">CIF / NIF</label>
                            <input type="text" class="form-control form-control-border" id="cifnif" name="cifnif"
                                maxlength="100" required value="{{ old('cifnif', $empresa->cifnif ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="domicilio">Domicilio</label>
                            <input type="text" class="form-control form-control-border" id="domicilio" name="domicilio"
                                maxlength="250" required value="{{ old('domicilio', $empresa->domicilio ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label for="moneda">Moneda ISO 4217</label>
                            <select class="custom-select form-control-border" id="moneda" name="moneda" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($isos as $iso)
                                    <option value="{{ $iso->iso }}"
                                        {{ old('moneda', $empresa->moneda ?? '') == $iso->iso ? 'selected' : '' }}>
                                        {{ $iso->iso }}
                                    </option>
                                @endforeach

                            </select>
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
