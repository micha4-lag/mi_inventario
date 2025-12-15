<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ganancias y Pérdidas</title>

    <style>
        body {
            font-family: Arial;
            background: #f7f1e6;
            margin: 0;
            padding: 0;
        }

        .top-bar {
            background: #614a34;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 26px;
            font-weight: bold;
        }

        .contenedor {
            width: 90%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 14px rgba(0,0,0,0.15);
        }

        .btn-exportar {
            background: #614a34;
            color: white;
            padding: 14px;
            display: block;
            text-align: center;
            font-size: 20px;
            border-radius: 10px;
            text-decoration: none;
            margin-top: 20px;
        }

        .btn-editar {
            color: #d4a017;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-borrar {
            color: #c00000;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="top-bar">Reporte de Ganancias y Pérdidas</div>

<div class="contenedor">

    <h3>Detalle de Productos</h3>

    <table width="100%" border="1" cellspacing="0" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Descripción</th>
            <th>Compra</th>
            <th>Venta</th>
            <th>Stock</th>
            <th>Ganancia</th>
        </tr>

        @foreach($productos as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->nombre }}</td>
            <td>S/ {{ number_format($p->precio_compra, 2) }}</td>
            <td>S/ {{ number_format($p->precio_venta, 2) }}</td>
            <td>{{ $p->stock }}</td>
            <td>S/ {{ number_format(($p->precio_venta - $p->precio_compra) * $p->stock, 2) }}</td>
        </tr>
        @endforeach
    </table>

    <br>

    <h3>Detalle de Gastos</h3>

    <table width="100%" border="1" cellspacing="0" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Descripción</th>
            <th>Monto</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>

        @foreach($lista_gastos as $g)
        <tr>
            <td>{{ $g->id }}</td>
            <td>{{ $g->descripcion }}</td>
            <td>S/ {{ number_format($g->monto, 2) }}</td>
            <td>{{ $g->fecha }}</td>

            <td style="text-align:center;">

                {{-- ✔️ Previene error cuando no existe ID --}}
                @if(isset($g->id))

                    <!-- ✏️ EDITAR -->
                    <a href="{{ route('gastos.editar', $g->id) }}" class="btn-editar">✏️</a>

                    &nbsp;&nbsp;

                    <!-- ❌ ELIMINAR -->
                    <form action="{{ route('gastos.eliminar', $g->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn-borrar" onclick="return confirm('¿Eliminar gasto?')" style="background:none;border:none;cursor:pointer;">
                            ❌
                        </button>
                    </form>

                @endif

            </td>
        </tr>
        @endforeach
    </table>

    <br>

    <h3>Resumen Final</h3>
    <p><b>Ingresos:</b> S/ {{ number_format($ingresos, 2) }}</p>
    <p><b>Gastos:</b> S/ {{ number_format($gastos, 2) }}</p>
    <p><b>Ganancia Neta:</b> S/ {{ number_format($ganancia, 2) }}</p>

    <a href="{{ route('cuestionario') }}" class="btn-exportar">Cuestionario de ventas</a>

</div>

</body>
</html>
