<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lote;

class LoteController extends Controller
{
    // LISTAR LOTES
    public function index()
    {
        $lotes = Lote::orderBy('fecha', 'desc')->get();
        return view('lotes.index', compact('lotes'));
    }

    // MOSTRAR FORMULARIO
    public function create()
    {
        return view('lotes.create');
    }

    // GUARDAR LOTE
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'fecha' => 'required|date',
            'cantidad_total' => 'required|integer|min:1',
        ]);

        Lote::create([
            'nombre' => $request->nombre,
            'fecha' => $request->fecha,
            'cantidad_total' => $request->cantidad_total,
            'cantidad_clasificada' => 0,
            'cantidad_pendiente' => $request->cantidad_total,
            'estado' => 'abierto',
        ]);

        return redirect()->route('lotes.index')->with('ok', 'Lote registrado');
    }
}   