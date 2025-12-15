<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        /* ================================
            BOTÓN FLOTANTE + AGREGAR
        ================================== */
        .btn-agregar {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 70px;
            height: 70px;
            background-color: #614a34;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 45px;
            font-weight: bold;
            text-decoration: none;
            box-shadow: 0px 8px 18px rgba(0,0,0,0.25);
            z-index: 9999;
            cursor: pointer;
            transition: 0.25s;
        }

        .btn-agregar:hover {
            transform: scale(1.12);
            background-color: #7a6048;
        }

        /* ================================
            BOTÓN FLOTANTE INFORME 📄
        ================================== */
        .btn-informe {
            position: fixed;
            bottom: 30px;
            right: 115px; 
            width: 70px;
            height: 70px;
            background-color: #614a34;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 40px;
            text-decoration: none;
            box-shadow: 0px 8px 18px rgba(0,0,0,0.25);
            z-index: 9999;
            cursor: pointer;
            transition: 0.25s;
        }

        .btn-informe:hover {
            transform: scale(1.12);
            background-color: #7a6048;
        }


        /* ================================
            BOTÓN FLOTANTE GASTOS 🧾
        ================================== */
        .btn-gastos {
            position: fixed;
            bottom: 30px;
            right: 200px; /* al lado del informe */
            width: 70px;
            height: 70px;
            background-color: #614a34;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 38px;
            text-decoration: none;
            box-shadow: 0px 8px 18px rgba(0,0,0,0.25);
            z-index: 9999;
            cursor: pointer;
            transition: 0.25s;
        }

        .btn-gastos:hover {
            transform: scale(1.12);
            background-color: #7a6048;
        }



        body {
            margin: 0;
            padding: 0;
            background-color: #fdf9ef;
            font-family: Arial, sans-serif;
            overflow-x: hidden;
        }

        .top-bar {
            width: 100%;
            height: 120px;
            background-color: #614a34;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 20;
            display: flex;
            align-items: center;
        }

        .titulo {
            color: white;
            font-size: 28px;
            font-weight: bold;
            position: absolute;
            left: 50%;
            top: 40px;
            transform: translateX(-50%);
        }

        .contenido {
            padding-top: 150px;
            width: 100%;
        }

        /* TARJETA DE PRODUCTO */
        .card-producto {
            width: 90%;
            margin: 10px auto;
            background: #ffffff;
            border-radius: 18px;
            padding: 15px 25px;
            box-shadow: 0px 6px 18px rgba(0,0,0,0.12);
            display: grid;
            grid-template-columns: 120px 1fr 100px 120px 120px 120px 60px;
            align-items: center;
            border: 1px solid #e5dccc;
        }

        .img-producto {
            width: 90px;
            height: 90px;
            border-radius: 14px;
            object-fit: cover;
            background: #f5f2eb;
            margin: auto;
        }

        .nombre-producto {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            color: #4b3929;
        }

        .dato-numero {
            font-size: 22px;
            font-weight: bold;
            color: #614a34;
            text-align: center;
        }

        .dato-label {
            font-size: 14px;
            text-align: center;
            color: #7a6653;
        }

        .edit-btn {
            font-size: 28px;
            text-decoration: none;
            color: #614a34;
            margin-left: 10px;
        }

        .edit-btn:hover {
            opacity: 0.6;
        }
        
    </style>
</head>

<body>

    <div class="top-bar">
        <div class="titulo">Inventario</div>
    </div>

    <div class="contenido">

        <!-- BUSCADOR -->
        <div class="search-container">
            <div class="search-box">
                <input type="text" id="buscar" placeholder="Buscar producto..." onkeyup="mostrarSugerencias()">
                <button class="btn-search" onclick="buscarProducto()">
                    <svg width="50" height="35" viewBox="0 0 24 24" fill="none">
                        <path d="M10.5 3a7.5 7.5 0 015.917 12.284l4.149 4.149-1.415 1.415-4.149-4.149A7.5 7.5 0 1110.5 3zm0 2a5.5 5.5 0 100 11 5.5 5.5 0 000-11z" fill="white"/>
                    </svg>
                </button>
            </div>
            <div id="sugerencias" class="sugerencias oculto"></div>
        </div>

        @foreach ($productos as $p)
        <div class="card-producto">

            <img src="{{ $p->imagen ? asset('storage/'.$p->imagen) : '/imagenes/producto-ejemplo.png' }}"
                 class="img-producto">

            <div class="nombre-producto">{{ $p->nombre }}</div>

            <div>
                <div class="dato-label">STOCK</div>
                <div class="dato-numero">{{ $p->stock }}</div>
            </div>

            <div>
                <div class="dato-label">COMPRA</div>
                <div class="dato-numero">S/ {{ number_format($p->precio_compra, 2) }}</div>
            </div>

            <div>
                <div class="dato-label">VENTA</div>
                <div class="dato-numero">S/ {{ number_format($p->precio_venta, 2) }}</div>
            </div>

            <div>
                <div class="dato-label">TOTAL</div>
                <div class="dato-numero">
                    S/ {{ number_format($p->precio_venta * $p->stock, 2) }}
                </div>
            </div>

            <!-- ✏️ EDITAR -->
            <a class="edit-btn" href="/producto/{{ $p->id }}/editar" title="Editar">✏️</a>

            <!-- 🗑️ BORRAR -->
            <form action="{{ route('producto.borrar', $p->id) }}" 
                method="POST" 
                style="margin:0; padding:0;"
                onsubmit="return confirm('¿Seguro que deseas borrar este producto?');">
                @csrf
                @method('DELETE')
                <button class="btn-delete" title="Borrar">🗑️</button>
            </form>

        </div>
        @endforeach

    </div>

    <!-- BOTÓN FLOTANTE GASTOS 🧾 -->
    <a href="/gastos" class="btn-gastos">🧾</a>

    <!-- BOTÓN FLOTANTE INFORME -->
    <a href="/informe" class="btn-informe">📄</a>

    <!-- BOTÓN FLOTANTE AGREGAR -->
    <a href="/agregar" class="btn-agregar">+</a>


</body>
</html>
