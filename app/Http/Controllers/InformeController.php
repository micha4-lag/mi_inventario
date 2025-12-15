<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use Barryvdh\DomPDF\Facade\Pdf; // Importar PDF correctamente
use App\Models\Gasto; // <-- NECESARIO para obtener gastos reales

class InformeController extends Controller
{
    /**
     * 📌 Mostrar el informe en pantalla (HTML)
     */
    public function index()
    {
        // Obtener todos los productos
        $productos = Producto::all();

        // Calcular ingresos = precio_venta × stock
        $ingresos = $productos->sum(function ($p) {
            return $p->precio_venta * $p->stock;
        });

        // ✅ Calcular gastos reales desde la tabla "gastos"
        $gastos = Gasto::sum('monto');

        // ✅ Obtener lista completa de gastos (LO NUEVO)
        $lista_gastos = Gasto::orderBy('fecha', 'desc')->get();

        // Calcular ganancia
        $ganancia = $ingresos - $gastos;

        // Retornar vista HTML informe.blade.php
        return view('informe', compact('ingresos', 'gastos', 'ganancia', 'productos', 'lista_gastos'));
    }

    /**
     * 📌 Vista cuestionario (CORREGIDA SOLO LO NECESARIO)
     */
    public function cuestionario()
{
    // Obtener productos
    $productos = Producto::all();

    // Calcular ingresos
    $ingresos = $productos->sum(function ($p) {
        return $p->precio_venta * $p->stock;
    });

    // Calcular gastos reales
    $gastos = Gasto::sum('monto');

    // AGREGADO → LISTA COMPLETA DE GASTOS PARA LA TABLA
    $lista_gastos = Gasto::all();

    // Calcular ganancia neta
    $ganancia = $ingresos - $gastos;

    // DEVOLVER TODO SIN CAMBIAR NADA
    return view('cuestionario', compact(
        'productos',
        'ingresos',
        'gastos',
        'ganancia',
        'lista_gastos' // AGREGADO
    ));
}

    /**
     * 📌 Exportar el reporte en PDF
     */
    public function generarPDF(Request $request)
{
    $productos = Producto::all();

    $ingresos = $productos->sum(fn($p) => $p->precio_venta * $p->stock);
    $gastos = Gasto::sum('monto');
    $ganancia = $ingresos - $gastos;

    // 🟤 Recibir datos del cuestionario
    $empresa = $request->empresa;
    $ruc = $request->ruc;
    $fecha_descarga = date('d/m/Y');

    $lista_gastos = Gasto::all();

    $pdf = Pdf::loadView('informe_pdf', compact(
        'productos',
        'ingresos',
        'gastos',
        'ganancia',
        'empresa',
        'ruc',
        'fecha_descarga',
        'lista_gastos'
    ))->setPaper('a4','portrait');

    return $pdf->download('reporte_whi_khiu.pdf');
}

}
