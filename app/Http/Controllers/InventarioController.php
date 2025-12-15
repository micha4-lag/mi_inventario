<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index()
    {
        // ✔ AHORA MUESTRA TODOS LOS PRODUCTOS SIN USAR user_id
        $productos = Producto::all();

        return view('inventario', compact('productos'));
    }
}
