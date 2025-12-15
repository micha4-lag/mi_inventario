<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Ventas</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: #f5e9d3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .fullscreen-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            animation: fadeInOut 4s ease-in-out forwards;
        }

        @keyframes fadeInOut {
            0% { opacity: 0; transform: scale(1.05); }
            20% { opacity: 1; transform: scale(1); }
            80% { opacity: 1; transform: scale(1); }
            100% { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>

@php
    // 🔥 Cerrar sesión automáticamente al entrar a la animación
    Auth::logout();
@endphp

<script>
    setTimeout(() => {
        // Siempre ir al login
        window.location.href = "{{ route('login') }}";
    }, 4000);
</script>

<img src="{{ asset('imagenes/logo_stock.png') }}"
     alt="Stock Ventas"
     class="fullscreen-logo">

</body>
</html>
