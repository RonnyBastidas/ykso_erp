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
                    <a href="{{ route('receta.productos') }}">Continuar receta</a>
                </li>
                <li class="breadcrumb-item active">Editando producto</li>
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

                <form action="{{ route('receta.update.producto', $nombre) }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="card-body">

                        <div class="form-group">
                            <label for="producto_id">Producto</label>
                            <select class="custom-select form-control-border" id="producto_id" name="producto_id" disabled>

                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id }}"
                                        {{ session('receta.productos')[$nombre]['id'] == $producto->id ? 'selected' : '' }}>
                                        {{ $producto->medida_nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="cantidad">Cantidad</label>
                            <input type="number" class="form-control form-control-border" id="cantidad" name="cantidad"
                                step="0.01" min="1" required
                                value="{{ session('receta.productos')[$nombre]['cantidad'] }}">
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="button" class="btn btn-danger " data-toggle="modal"
                            data-target="#modal-delete-producto">
                            Borrar este producto
                        </button>

                        <button type="submit" class="btn btn-primary float-right">Actualizar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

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
                                @foreach (session('receta.productos') as $index => $producto)
                                    <tr class="{{ $index == $nombre ? 'bg-secondary' : 'clickable-row ' }}"
                                        data-href="{{ route('receta.edit.producto', $index) }}">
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

    <div class="modal fade" id="modal-delete-producto">
        <div class="modal-dialog">
            <div class="modal-content bg-default">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmar eliminación</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>
                        ¿Estás seguro de que deseas borrar el producto <strong>{{ $nombre }}</strong> de la receta?
                    </p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('receta.destroy.producto', $nombre) }}" method="POST">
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
        document.querySelectorAll('.clickable-row').forEach(row => {
            row.addEventListener('click', () => {
                window.location = row.dataset.href
            })
        })
    </script>
@endsection
