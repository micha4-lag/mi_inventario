<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { margin:0; padding:0; background:#fdf9ef; font-family:Arial; }

        .top-bar {
            width:100%; height:120px; background:#614a34;
            display:flex; justify-content:center; align-items:center;
            color:white; font-size:28px; font-weight:bold;
            position:fixed; top:0; left:0; z-index:10;
        }

        .contenedor {
            width:90%;
            margin:150px auto 20px auto;
            display:flex; gap:25px;
        }

        .camara-box {
            width:260px; height:260px; background:white; border-radius:18px;
            display:flex; justify-content:center; align-items:center;
            flex-direction:column; box-shadow:0 6px 15px rgba(0,0,0,0.15);
            cursor:pointer; color:#614a34;
        }

        .camara-box img {
            width:120px; height:auto;
        }

        .input-box {
            background:white; padding:14px; border-radius:14px;
            margin-bottom:18px; box-shadow:0 4px 12px rgba(0,0,0,0.1);
        }

        .btn-guardar {
            width:100%; background:#614a34; color:white; padding:15px;
            font-size:20px; border-radius:14px; border:none; cursor:pointer;
        }
    </style>
</head>

<body>

<div class="top-bar">Editar Producto</div>

<div class="contenedor">

    <!-- 🔥 CUADRO CLICK PARA CAMBIAR IMAGEN -->
    <div class="camara-box" onclick="document.getElementById('imagenNueva').click()">

        <!-- Vista previa actual -->
        <img id="preview"
             src="{{ $producto->imagen ? asset('storage/'.$producto->imagen) : 'https://cdn-icons-png.flaticon.com/512/685/685655.png' }}">

        <span>Cambiar imagen</span>
    </div>

    <!-- FORMULARIO EDITAR -->
    <form class="formulario"
          action="{{ route('producto.actualizar', $producto->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <!-- INPUT OCULTO PARA SUBIR IMAGEN -->
        <input type="file" id="imagenNueva" name="imagen" style="display:none;" onchange="mostrarPreview(this)">

        <div class="input-box">
            <label>Nombre del Producto</label>
            <input type="text" name="nombre" value="{{ $producto->nombre }}" required>
        </div>

        <div class="input-box">
            <label>Precio de Venta</label>
            <input type="number" name="venta" step="0.01" value="{{ $producto->precio_venta }}" required>
        </div>

        <div class="input-box">
            <label>Precio de Compra</label>
            <input type="number" name="compra" step="0.01" value="{{ $producto->precio_compra }}" required>
        </div>

        <div class="input-box">
            <label>Cantidad</label>
            <input type="number" name="cantidad" value="{{ $producto->stock }}" required>
        </div>

        <button class="btn-guardar">Guardar Cambios</button>

    </form>

</div>

<!-- 🔥 SCRIPT PARA PREVISUALIZAR IMAGEN -->
<script>
function mostrarPreview(input) {
    if (input.files && input.files[0]) {
        let lector = new FileReader();
        lector.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
        }
        lector.readAsDataURL(input.files[0]);
    }
}
</script>

</body>
</html>
