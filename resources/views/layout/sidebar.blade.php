<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <div class="brand-link">
        <img src="{{ asset('img/sidebar_logo_2.png') }}" alt="AdminLTE Logo" class="brand-image" style="opacity: .8">
        <span class="brand-text font-weight-light"><b>KLOPPO</b></span>
    </div>

    <div class="sidebar">
        {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name }}</a>
            </div>
        </div> --}}

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">

                @if (array_intersect([1, 2, 3, 4, 5], session('permisos', [])))
                    <li class="nav-header">ADMINISTRACIÓN</li>
                @endif

                {{-- EMPRESA 1 --}}
                @if (in_array(1, session('permisos')))
                    <li class="nav-item  {{ request()->is('empresa*') ? 'menu-open' : '' }}">

                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-building"></i>
                            <p>
                                Empresa
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('empresa.index') }}"
                                    class="nav-link {{ request()->is('empresa*') ? 'active' : '' }}">
                                    <p>- Panel de control</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- INVENTARIO 2 --}}
{{--                 @if (in_array(2, session('permisos')))
                    <li
                        class="nav-item {{ request()->is('producto*') || request()->is('categoria*') || request()->is('unidad_medida*')
                            ? 'menu-open'
                            : '' }}">

                        <a href="#" class="nav-link">

                            <i class="nav-icon fas fa-list"></i>
                            <p>
                                Inventario
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('producto.index') }}"
                                    class="nav-link {{ request()->is('producto*') ? 'active' : '' }}">
                                    <p>- Productos</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('categoria.index') }}"
                                    class="nav-link {{ request()->is('categoria*') ? 'active' : '' }}">
                                    <p>- Categorías</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('unidad_medida.index') }}"
                                    class="nav-link {{ request()->is('unidad_medida*') ? 'active' : '' }}">
                                    <p>- Unidades de medida</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif --}}

                {{-- OPERACIONES COMERCIALES --}}
                @if (in_array(3, session('permisos')))
                    <li class="nav-item {{ request()->is('factura*') || request()->is('carta*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">

                            <i class="nav-icon fas fa-receipt"></i>
                            <p>
                                Operaciones
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('factura.index') }}"
                                    class="nav-link {{ request()->is('factura*') ? 'active' : '' }}">
                                    <p>- Facturas</p>
                                </a>
                            </li>
                        </ul>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('carta.index') }}"
                                    class="nav-link {{ request()->is('carta*') ? 'active' : '' }}">
                                    <p>- Carta</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- FINANZAS --}}
                {{-- @if (in_array(4, session('permisos')))
                    <li class="nav-item">
                        <a href="#" class="nav-link">

                            <i class="nav-icon fas fa-cash-register"></i>
                            <p>
                                Finanzas
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <p>- Ingresos</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <p>- Egresos</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif --}}

                {{-- PRODUCCIÓN --}}
{{--                 @if (in_array(5, session('permisos')))
                    <li class="nav-item {{ request()->is('receta*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">

                            <i class="nav-icon fas fa-carrot"></i>
                            <p>
                                Producción
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('receta.index') }}"
                                    class="nav-link {{ request()->is('receta*') ? 'active' : '' }}">
                                    <p>- Recetas</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif --}}

                @if (array_intersect([6], session('permisos', [])))
                    <li class="nav-header">RESTAURANTE</li>
                @endif

                {{-- MESAS --}}
                @if (in_array(6, session('permisos')))
                    <li class="nav-item {{ request()->is('pedido*') || request()->is('mesa*') ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link">

                            <i class="nav-icon fas fa-utensils"></i>
                            <p>
                                Sala
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('mesa.index') }}"
                                    class="nav-link {{ request()->is('pedido*') || request()->is('mesa*') ? 'active' : '' }}">
                                    <p>- Mesas</p>
                                </a>
                            </li>
                        </ul>

                    </li>
                @endif

                <li class="nav-header">OPCIONES</li>

                <li class="nav-item">
                    <a data-toggle="modal" data-target="#modal-logout" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>
                            Cerrar sesión
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>

<!-- MODALES -->
<div class="modal fade" id="modal-logout">
    <div class="modal-dialog">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Confirmar cierre de sesión</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>¿Cerrar tu sesión?</p>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">No</button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <b>Si</b>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
