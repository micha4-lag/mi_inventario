    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Gestión de Lotes</title>

        <style>
            body {
                margin: 0;
                font-family: Arial, sans-serif;
                background: #f7f1e6;
                color: #333;
            }

            .top-bar {
                width: 100%;
                background: #614a34;
                color: #fff;
                text-align: center;
                padding: 25px 10px;
                font-size: 28px;
                font-weight: bold;
            }

            .container {
                width: 90%;
                max-width: 1100px;
                margin: 25px auto 40px auto;
            }

            .card {
                background: #ffffff;
                border-radius: 18px;
                padding: 20px 25px;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                margin-bottom: 25px;
            }

            .card-title {
                font-size: 20px;
                font-weight: bold;
                margin-bottom: 15px;
                color: #614a34;
            }

            .form-row {
                margin-bottom: 12px;
            }

            .form-label {
                display: block;
                font-size: 14px;
                margin-bottom: 5px;
                color: #614a34;
            }

            .form-input {
                width: 100%;
                padding: 10px 12px;
                border-radius: 10px;
                border: 1px solid #d1c1ad;
                font-size: 14px;
                box-sizing: border-box;
            }

            .btn-main {
                display: block;
                width: 100%;
                padding: 12px;
                border-radius: 12px;
                border: none;
                background: #614a34;
                color: #fff;
                font-size: 16px;
                font-weight: bold;
                cursor: pointer;
                margin-top: 10px;
            }

            .btn-main:hover {
                opacity: 0.9;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 13px;
                margin-top: 10px;
            }

            th {
                background: #f2e7d8;
                padding: 8px;
                border: 1px solid #cbb7a4;
                color: #614a34;
                text-align: left;
            }

            td {
                background: #fff;
                padding: 8px;
                border: 1px solid #e0d2c3;
            }

            .small {
                font-size: 12px;
                color: #777;
                margin-top: 5px;
            }
        </style>
    </head>

    <body>

        <div class="top-bar">
            Gestión de Lotes
        </div>

        <div class="container">

            <div class="card">
                <div class="card-title">Hola mundo de lotes 😊</div>
                <p class="small">
                    Aquí podrás registrar lotes grandes de productos y luego distribuirlos en tu inventario.
                </p>
            </div>

            <div class="card">
                <div class="card-title">Registrar nuevo lote</div>

                <form action="{{ route('lotes.store') }}" method="POST">
    @csrf

    <div class="form-row">
        <label class="form-label">Nombre del lote</label>
        <input type="text" name="nombre" class="form-input"
               placeholder="Ejemplo: Fardo interiores diciembre">
    </div>

    <div class="form-row">
        <label class="form-label">Cantidad total recibida</label>
        <input type="number" name="cantidad_total" class="form-input"
               placeholder="Ejemplo: 120">
    </div>

    <div class="form-row">
        <label class="form-label">Fecha de llegada</label>
        <input type="date" name="fecha" class="form-input">
    </div>

    <button class="btn-main" type="submit">
        Guardar Lote
    </button>
</form>

            </div>

            <div class="card">
                <div class="card-title">Lotes registrados</div>

                <table>
                    <tr>
                        <th>ID</th>
                        <th>Nombre del lote</th>
                        <th>Grupo</th>
                        <th>Cantidad total</th>
                        <th>Fecha llegada</th>
                    </tr>

                    <tr>
                        <td>1</td>
                        <td>Ejemplo: Fardo interiores diciembre</td>
                        <td>Interiores mujer</td>
                        <td>120</td>
                        <td>10/12/2025</td>
                    </tr>
                </table>

                <p class="small">
                    * Ejemplo de vista, luego se llenará con datos reales.
                </p>
            </div>

        </div>

    </body>
    </html>
