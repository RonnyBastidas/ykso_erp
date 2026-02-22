<?php

namespace App\Services;

use App\Models\Receta;
use App\Models\RecetaProducto;

class RecetaService
{
    private $productoService;

    public function __construct(ProductoService $productoService)
    {
        $this->productoService = $productoService;
    }

    public function store1(array $data)
    {
        $this->_exists($data['nombre']);
        $this->_createSession($data);
    }

    public function addProducto(array $data)
    {
        $this->checkSession();
        $producto = $this->productoService->get($data['producto_id']);
        $this->_existsProductoInReceta($producto->nombre);
        $this->_existsProductoInSession($producto->nombre);
        $this->_addProductoInSession($producto, $data['cantidad']);
    }

    public function store2()
    {
        $this->checkSession();
        $receta = $this->_storeReceta();
        $this->_storeRecetaProductos($receta);
        $this->deleteSession();
    }

    public function getAll()
    {
        return $this->_getAll();
    }

    public function updateNombre(array $data)
    {
        $this->_exists($data['nombre']);
        $this->checkSession();
        $this->_updateNombre($data['nombre']);
    }

    public function updateProducto(array $data, $nombre)
    {
        $this->checkSession();
        $this->_updateProducto($data['cantidad'], $nombre);
    }

    public function destroyProducto($nombre)
    {
        $this->checkSession();
        $this->_destroyProducto($nombre);
    }

    public function destroyReceta(Receta $receta)
    {
        $this->_destroyAllRecetaPorductos($receta);
        $this->_destroyAllRecetaPreparaciones($receta);
        $this->_destroyReceta($receta);
    }

    public function get($id)
    {
        $this->_existsById($id);
        return $this->_getById($id);
    }

    //
    private function _destroyAllRecetaPreparaciones($receta)
    {
        $receta->receta_preparaciones()->delete();
    }

    private function _getById($id)
    {
        return Receta::find($id);
    }

    private function _existsById($id)
    {
        if (!Receta::where('id', $id)->exists()) {
            throw new \Exception("No existe esta receta.");
        }
    }

    private function _destroyAllRecetaPorductos($receta)
    {
        $receta->receta_productos()->delete();
    }

    private function _destroyReceta($receta)
    {
        $receta->delete();
    }

    private function _existsProductoInReceta($nombre)
    {
        $productos = session('receta.productos');
        if (isset($productos[$nombre])) {
            throw new \Exception("Ya tienes este producto en esta receta.");
        }
    }

    private function _destroyProducto($nombre)
    {
        session()->forget("receta.productos.$nombre");
    }

    private function _updateProducto($cantidad, $nombre)
    {
        session()->put("receta.productos.$nombre.cantidad", $cantidad);
    }

    private function _updateNombre($nombre)
    {
        session()->put('receta.nombre', $nombre);
    }

    private function _getAll()
    {
        return Receta::all();
    }

    private function deleteSession(): void
    {
        session()->forget('receta');
    }

    private function _storeRecetaProductos($receta)
    {
        foreach (session('receta.productos') as $nombre => $valores) {
            $recetaProducto = RecetaProducto::create([
                'nombre' => $nombre,
                'receta_id' => $receta->id,
                'producto_id' => $valores['id'],
                'cantidad' => $valores['cantidad'],
            ]);
            if (!$recetaProducto) {
                throw new \Exception("Error en la creación del producto para la receta " . $nombre . ".");
            }
        }
    }

    private function _storeReceta()
    {
        $receta = Receta::create([
            'nombre' => session('receta.nombre')
        ]);
        if (!$receta) {
            throw new \Exception("Error en la creación de la receta.");
        }
        return $receta;
    }

    private function checkSession(): void
    {
        if (!session('receta')) {
            throw new \Exception("Error en la creación de la receta.");
        }
    }

    private function _addProductoInSession($producto, $cantidad)
    {
        $productosSession = session('receta.productos');
        $productosSession[$producto->nombre] = [
            'id' => $producto->id,
            'cantidad' => $cantidad,
            'medida' => $producto->medida_nombre
        ];
        session()->put('receta.productos', $productosSession);
    }

    private function _existsProductoInSession($nombre)
    {
        $exists = array_key_exists('arroz', session('receta.productos'));
        if ($exists) {
            throw new \Exception("Ya tienes el producto " . $nombre . " en tu receta.");
        }
    }

    private function _exists($nombre)
    {
        if (Receta::where('nombre', $nombre)->exists()) {
            throw new \Exception("Ya existe una receta llamada " . $nombre);
        }
    }

    private function _createSession($data)
    {
        session()->put('receta', [
            'nombre' => $data['nombre'],
            'precio_unitario' => 0.00,
            'productos' => []
        ]);
    }
}
