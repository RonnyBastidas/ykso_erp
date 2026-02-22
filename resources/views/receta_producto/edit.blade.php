@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Editando producto <b>{{ $receta_producto->producto->nombre }}</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('receta.index') }}">Recetas</a>
                </li>
                <li class="breadcrumb-item active">
                    <a href="{{ route('receta.show', $receta_producto->receta) }}">{{ $receta_producto->receta->nombre }}</a>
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

                <form action="{{ route('receta_producto.update', $receta_producto) }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="card-body">

                        <div class="form-group">
                            <label for="producto_id">Producto</label>
                            <select class="custom-select form-control-border" id="producto_id" name="producto_id" required>
                                @foreach ($productos as $producto)
                                    <option value="{{ $producto->id }}"
                                        {{ old('producto_id', $receta_producto->producto_id) == $producto->id ? 'selected' : '' }}>
                                        {{ $producto->medida_nombre }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="cantidad">Cantidad</label>
                            <input type="number" class="form-control form-control-border" id="cantidad" name="cantidad"
                                step="0.01" min="1" required
                                value="{{ old('cantidad', $receta_producto->cantidad) }}">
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

    {{-- MODAL PARA ELIMINAR PRODUCTO DE RECETA --}}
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
                        ¿Estás seguro de que deseas borrar el producto <strong>{{ $receta_producto->nombre }}</strong> de la
                        receta?<br>
                    </p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('receta_producto.destroy', $receta_producto) }}" method="POST">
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
