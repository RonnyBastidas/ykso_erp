@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">{{ session('carta.nombre') }}</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('carta.index') }}">Carta</a>
                </li>
                <li class="breadcrumb-item active">
                    <a data-toggle="modal" data-target="#modal-carta-update-1" href="#">Editar nombre y tipo</a>
                </li>
                <li class="breadcrumb-item active">Agregar receta</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Agregando receta</h3>
                </div>

                <form action="{{ route('carta.store.2') }}" method="POST">
                    @csrf

                    <div class="card-body">

                        <div class="form-group">
                            <label for="receta_id">Receta</label>
                            <select class="custom-select form-control-border" id="receta_id" name="receta_id" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($recetas as $receta)
                                    <option value="{{ $receta->id }}"
                                        {{ old('receta_id') == $receta->id ? 'selected' : '' }}>
                                        {{ $receta->nombre }}
                                    </option>
                                @endforeach

                            </select>

                        </div>
                    </div>

                    <div class="card-footer">
                        @if (count(session('carta.recetas')) > 0)
                            <a type="button" class="btn btn-default " href="{{ route('carta.create.2') }}">
                                Definir precio de venta
                            </a>
                        @endif

                        <button type="submit" class="btn btn-primary float-right">Guardar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    @if (count(session('carta.recetas')) > 0)
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="alert alert-default text-center">
                    <b>Clica</b> o <b>presiona</b> en la receta para borrarla.
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="card">

                    <div class="card-body p-0">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Receta</th>
                                    <th>Precio Compra</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (session('carta.recetas') as $index_id => $receta)
                                    <tr class="clickable-row" data-href="{{ route('carta.delete.receta', $index_id) }}">
                                        <td>{{ $receta['nombre'] }}</td>
                                        <td>{{ $receta['precio_compra_con_impuesto'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="text-lime">
                                    <th>TOTAL</th>
                                    <th>
                                        {{ array_sum(array_column(session('carta.recetas'), 'precio_compra_con_impuesto')) }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="modal fade" id="modal-carta-update-1" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h3 class="card-title">Editando elemento carta</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('carta.update.1') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre', session('carta.nombre')) }}">
                        </div>

                        <div class="form-group">
                            <label for="tipo_id">Tipo</label>
                            <select class="custom-select form-control-border" id="tipo_id" name="tipo_id" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($tipos as $tipo)
                                    <option value="{{ $tipo->id }}"
                                        {{ old('tipo_id', session('carta.tipo_id')) == $tipo->id ? 'selected' : '' }}>
                                        {{ $tipo->nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        document.querySelectorAll('.clickable-row').forEach(row => {
            row.addEventListener('click', () => {
                window.location = row.dataset.href
            })
        })
    </script>
@endsection
