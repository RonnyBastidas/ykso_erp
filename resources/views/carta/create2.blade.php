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
                    <a href="{{ route('carta.create.1') }}">Agregar receta</a>
                </li>
                <li class="breadcrumb-item active">
                    Definiendo precio
                </li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">

        <div class="col-md-6 mx-auto">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Definiendo precio</h3>
                </div>

                <form action="{{ route('carta.store.3') }}" method="POST">
                    @csrf

                    <div class="card-body">
                        <div class="form-group">
                            <label for="precio_venta">Precio de venta</label>
                            <input type="number" class="form-control form-control-border" id="precio_venta"
                                name="precio_venta" step="0.001" min="0.01" required
                                value="{{ old('precio_venta') }}">
                        </div>

                        <div class="form-group">
                            <label for="impuesto">Impuesto %</label>
                            <input type="number" class="form-control form-control-border" id="impuesto" name="impuesto"
                                step="0.01" required min="0.01" value="{{ old('impuesto') }}">
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary float-right">Guardar elemento carta</button>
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
                            @foreach (session('carta.recetas') as $index_id => $receta)
                                <tr>
                                    <td>{{ $receta['nombre'] }}</td>
                                    <td class="text-center">{{ $receta['precio_compra_con_impuesto'] }}</td>
                                    <td class="text-center">{{ $receta['impuesto_soportado'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="text-lime">
                                <th><b>TOTAL</b></th>
                                <th id="precio_compra_con_impuesto" class="text-center">
                                    {{ array_sum(array_column(session('carta.recetas'), 'precio_compra_con_impuesto')) }}
                                </th>
                                <th id="impuesto_soportado" class="text-center">
                                    {{ array_sum(array_column(session('carta.recetas'), 'impuesto_soportado')) }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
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

        let precio_venta = 0.00;
        let impuesto = 0.00;
        let precioVentaConImpuesto = 0.00;

        input_precio_venta.addEventListener('input', function() {
            precio_venta = parseFloat(this.value);
            recalcular(parseFloat(this.value));
        });

        input_impuesto.addEventListener('input', function() {
            impuesto = parseFloat(this.value);
            recalcular();
        });

        function recalcular() {
            precioVentaConImpuesto = precio_venta * (1 + (impuesto / 100));
            gananciaBruta.textContent = (precioVentaConImpuesto - precio_compra_con_impuesto).toFixed(2);
            gananciaNeta.textContent = (precio_venta - precio_compra_con_impuesto).toFixed(2);
        }
    </script>
@endsection
