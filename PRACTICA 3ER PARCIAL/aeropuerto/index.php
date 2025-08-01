<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AEROLINEAS</title>
    <script src="index.js"></script>
</head>

<body>
    <section>
        <header>
            <h1>AEROLINEAS</h1>
        </header>
        <article>
            <label for="modelo">Seleccione modelo de la aeronave</label>
            <input type="text" name="modelo" id="modelo">
            <span id="validez"></span>
        </article>
        <div id="divModelo"></div>
        <div id="divTabla">
            <table id="tabla">
                <tr>
                    <th>Matricula</th>
                    <th>fechaIngreso</th>
                    <th>Capacidad</th>
                    <th>Distribucion</th>
                </tr>

            </table>
        </div>
    </section>
</body>

</html>