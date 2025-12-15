<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">

<style>

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f7f1e6;
    color: #333;
}

/* ENCABEZADO */
.header {
    width: 100%;
    background: #614a34;
    padding: 35px;
    text-align: center;
    color: white;
    font-size: 32px;
    font-weight: bold;
    border-bottom-left-radius: 40px;
    border-bottom-right-radius: 40px;
}

/* TABLA SUPERIOR (ES LA CLAVE PARA QUE FUNCIONE EN PDF) */
.top-table {
    width: 92%;
    margin: 25px auto;
    border-collapse: collapse;
}

.left-box {
    background: white;
    border: 2px solid #614a34;
    border-radius: 14px;
    padding: 15px;
}

.stats-box {
    width: 100%;
}

.stat-item {
    background: #f2e7d8;
    border: 2px solid #614a34;
    border-radius: 14px;
    padding: 10px;
    text-align: center;
    margin-bottom: 10px;
    font-size: 15px;
}

.section-title {
    width: 92%;
    margin: 25px auto 10px;
    padding: 10px;
    background: #614a34;
    color: white;
    border-radius: 8px;
    font-size: 18px;
}

table {
    width: 92%;
    margin: 0 auto 25px auto;
    border-collapse: collapse;
    font-size: 13px;
}

th {
    background: #f2e7d8;
    border: 1px solid #cbb7a4;
    padding: 7px;
    color: #614a34;
}

td {
    background: white;
    border: 1px solid #ddd;
    padding: 6px;
}

.summary-box {
    width: 92%;
    margin: 30px auto;
    padding: 15px;
    font-size: 16px;
    background: #f2e7d8;
    border: 2px solid #614a34;
    border-radius: 12px;
}

</style>
</head>




<body>

<!-- ENCABEZADO -->
<div class="header">{{ $empresa }}</div>


<!-- ⭐⭐⭐ DISEÑO SUPERIOR USANDO TABLA (ESTO ES LO QUE HARÁ QUE SE VEA EXACTO) ⭐⭐⭐ -->
<table class="top-table">
    <tr>
        <!-- BLOQUE IZQUIERDO -->
        <td style="width:55%; vertical-align: top;">
            <div class="left-box">
                <div><b>Nombre de la empresa:</b> {{ $empresa }}</div>
                <br>
                <div><b>RUC:</b> {{ $ruc }}</div>
                <br>
                <div><b>Fecha de descarga:</b> {{ $fecha_descarga }}</div>
                <br>
                <div><b>Ubicación:</b> Perú</div>
            </div>
        </td>

        <!-- BLOQUE DERECHO CON ESTADÍSTICAS -->
        <td style="width:45%; vertical-align: top; padding-left:15px;">
            <div class="stat-item"><b>Total productos</b><br>{{ $productos->count() }}</div>

            <div class="stat-item"><b>Total ingresos</b><br>
                S/ {{ number_format($ingresos,2) }}
            </div>

            <div class="stat-item"><b>Total gastos</b><br>
                S/ {{ number_format($gastos,2) }}
            </div>

            <div class="stat-item"><b>Ganancia neta</b><br>
                S/ {{ number_format($ganancia,2) }}
            </div>
        </td>
    </tr>
</table>






<!-- ===================== PRODUCTOS ===================== -->
<div class="section-title">Productos registrados</div>
<table>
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
        <td>S/ {{ number_format($p->precio_compra,2) }}</td>
        <td>S/ {{ number_format($p->precio_venta,2) }}</td>
        <td>{{ $p->stock }}</td>
        <td>S/ {{ number_format(($p->precio_venta - $p->precio_compra) * $p->stock,2) }}</td>
    </tr>
    @endforeach
</table>






<!-- ================== HISTÓRICO ================== -->
<div class="section-title">Reporte histórico de inventario</div>

<table>
    <tr>
        <th>Producto</th>
        <th>Cantidad total</th>
        <th>Disponible</th>
    </tr>

    @foreach($productos as $p)
    <tr>
        <td>{{ $p->nombre }}</td>
        <td>{{ $p->stock }}</td>
        <td>{{ $p->stock }}</td>
    </tr>
    @endforeach
</table>


<!-- ===================== REPORTE HISTÓRICO ===================== -->
<div class="section-title">Reporte histórico de inventario</div>

<table>
    <tr>
        <th>Producto</th>
        <th>Cantidad total</th>
        <th>Disponible</th>
    </tr>

    @foreach($productos as $p)
    <tr>
        <td>{{ $p->nombre }}</td>
        <td>{{ $p->stock }}</td>
        <td>{{ $p->stock }}</td>
    </tr>
    @endforeach
</table>



<!-- ===================== INVENTARIO POR ALMACÉN ===================== -->
<div class="section-title">Inventario por almacén</div>

<table>
    <tr>
        <th>SKU</th>
        <th>Producto</th>
        <th>Almacén</th>
        <th>Valor</th>
    </tr>

    @foreach($productos as $p)
    <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->nombre }}</td>
        <td>1</td>
        <td>S/ {{ number_format($p->precio_venta * $p->stock, 2) }}</td>
    </tr>
    @endforeach
</table>



</body>
</html>
     