ESTE ES EL FORMULARIO CORRECTO


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #fdf9ef;
            font-family: Arial, sans-serif;
            overflow-x: hidden;
            overflow-y: auto;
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
            margin: 20px auto 40px auto;
            display: flex;
            gap: 25px;
            align-items: flex-start;
        }

        .camara-box {
            width: 260px;
            height: 260px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #614a34;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            overflow: hidden;
        }

        .camara-box img {
            width: 120px;
            opacity: 0.7;
            transition: 0.2s;
        }

        .preview-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 18px;
        }

        .formulario {
            flex: 1;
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

        .input-box input {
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

    <div class="top-bar">Inventario</div>

    <form action="{{ route('guardar.producto') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="contenedor">

            <!-- Caja cámara -->
            <div class="camara-box" onclick="document.getElementById('inputFile').click()">
                <img id="iconoCamara" src="https://cdn-icons-png.flaticon.com/512/685/685655.png">
                <span id="textoCamara">Toca para agregar imagen</span>
            </div>

            <!-- Formulario -->
            <div class="formulario">
                <div class="input-box">
                    <label>Nombre del Producto</label>
                    <input type="text" name="nombre" required>
                </div>

                <div class="input-box">
                    <label>Precio de Venta</label>
                    <input type="number" name="venta" step="0.01" required>
                </div>

                <div class="input-box">
                    <label>Precio de Compra</label>
                    <input type="number" name="compra" step="0.01" required>
                </div>

                <div class="input-box">
                    <label>Cantidad Inicial</label>
                    <input type="number" name="cantidad" min="0" required>
                </div>

                <button type="submit" class="btn-guardar">Guardar Producto</button>
            </div>

        </div>

        <!-- input file oculto (SOLO UNO) -->
        <input type="file" id="inputFile" name="imagen" accept="image/*" style="display:none">
    </form>

    <script>
        document.getElementById("inputFile").addEventListener("change", function(event) {
            const archivo = event.target.files[0];
            if (!archivo) return;

            const lector = new FileReader();
            lector.onload = function(e) {
                const camaraBox = document.querySelector(".camara-box");
                camaraBox.innerHTML = `<img src="${e.target.result}" class="preview-img">`;
            };
            lector.readAsDataURL(archivo);
        });
    </script>
    <!-- BOTÓN PARA IR A AGREGAR LOTE -->
<div style="width:90%; margin:20px auto; text-align:center;">
    <a href="{{ route('lotes.index') }}" 
       style="
        display:block;
        background:#614a34;
        padding:15px;
        border-radius:12px;
        color:white;
        text-decoration:none;
        font-size:18px;
        font-weight:bold;">
       Agregar Lote
    </a>
</div>


</body>
</html>
