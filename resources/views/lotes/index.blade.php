<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lotes</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #fdf9ef;
            font-family: Arial, sans-serif;
        }

        .top-bar {
            width: 100%;
            height: 120px;
            background-color: #614a34;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 28px;
            font-weight: bold;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .contenedor {
            width: 90%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th, table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background: #614a34;
            color: white;
        }

        .btn-agregar {
            display: inline-block;
            background: #614a34;
            color: white;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 18px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="top-bar">Lotes</div>

    <div class="contenedor">

        <!-- BOTÓN CREAR LOTE -->
        <a href="{{ route('lotes.crear') }}" class="btn-agregar">+ Crear Nuevo Lote</a>

        @if ($lotes->count() == 0)
            <p style="text-align:center; font-size:18px; color:#614a34; margin-top:20px;">
                No hay lotes registrados.
            </p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Nombre del Lote</th>
                        <th>Fecha</th>
                        <th>Cantidad Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lotes as $lote)
                        <tr>
                            <td>{{ $lote->nombre }}</td>
                            <td>{{ $lote->fecha }}</td>
                            <td>{{ $lote->cantidad_total }}</td>
                            <td>
                                <a href="#" style="color:#614a34; font-weight:bold;">Ver</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

    </div>

</body>
</html>
