@extends('layout.main')

@section('content_header')
    <div class="row mb-2">

        <div class="col-sm-6">
            <h1 class="m-0">Panel de control</h1>
        </div>

        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Panel de control</li>
            </ol>
        </div>

    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="btn-group">

                        <a class="btn btn-primary" href="{{ route('empresa.edit', $empresa) }}">
                            Editar información general.
                        </a>

                        <a class="btn btn-success" href="{{ route('user.create', $empresa) }}">
                            Crear usuario.
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        {{-- DATOS GENERALES --}}
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Datos generales</h3>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                            disabled maxlength="100" required value="{{ $empresa->nombre }}">
                    </div>

                    <div class="form-group">
                        <label for="cifnif">CIF / NIF</label>
                        <input type="text" class="form-control form-control-border" id="cifnif" name="cifnif"
                            disabled maxlength="100" required value="{{ $empresa->cifnif }}">
                    </div>

                    <div class="form-group">
                        <label for="domicilio">Domicilio</label>
                        <input type="text" class="form-control form-control-border" id="domicilio" name="domicilio"
                            disabled maxlength="250" required value="{{ $empresa->domicilio }}">
                    </div>

                    <div class="form-group">
                        <label for="moneda">Moneda ISO 4217</label>
                        <input type="text" class="form-control form-control-border" id="moneda" name="moneda"
                            disabled maxlength="3" required value="{{ $empresa->moneda }}">
                    </div>
                </div>
            </div>

        </div>

        {{-- GRÁFICA PASTEL DE LIQUIDACIONES --}}
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">
                        Liquidación del trimestre {{ $liquidacion->trimestre_escrito }} en {{ $liquidacion->ano }}
                    </h3>

                </div>
                <div class="card-body">
                    <canvas id="pieChart"
                        style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>

            </div>
        </div>

        {{-- LISTA DE USUARIOS --}}
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><b class="text-lime">{{ $usuarios->count() }}</b> Usuarios</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body p-0">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th class="text-center">Nº Permisos</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($usuarios as $usuario)
                                <tr class="clickable-row" data-href="{{ route('user.edit', $usuario) }}">
                                    <td>{{ $usuario->name }}</td>
                                    <td class="text-center">{{ $usuario->permisos->count() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // GRÁFICA IVA A DEVOLVER
        $(function() {
            var donutData = {
                labels: [
                    'Repercutido',
                    'Soportado',
                ],
                datasets: [{
                    data: [{{ $liquidacion->repercutido }}, {{ $liquidacion->soportado }}],
                    backgroundColor: ['#d81b60', '#3c8dbc'],
                }]
            }

            var pieChartCanvas = $('#pieChart').get(0).getContext('2d')
            var pieData = donutData;
            var pieOptions = {
                maintainAspectRatio: false,
                responsive: true,
            }

            new Chart(pieChartCanvas, {
                type: 'pie',
                data: pieData,
                options: pieOptions
            })
        })

        document.querySelectorAll('.clickable-row').forEach(row => {
            row.addEventListener('click', () => {
                window.location = row.dataset.href
            })
        })
    </script>
@endsection
