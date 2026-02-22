@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Crear producto</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('producto.index') }}">Productos</a>
                </li>
                <li class="breadcrumb-item active">Crear producto</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Creando producto</h3>
                </div>

                <form action="{{ route('producto.store') }}" method="POST">
                    @csrf

                    <div class="card-body">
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
                            <label for="unidad_medida">Unidad de medida</label>
                            <select class="custom-select form-control-border" id="unidad_medida" name="unidad_medida"
                                required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($unidadesMedida as $unidadMedida)
                                    <option value="{{ $unidadMedida->id }}"
                                        {{ old('unidad_medida') == $unidadMedida->nombre ? 'selected' : '' }}>
                                        {{ $unidadMedida->nombre }}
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
