<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartaController;
use App\Http\Controllers\CartaTipoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\RecetaPreparacionController;
use App\Http\Controllers\RecetaProductoController;
use App\Http\Controllers\UnidadMedidaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // auth
    Route::get('/', [AuthController::class, 'showLogin'])->name('show.login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::controller(HomeController::class)->group(function () {
        Route::get('/home', 'index')->name('home.index');
    });

    Route::controller(EmpresaController::class)->group(function () {
        Route::get('/empresa', 'index')->name('empresa.index');
        Route::get('/empresa/editar/{empresa}', 'edit')->name('empresa.edit');
        Route::put('/empresa/actualizar/{empresa}', 'update')->name('empresa.update');
    });

    Route::controller(UserController::class)->group(function () {
        Route::get('/usuario/crear', 'create')->name('user.create');
        Route::post('/usuario/guardar', 'store')->name('user.store');
        Route::get('/usuario/editar/{usuario}', 'edit')->name('user.edit');
        Route::put('/usuario/actualizar/{usuario}', 'update')->name('user.update');
        Route::delete('/usuario/borrar/{usuario}', 'destroy')->name('user.destroy');
    });

    Route::controller(CategoriaController::class)->group(function () {
        Route::get('/categoria', 'index')->name('categoria.index');
        Route::get('/categoria/crear', 'create')->name('categoria.create');
        Route::post('/categoria/guardar', 'store')->name('categoria.store');
        Route::get('/categoria/editar/{categoria}', 'edit')->name('categoria.edit');
        Route::put('/categoria/actualizar/{categoria}', 'update')->name('categoria.update');
        Route::delete('/categoria/borrar/{categoria}', 'destroy')->name('categoria.destroy');
    });

    Route::controller(ProductoController::class)->group(function () {
        Route::get('/producto', 'index')->name('producto.index');
        Route::get('/producto/crear', 'create')->name('producto.create');
        Route::post('/producto/guardar', 'store')->name('producto.store');
        Route::get('/producto/editar/{producto}', 'edit')->name('producto.edit');
        Route::put('/producto/actualizar/{producto}', 'update')->name('producto.update');
        Route::delete('/producto/borrar/{producto}', 'destroy')->name('producto.destroy');
    });

    Route::controller(FacturaController::class)->group(function () {
        Route::get('/factura', 'index')->name('factura.index');

        // PASO1
        Route::get('/factura/paso1', 'createStep1')->name('factura.createStep1');
        Route::get('/factura/editar_paso1', 'editStep1')->name('factura.editStep1');
        Route::post('/factura/guardar_session_facturae', 'storeFacturaSession')->name('factura.storeFacturaSession');
        Route::post('/factura/actualizar_session_facturae', 'updateFacturaSession')->name('factura.updateFacturaSession');

        // PASO2
        Route::get('/factura/paso2', 'createStep2')->name('factura.createStep2');
        Route::post('/factura/guardar_linea', 'storeLineSession')->name('factura.storeLineSession');
        Route::get('/factura/editar_linea/{index}', 'editLineSession')->name('factura.edit.lineSession');
        Route::put('/factura/actualizar_linea/{index}', 'updateLineSession')->name('factura.updateLineSession');
        Route::delete('/factura/borrar/linea/{index}', 'lineaDestroy')->name('factura.linea.destroy');

        Route::post('/factura/guardar/{tipo}', 'store')->name('factura.store');
        Route::get('/factura/ver/{factura}', 'show')->name('factura.show');

        Route::put('/factura/venta/actualizar/{factura}', 'ventaUpdate')->name('factura.venta.update');

    });

    Route::controller(UnidadMedidaController::class)->group(function () {
        Route::get('/unidad_medida', 'index')->name('unidad_medida.index');
        Route::post('/unidad_medida', 'store')->name('unidad_medida.store');
        Route::get('/unidad_medida/editar/{unidad_medida}', 'edit')->name('unidad_medida.edit');
        Route::put('/unidad_medida/actualizar/{unidad_medida}', 'update')->name('unidad_medida.update');
        Route::delete('/unidad_medida/borrar/{unidad_medida}', 'destroy')->name('unidad_medida.destroy');
    });

    Route::controller(MesaController::class)->group(function () {
        Route::get('/mesa', 'index')->name('mesa.index');
        Route::post('/mesa/guardar', 'store')->name('mesa.store');
        Route::get('/mesa/ocupar/{mesa}', 'ocupar')->name('mesa.ocupar');
        Route::get('/mesa/ver/{mesa}', 'show')->name('mesa.show');

        Route::delete('/mesa/sesion/borrar/{mesa}', 'destroySesion')->name('mesa.sesion.destroy');
        Route::get('/mesa/borrar/{mesa}', 'destroy')->name('mesa.destroy');
    });

    Route::controller(RecetaController::class)->group(function () {
        Route::get('/receta', 'index')->name('receta.index');
        Route::post('/receta/guardar/1', 'store1')->name('receta.store1');
        Route::put('/receta/actualizar/nombre', 'updateNombre')->name('receta.update.nombre');
        Route::get('/receta/productos', 'productos')->name('receta.productos');
        Route::post('/receta/agregar', 'add')->name('receta.add');
        Route::post('/receta/guardar/2', 'store2')->name('receta.store2');
        Route::get('/receta/editar/producto/{nombre}', 'editProducto')->name('receta.edit.producto');
        Route::put('/receta/actualizar/producto/{nombre}', 'updateProducto')->name('receta.update.producto');
        Route::delete('/receta/borrar/producto{nombre}', 'destroyProducto')->name('receta.destroy.producto');
        Route::get('/receta/ver/{receta}', 'show')->name('receta.show');
        Route::delete('/receta/borrar{receta}', 'destroyReceta')->name('receta.destroy');
    });

    Route::controller(RecetaProductoController::class)->group(function () {
        Route::get('/receta_producto/editar/{receta_producto}', 'edit')->name('receta_producto.edit');
        Route::put('/receta_producto/actualizar/{receta_producto}', 'update')->name('receta_producto.update');
        Route::delete('/receta_producto/borrar/{receta_producto}', 'destroy')->name('receta_producto.destroy');
        Route::post('/receta_producto/guardar/{receta}', 'store')->name('receta_producto.store');
    });

    Route::controller(CartaController::class)->group(function () {
        Route::get('/carta/index', 'index')->name('carta.index');

        Route::post('/carta/guardar/1', 'store1')->name('carta.store.1');
        Route::post('/carta/actualizar/1', 'update1')->name('carta.update.1');

        Route::post('/carta/guardar/2', 'store2')->name('carta.store.2');
        Route::get('/carta/borrar/receta/{index_id}', 'deleteReceta')->name('carta.delete.receta');
        Route::get('/carta/crear/1', 'create1')->name('carta.create.1');

        Route::get('/carta/crear/2', 'create2')->name('carta.create.2');
        Route::post('/carta/guardar/3', 'store3')->name('carta.store.3');

        Route::get('/carta/editar/{carta}', 'edit')->name('carta.edit');
        Route::put('/carta/editar/{carta}', 'editNombreTipo')->name('carta.edit.nombre.tipo');

        Route::delete('/carta/borrar/{carta}', 'destroy')->name('carta.destroy');
        Route::put('/carta/actualizar/activo/{carta}', 'activoUpdate')->name('carta.activo.update');
    });

    Route::controller(CartaTipoController::class)->group(function () {
        Route::get('/carta/tipo/index', 'index')->name('carta.tipo.index');
        Route::post('/carta/tipo/guardar', 'store')->name('carta.tipo.store');
        Route::get('/carta/tipo/borrar/{carta_tipo}', 'destroy')->name('carta.tipo.destroy');
    });

    Route::controller(RecetaPreparacionController::class)->group(function () {
        Route::post('/receta/preparacion/guardar/{receta}', 'store')->name('receta.preparacion.store');
        Route::get('/receta/preparacion/editar/{receta_preparacion}', 'edit')->name('receta.preparacion.edit');
        Route::put('/receta/preparacion/actualizar/{receta}', 'update')->name('receta.preparacion.update');
        Route::delete('/receta/preparacion/borrar/{receta}', 'destroy')->name('receta.preparacion.destroy');
    });

    Route::controller(PedidoController::class)->group(function () {
        Route::get('/pedido/crear/{mesa}', 'create')->name('pedido.create');
        Route::get('/pedido/agregar/linea/{mesa}/{carta}', 'addLine')->name('pedido.add.line');
        Route::get('/pedido/agregar/linea/2/{mesa}/{carta}', 'addLine2')->name('pedido.add.line.2');

        Route::get('/pedido/eliminar/linea/{mesa}/{carta}', 'deleteLine')->name('pedido.delete.line');
        Route::get('/pedido/eliminar/linea/2/{mesa}/{carta}', 'deleteLine2')->name('pedido.delete.line.2');
        Route::get('/pedido/eliminar/linea/completamente/{mesa}/{carta}', 'deleteLineComplete')->name('pedido.delete.line.complete');

        Route::get('/pedido/crear/2/{mesa}/{tipo}', 'create2')->name('pedido.create.2');

        Route::post('/pedido/agregar/comentario/{mesa}', 'addComentario')->name('pedido.add.comentario');
        Route::post('/pedido/agregar/comentario/2/{mesa}/{tipo}', 'addComentario2')->name('pedido.add.comentario.2');

        Route::get('/pedido/borrar/comentario/{mesa}/{comentario_index}', 'deleteComentario')->name('pedido.delete.comentario');
        Route::get('/pedido/borrar/comentario/2/{mesa}/{comentario_index}', 'deleteComentario2')->name('pedido.delete.comentario.2');

        Route::get('/pedido/guardar/{mesa}', 'store')->name('pedido.store');

        Route::delete('/pedido/borrar/{mesa}', 'destroy')->name('pedido.destroy');

        Route::get('/pedido/pagar/{mesa}/{metodo_pago}', 'pay')->name('pedido.pay');
    });

    Route::controller(PrinterController::class)->group(function () {
        Route::get('/impresora/ticket/{mesaSesion}', 'ticket')->name('printer.ticket');
    });
});
