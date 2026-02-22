<?php

namespace App\Services;

use App\Models\Categoria;
use App\Models\Producto;

class AppService
{
    private $recount;

    public function recount()
    {
        $this->_recount();
        $this->_putSession();
    }

    //
    private function _recount()
    {
        $this->recount = [
            'categorias' => Categoria::count(),
            'productos' => Producto::count(),
        ];
    }

    private function _putSession()
    {
        session()->put('recount', $this->recount);
    }
}
