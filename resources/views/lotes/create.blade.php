<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Lote</title>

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
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .input-box {
            background: white;
            padding: 14px 18px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            margin-bottom: 18px;
        }

        .input-box label {
            display: block;
            font-size: 14px;
            color: #7a6653;
            margin-bottom: 4px;
        }

        .input-box input,
        .input-box select {
            width: 100%;
            border: none;
            outline: none;
            font-size: 17px;
            color: #4b3929;
        }

        .btn-guardar {
            width: 100%;
            background: #614a34;
            color: white;
            border: none;
            padding: 15px;
            text-align: center;
            font-size: 20px;
            border-radius: 14px;
            margin-top: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-guardar:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <div class="top-bar">Crear Nuevo Lote</div>

    <div class="contenedor">

        <form action="{{ route('lotes.store') }}" method="POST">
            @csrf

            <!-- Nombre del lote -->
            <div class="input-box">
                <label>Nombre del Lote</label>
                <input type="text" name="nombre" required>
            </div>

            <!-- Fecha -->
            <div class="input-box">
                <label>Fecha de Llegada</label>
                <input type="date" name="fecha" required>
            </div>

            <!-- Cantidad total -->
            <div class="input-box">
                <label>Cantidad Total</label>
                <input type="number" name="cantidad_total" min="1" required>
            </div>

            <!-- Grupo o categoría -->
            <div class="input-box">
                <label>Categoría del Lote</label>
                <select name="categoria" required>
                    <option value="">Seleccione</option>
                    <option value="Interiores Hombre">Interiores Hombre</option>
                    <option value="Interiores Mujer">Interiores Mujer</option>
                    <option value="Medias">Medias</option>
                    <option value="Casacas">Casacas</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>

            <button type="submit" class="btn-guardar">Guardar Lote</button>

        </form>

    </div>

</body>
</html>
