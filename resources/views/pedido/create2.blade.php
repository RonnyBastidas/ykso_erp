@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Mesa <b>{{ $mesa->nombre }}</b></h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">
                    <a href="{{ route('mesa.index') }}">Mesas disponibles</a>
                </li>
                <li class="breadcrumb-item active">
                    <a href="{{ route('mesa.show', $mesa) }}">{{ $mesa->nombre }}</a>
                </li>
                <li class="breadcrumb-item active">Agregar pedido</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')

    <div class="row">
        <div class="col-12 col-sm-4 col-md-4 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <!--MOBIL-->
                    <div class="btn-group-vertical w-100 d-md-none">

                        <button class="btn btn-default" data-toggle="modal" data-target="#modal-pedido-finalizar">
                            Guardar pedido
                        </button>

                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal-pedido-add-comentario">
                            Agregar comentario
                        </button>

                        <button class="btn btn-danger" data-toggle="modal" data-target="#modal-pedido-delete">
                            Cancelar pedido
                        </button>

                        <a class="btn btn-warning" href="{{ route('pedido.create', $mesa) }}">
                            ATRAS
                        </a>
                    </div>
                    {{-- PC --}}
                    <div class="btn-group d-none d-md-inline-flex">

                        <button class="btn btn-danger" data-toggle="modal" data-target="#modal-pedido-delete">
                            Cancelar pedido
                        </button>

                        <button class="btn btn-primary" data-toggle="modal" data-target="#modal-pedido-add-comentario">
                            Agregar comentario
                        </button>

                        <button class="btn btn-default" data-toggle="modal" data-target="#modal-pedido-finalizar">
                            Guardar pedido
                        </button>
                    </div>
                </div>
            </div>

            <div class="info-box">
                <span class="info-box-icon bg-olive">
                    <i class="fas fa-euro-sign"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Total</span>
                    <span class="info-box-number">
                        {{ array_sum(array_column(session("pedido$mesaSesionId.carta"), 'precio_total')) }}
                    </span>
                </div>
            </div>

            @if (count(session("pedido$mesaSesionId.comentarios")) > 0)
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Comentarios</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body p-0" style="display: none;">
                        <table class="table table-sm table-hover">
                            <tbody>
                                @foreach (session("pedido$mesaSesionId.comentarios") as $index => $comentario)
                                    <tr>
                                        <td>{{ $comentario }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('pedido.delete.comentario.2', ['mesa' => $mesa, 'comentario_index' => $index]) }}"
                                                class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            @endif

            @if (count(session("pedido$mesaSesionId.carta")) > 0)
                <div class="card d-none d-md-block">

                    <div class="card-header">
                        <h3 class="card-title">Pedido</h3>
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th class="text-center">Precio</th>
                                    <th class="text-center">Cantidad</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (session("pedido$mesaSesionId.carta") as $index_id => $carta)
                                    <tr>
                                        <td>{{ $carta['nombre'] }}</td>
                                        <td class="text-center">{{ $carta['precio_total'] }}</td>
                                        <td class="text-center">{{ $carta['cantidad'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="text-lime">
                                    <th>TOTAL</th>
                                    <th class="text-center">
                                        {{ array_sum(array_column(session("pedido$mesaSesionId.carta"), 'precio_total')) }}
                                        €
                                    </th>
                                    <th class="text-center">
                                        {{ array_sum(array_column(session("pedido$mesaSesionId.carta"), 'cantidad')) }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            @endif

            @if (count(session("pedido$mesaSesionId.comentarios")) > 0)
                <div class="card d-none d-md-block">

                    <div class="card-header">
                        <h3 class="card-title">Comentarios</h3>
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-sm table-hover">
                            <tbody>
                                @foreach (session("pedido$mesaSesionId.comentarios") as $index => $comentario)
                                    <tr>
                                        <td>{{ $comentario }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('pedido.delete.comentario.2', ['mesa' => $mesa, 'comentario_index' => $index]) }}"
                                                class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            @endif

        </div>

        <div class="col-12 col-sm-8 col-md-8 col-lg-8">

            <div class="card" id="{{ $tipo->nombre }}">

                <div class="card-header">
                    <h3 class="card-title">{{ $tipo->nombre }}</h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        @foreach ($tipo->cartasActivas as $carta)
                            <div class="col-6 col-sm-6 col-md-4 col-lg-2 mb-3">
                                <a href="{{ route('pedido.add.line.2', ['mesa' => $mesa, 'carta' => $carta]) }}"
                                    class="text-dark">

                                    <div class="info-box bg-secondary">
                                        <div class="info-box-content">

                                            <span class="info-box-text">
                                                {{ $carta->nombre }}
                                            </span>

                                        </div>
                                    </div>
                                </a>

                                @if (isset(session("pedido$mesaSesionId.carta")[$carta->id]))
                                    <div class="d-flex justify-content-between">
                                        <a class="btn btn-primary"
                                            href="{{ route('pedido.add.line.2', ['mesa' => $mesa, 'carta' => $carta]) }}">
                                            <i class="fas fa-plus"></i>
                                        </a>

                                        <a class="btn btn-danger"
                                            href="{{ route('pedido.delete.line.complete', ['mesa' => $mesa, 'carta' => $carta]) }}">
                                            <i class="fas fa-trash"></i>
                                        </a>

                                        <a class="btn btn-primary"
                                            href="{{ route('pedido.delete.line.2', ['mesa' => $mesa, 'carta' => $carta]) }}">
                                            <i class="fas fa-minus"></i>
                                        </a>
                                    </div>
                                @endif

                            </div>
                        @endforeach

                        <div class="col-12">
                            <a href="{{ route('pedido.create', $mesa) }}" class="text-dark">

                                <div class="info-box bg-warning">
                                    <div class="info-box-content">

                                        <span class="info-box-text">
                                            <i class="fas fa-arrow-circle-left"></i>
                                        </span>

                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal" id="modal-pedido-add-comentario" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h3 class="card-title">Agregando comentario</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('pedido.add.comentario.2', ['mesa' => $mesa, 'tipo' => $tipo]) }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="comentario">Comentario</label>
                            <input type="text" class="form-control form-control-border" id="comentario"
                                name="comentario" maxlength="200" required value="{{ old('comentario') }}">
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Agregar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="modal" id="modal-pedido-delete">
        <div class="modal-dialog">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h4 class="modal-title">Confirmar cancelación</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p>¿Estás seguro de que deseas cancelar este pedido?</p>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                    <form action="{{ route('pedido.destroy', $mesa) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Si</button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <div class="modal" id="modal-pedido-finalizar">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-default">

                <div class="modal-header">
                    <h4 class="modal-title">Confirmando</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p>¿Finalizar y guardar el pedido?</p>
                </div>

                <div class="modal-footer justify-content-between">

                    <button type="button" class="btn btn-default" data-dismiss="modal">No</button>

                    <a href="{{ route('pedido.store', $mesa) }}" class="btn btn-primary">Si</a>

                </div>

            </div>
        </div>
    </div>
@endsection
