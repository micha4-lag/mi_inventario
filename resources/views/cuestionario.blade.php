<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cuestionario – Whi Khiu</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f7f1e6;
            font-family: Arial, sans-serif;
        }

        .top-bar {
            background: #614a34;
            color: white;
            padding: 22px;
            text-align: center;
            font-size: 30px;
            font-weight: bold;
            text-transform: lowercase;
        }

        .contenedor {
            width: 90%;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.15);
        }

        label {
            font-size: 18px;
            color: #614a34;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 14px;
            font-size: 17px;
            border-radius: 10px;
            border: 1px solid #ddd;
            margin-top: 8px;
            margin-bottom: 22px;
            background: #ffffff;
        }

        .btn-descargar {
            width: 100%;
            padding: 16px;
            background: #614a34;
            color: white;
            text-align: center;
            font-size: 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-descargar:hover {
            background: #7a5a42;
        }
    </style>
</head>

<body>

<div class="top-bar">cuestionario</div>

<div class="contenedor">

    <!-- FORMULARIO -->
    <form action="{{ route('informe.pdf') }}" method="GET">

        <!-- NOMBRE DE EMPRESA -->
        <label>Nombre de la empresa o usuario:</label>
        <input type="text" name="empresa" placeholder="Ejemplo: Whi Khiu" required>

        <!-- RUC -->
        <label>RUC:</label>
        <input type="text" name="ruc" placeholder="Ejemplo: 20481234567" required>

        <!-- BOTÓN -->
        <button type="submit" class="btn-descargar">Descargar PDF</button>

    </form>

</div>

</body>
</html>
