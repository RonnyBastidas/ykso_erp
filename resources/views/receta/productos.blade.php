@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">{{ session('receta.nombre') }}</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('receta.index') }}">Recetas</a>
                </li>
                <li class="breadcrumb-item active">
                    <a data-toggle="modal" data-target="#modal-receta-update" href="#">Cambiar nombre</a>
                </li>
                <li class="breadcrumb-item active">Añadir productos</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Agregando productos</h3>
                </div>

                <form action="{{ route('receta.add') }}" method="POST">
                    @csrf

                    <div class="card-body">

                        <div class="form-group">
                            <label for="producto_id">Producto</label>
                            <select class="custom-select form-control-border" id="producto_id" name="producto_id" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id }}"
                                        {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                        {{ $producto->medida_nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="cantidad">Cantidad</label>
                            <input type="number" class="form-control form-control-border" id="cantidad" name="cantidad"
                                step="0.01" min="0.01" required value="{{ old('cantidad') }}">
                        </div>
                    </div>

                    <div class="card-footer">
                        @if (count(session('receta.productos')) > 0)
                            <button type="button" class="btn btn-default " data-toggle="modal" data-target="#modal-store2">
                                Finalizar receta
                            </button>
                        @endif

                        <button type="submit" class="btn btn-primary float-right">Guardar producto</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- PRODUCTOS CREADOS -->
    @if (count(session('receta.productos')) > 0)
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="card">

                    <div class="card-body p-0">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Cantidad</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (session('receta.productos') as $nombre => $producto)
                                    <tr class="clickable-row" data-href="{{ route('receta.edit.producto', $nombre) }}">
                                        <td>{{ $producto['medida'] }}</td>
                                        <td class="text-center">{{ $producto['cantidad'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- MODALES -->
    <div class="modal fade" id="modal-store2">
        <div class="modal-dialog">
            <div class="modal-content bg-default">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmar finalización</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>¿Añadiste todos los productos?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('receta.store2') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">Si</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL PARA CREAR RECETA  --}}
    <div class="modal fade" id="modal-receta-update" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-sm">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h3 class="card-title">Editando nombre</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('receta.update.nombre') }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre">Nombre de la receta</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre', session('receta.nombre')) }}">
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
