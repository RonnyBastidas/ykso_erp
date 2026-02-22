@extends('layout.main')

@section('content_header')
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1 class="m-0">Mesas disponibles</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Mesas disponibles</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#modal-create">Crear mesa</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        @forelse ($mesas as $mesa)
            @if ($mesa->disponible)
                {{-- DISPONIBLE --}}
                <div class="col-12 col-sm-6 col-md-2 mb-3">
                    <a href="{{ route('mesa.ocupar', $mesa) }}" class="text-dark">
                        <div class="info-box">

                            <span class="info-box-icon bg-success elevation-1">
                                <i class="fas fa-play"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">{{ $mesa->nombre }}</span>
                                <span class="info-box-number">
                                    <small>Disponible</small>
                                </span>
                            </div>
                        </div>
                        <a class="btn btn-danger float-right"
                            href="{{ route('mesa.destroy', $mesa) }}">
                            <i class="fas fa-minus"></i>
                        </a>
                    </a>
                </div>
            @else
                {{-- NO DISPONIBLE --}}
                <div class="col-12 col-sm-6 col-md-2 mb-3">
                    <a href="{{ route('mesa.show', $mesa) }}" class="text-dark">
                        <div class="info-box">

                            <span class="info-box-icon bg-danger elevation-1">
                                <i class="fas fa-stop"></i>
                            </span>

                            <div class="info-box-content">
                                <span class="info-box-text">{{ $mesa->nombre }}</span>
                                <span class="info-box-number">
                                    <small>Ocupada</small>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endif
        @empty
            Sin mesas...
        @endforelse

    </div>

    {{-- MODAL PARA CREAR MESA --}}
    <div class="modal fade" id="modal-create" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-sm">
            <div class="modal-content bg-default">
                <div class="modal-header">
                    <h4 class="modal-title">Creando mesa</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('mesa.store') }}" method="POST">
                    @csrf

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="nombre">Nombre de mesa</label>
                            <input type="text" class="form-control form-control-border" id="nombre" name="nombre"
                                maxlength="100" required value="{{ old('nombre') }}">
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
