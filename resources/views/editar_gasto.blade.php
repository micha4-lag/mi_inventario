<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Gasto</title>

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

        .campo-label {
            font-weight: bold;
            margin-bottom: 6px;
            display: block;
        }

        .campo-input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            margin-bottom: 16px;
            font-size: 16px;
        }

        .btn-guardar {
            background: #614a34;
            color: white;
            padding: 14px;
            display: block;
            text-align: center;
            font-size: 18px;
            border-radius: 10px;
            text-decoration: none;
            border: none;
            width: 100%;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="top-bar">Editar Gasto</div>

<div class="contenedor">

    <form action="{{ route('gastos.actualizar', $gasto->id) }}" method="POST">
        @csrf

        <label class="campo-label">Descripción del gasto:</label>
        <input type="text" name="descripcion" class="campo-input"
               value="{{ $gasto->descripcion }}" required>

        <label class="campo-label">Monto (S/):</label>
        <input type="number" step="0.01" name="monto" class="campo-input"
               value="{{ $gasto->monto }}" required>

        <label class="campo-label">Fecha:</label>
        <input type="date" name="fecha" class="campo-input"
               value="{{ $gasto->fecha }}" required>

        <button type="submit" class="btn-guardar">Guardar Cambios</button>
    </form>

</div>

</body>
</html>
