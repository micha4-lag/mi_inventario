<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    // ================================================
    // 🔒 FUNCIÓN PARA EVITAR ACCESO A OTROS INVENTARIOS
    // ================================================
    private function asegurarPropietario($producto)
{
    // 👉 PERMITIR ACCESO TOTAL SI ES ADMIN
    if (Auth::user()->role === 'ADMIN') {
        return;
    }

    // 👉 BLOQUEAR SOLO A USUARIOS NORMALES SI NO SON DUEÑOS
    if ($producto->user_id !== Auth::id()) {
        abort(403, 'No tienes permiso para acceder a este producto.');
    }
}


    // ================================================
    // 🟢 GUARDAR NUEVO PRODUCTO
    // ================================================
    public function guardar(Request $request)
    {
        $request->validate([
            'nombre'   => 'required|string|max:255',
            'venta'    => 'required|numeric',
            'compra'   => 'required|numeric',
            'cantidad' => 'required|integer|min:0',
            'imagen'   => 'nullable|image|max:2048'
        ]);

        $ruta = null;

        if ($request->hasFile('imagen')) {
            $ruta = $request->file('imagen')->store('productos', 'public');
        }

        Producto::create([
            'nombre'        => $request->nombre,
            'precio_venta'  => $request->venta,
            'precio_compra' => $request->compra,
            'stock'         => $request->cantidad,
            'imagen'        => $ruta,
            'user_id'       => Auth::id(), // 👈 AGREGADO
        ]);

        return redirect('/inventario')->with('ok', 'producto_guardado');
    }

    // ================================================
    // ✏ MOSTRAR FORMULARIO EDITAR
    // ================================================
    public function editar($id)
    {
        $producto = Producto::findOrFail($id);

        $this->asegurarPropietario($producto);

        return view('editar', compact('producto'));
    }

    // ================================================
    // 🔄 ACTUALIZAR PRODUCTO
    // ================================================
    public function actualizar(Request $request, $id)
    {
        try {
            $producto = Producto::findOrFail($id);

            $this->asegurarPropietario($producto);

            $request->validate([
                'nombre'   => 'required|string|max:255',
                'venta'    => 'required|numeric',
                'compra'   => 'required|numeric',
                'cantidad' => 'required|integer|min:0',
                'imagen'   => 'nullable|image|max:2048'
            ]);

            if ($request->hasFile('imagen')) {
                $producto->imagen = $request->file('imagen')->store('productos', 'public');
            }

            $producto->nombre        = $request->nombre;
            $producto->precio_venta  = $request->venta;
            $producto->precio_compra = $request->compra;
            $producto->stock         = $request->cantidad;

            $producto->save();

            return redirect('/inventario');

        } catch (\Throwable $e) {
            return redirect('/inventario');
        }
    }

    // ================================================
    // 🗑 BORRAR PRODUCTO
    // ================================================
 public function destroy($id)
{
    $producto = Producto::findOrFail($id);

    // Si tiene imagen, eliminarla físicamente
    if ($producto->imagen && file_exists(public_path('imagenes/'.$producto->imagen))) {
        unlink(public_path('imagenes/'.$producto->imagen));
    }

    $producto->delete();

    return redirect()->route('menu')->with('success', 'Producto eliminado correctamente.');
}

}
