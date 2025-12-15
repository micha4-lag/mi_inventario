<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle Lote</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="top-bar">Lote: {{ $lote->nombre }}</div>
    <div class="contenedor">
        <p><strong>Fecha:</strong> {{ $lote->fecha }}</p>
        <p><strong>Total:</strong> {{ $lote->cantidad_total }}</p>
        <p><strong>Pendiente:</strong> {{ $lote->cantidad_pendiente }}</p>

        <h3>Distribuir por categoría</h3>

        <form action="{{ route('lotes.distribuir', $lote->id) }}" method="POST">
            @csrf

            <table>
                <thead>
                    <tr>
                        <th>Categoría</th>
                        <th>Cantidad a asignar</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($categorias as $cat)
                    <tr>
                        <td>{{ $cat->nombre }}</td>
                        <td>
                            <input type="hidden" name="categoria_id[]" value="{{ $cat->id }}">
                            <input type="number" name="cantidad[]" min="0" value="0">
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <button type="submit" class="btn-guardar">Distribuir</button>
        </form>

        <h3>Detalles actuales</h3>
        @foreach($lote->detalles as $d)
            <div>
                {{ $d->categoria->nombre }}: {{ $d->cantidad }}
            </div>
        @endforeach
    </div>
</body>
</html>
