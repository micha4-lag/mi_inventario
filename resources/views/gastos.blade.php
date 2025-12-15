<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Gastos – Whi Khiu</title>

<style>
body {
    background: #f7f1e6;
    font-family: Arial;
}

.top-bar {
    background: #614a34;
    padding: 20px;
    color: white;
    font-size: 26px;
    text-align: center;
    font-weight: bold;
}

.contenedor {
    width: 90%;
    margin: 20px auto;
    background: #ffffff;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
}

label {
    font-size: 18px;
    font-weight: bold;
    color: #614a34;
}

input, button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 10px;
    border: 1px solid #ccc;
    font-size: 16px;
}

button {
    background: #614a34;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #7a6048;
}
</style>
</head>

<body>

<div class="top-bar">Registrar Gastos</div>

<div class="contenedor">

    <form action="{{ route('gastos.store') }}" method="POST">
        @csrf

        <label>Descripción del gasto:</label>
        <input type="text" name="descripcion" required>

        <label>Monto (S/):</label>
        <input type="number" step="0.01" name="monto" required>

        <label>Fecha:</label>
        <input type="date" name="fecha" required>

        <button type="submit">Guardar Gasto</button>
    </form>

</div>

</body>
</html>
