<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gasto;

class GastoController extends Controller
{
    public function index()
    {
        return view('gastos'); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required',
            'monto'       => 'required|numeric',
            'fecha'       => 'required|date'
        ]);

        $gasto = new Gasto();
        $gasto->descripcion = $request->descripcion;
        $gasto->monto       = $request->monto;
        $gasto->fecha       = $request->fecha;
        $gasto->save();

        return redirect()->route('gastos')->with('ok', 'Gasto registrado');
    }

    // FORMULARIO EDITAR
    public function edit($id)
    {
        $gasto = Gasto::findOrFail($id);
        return view('editar_gasto', compact('gasto'));
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        $request->validate([
            'descripcion' => 'required',
            'monto'       => 'required|numeric',
            'fecha'       => 'required|date'
        ]);

        $gasto = Gasto::findOrFail($id);
        $gasto->descripcion = $request->descripcion;
        $gasto->monto       = $request->monto;
        $gasto->fecha       = $request->fecha;
        $gasto->save();

        return redirect()->route('informe')->with('ok', 'Gasto actualizado');
    }

    // ELIMINAR
    public function destroy($id)
    {
        $gasto = Gasto::findOrFail($id);
        $gasto->delete();

        return redirect()->route('informe')->with('ok', 'Gasto eliminado');
    }
}
