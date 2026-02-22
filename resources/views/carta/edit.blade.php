@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">{{ $carta->nombre }} - <b class="{{ $carta->activo ? 'text-success' : 'text-danger' }}">
                    {{ $carta->activo ? 'ACTIVO' : 'NO ACTIVO' }}
                </b>
            </h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('carta.index') }}">Carta</a>
                </li>
                <li class="breadcrumb-item active">
                    Editando receta
                </li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <!--DESKTOP-->
                    <div class="btn-group d-none d-md-inline-flex">


                        <button class="btn btn-danger" data-toggle="modal" data-target="#modal-carta-delete">
                            Borrar elemento carta
                        </button>

                        <button class="btn {{ $carta->activo ? 'btn-warning' : 'btn-success' }}" data-toggle="modal"
                            data-target="#modal-carta-activo-update">
                            {{ $carta->activo ? 'Desactivar' : 'Activar' }}
                        </button>

                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal-carta-update-nombre-tipo">
                            Editar nombre y tipo
                        </button>

                    </div>

                    <!--MOBIL-->
                    <div class="btn-group-vertical w-100 d-md-none">

                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal-carta-update-nombre-tipo">
                            Editar nombre y tipo
                        </button>

                        <button class="btn {{ $carta->activo ? 'btn-warning' : 'btn-success' }}" data-toggle="modal"
                            data-target="#modal-carta-activo-update">
                            {{ $carta->activo ? 'Desactivar' : 'Activar' }}
                        </button>

                        <button class="btn btn-danger" data-toggle="modal" data-target="#modal-carta-delete">
                            Borrar elemento carta
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">

                <div class="card-header">
                    <h3 class="card-title">Precio de venta</h3>
                </div>

                <form action="{{ route('home.index') }}" method="POST">
                    @csrf

                    <div class="card-body">
                        <div class="form-group">
                            <label for="precio_venta">Precio de venta</label>
                            <input type="number" class="form-control form-control-border" id="precio_venta"
                                name="precio_venta" step="0.01" min="0.01" required
                                value="{{ old('precio_venta', $carta->precio_venta) }}">
                        </div>

                        <div class="form-group">
                            <label for="impuesto">Impuesto %</label>
                            <input type="number" class="form-control form-control-border" id="impuesto" name="impuesto"
                                step="0.01" required min="0.01" value="{{ old('impuesto', $carta->impuesto) }}">
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right" disabled>Actualizar elemento
                            carta</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-primary">

                <div class="card-body p-0">
                    <table class="table table-sm">
                        <thead>
                            <tr class="text-center">
                                <th>Ganancia bruta</th>
                                <th>Ganancia neta</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="text-center">
                                <td id="gananciaBruta">0.00</td>
                                <td id="gananciaNeta">0.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-primary">

                <div class="card-header">
                    <h3 class="card-title">Recetas</h3>
                </div>

                <div class="card-body p-0">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th class="text-center">Precio Compra</th>
                                <th class="text-center">Impuesto Soportado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($carta->carta_recetas as $carta_receta)
                                <tr>
                                    <td>{{ $carta_receta->receta->nombre }}</td>
                                    <td class="text-center">{{ $carta_receta->receta->precio_compra_con_impuesto }}</td>
                                    <td class="text-center">{{ $carta_receta->receta->impuesto_soportado }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="text-lime">
                                <th><b>TOTAL</b></th>
                                <th id="precio_compra_con_impuesto" class="text-center">
                                    {{ $carta->precio_compra_con_impuesto }}
                                </th>
                                <th id="impuesto_soportado" class="text-center">
                                    {{ $carta->impuesto_soportado }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-carta-update-nombre-tipo" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h3 class="card-title">Editando nombre</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('carta.edit.nombre.tipo', $carta) }}" method="POST">
                    @csrf
                    @method('put')

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre', $carta->nombre) }}">
                        </div>

                        <div class="form-group">
                            <label for="nombre_comercial">Nombre comercial</label>
                            <input type="text" class="form-control form-control-border" id="nombre_comercial"
                                name="nombre_comercial" maxlength="100" required
                                value="{{ old('nombre_comercial', $carta->nombre_comercial) }}">
                        </div>

                        <div class="form-group">
                            <label for="tipo_id">Tipo</label>
                            <select class="custom-select form-control-border" id="tipo_id" name="tipo_id" required>
                                <option selected disabled value="">Seleccionar</option>

                                @foreach ($tipos as $tipo)
                                    <option value="{{ $tipo->id }}"
                                        {{ old('tipo_id', $carta->tipo_id) == $tipo->id ? 'selected' : '' }}>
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

    <div class="modal fade" id="modal-carta-delete">
        <div class="modal-dialog">
            <div class="modal-content bg-default">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmar eliminación</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas borrar este elemento carta?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('carta.destroy', $carta) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Si</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-carta-activo-update">
        <div class="modal-dialog">
            <div class="modal-content bg-default">
                <div class="modal-header">
                    <h4 class="modal-title">
                        Confirmando
                    </h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>¿Estás seguro de que deseas {{ $carta->activo ? 'DESACTIVAR' : 'ACTIVAR' }} este elemento carta?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('carta.activo.update', $carta) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="btn {{ $carta->activo ? 'btn-warning' : 'btn-success' }} ">Si</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const precio_compra_con_impuesto = parseFloat(document.getElementById('precio_compra_con_impuesto').textContent);
        const impuesto_soportado = parseFloat(document.getElementById('impuesto_soportado').textContent);

        const gananciaBruta = document.getElementById('gananciaBruta');
        const gananciaNeta = document.getElementById('gananciaNeta');

        const input_precio_venta = document.getElementById('precio_venta');
        const input_impuesto = document.getElementById('impuesto');

        let precio_venta = parseFloat(input_precio_venta.value);
        let impuesto = parseFloat(input_impuesto.value);
        let precioVentaConImpuesto = 0.00;

        input_precio_venta.addEventListener('input', function() {
            precio_venta = parseFloat(this.value);
            recalcular();
        });

        input_impuesto.addEventListener('input', function() {
            impuesto = parseFloat(this.value);
            recalcular();
        });

        function recalcular() {
            if (isNaN(precio_venta) || isNaN(impuesto)) return;

            precioVentaConImpuesto = precio_venta * (1 + (impuesto / 100));

            gananciaBruta.textContent = (precioVentaConImpuesto - precio_compra_con_impuesto).toFixed(2);
            gananciaNeta.textContent = (precio_venta - precio_compra_con_impuesto).toFixed(2);
        }

        recalcular();
    </script>
@endsection
