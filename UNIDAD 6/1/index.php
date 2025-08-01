<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EJERCICIO 1</title>
    <script src="index.js"></script>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <section>
        <article>
            <header>
                <h1>Ingrese una ciudad</h1>
            </header>
            <select name="pais" id="comboPaises">
                <option value="0">----</option>
                <?php
                include_once("Paises.class.php");
                $paises = Paises::getPaisesBD();
                foreach ($paises as $pais) {
                    echo "<option value='" . $pais->getId() . "'>" . $pais->getNombre() . "</option>";
                }
                ?>
            </select>
            <table class="Ciudades">
                <thead>
                    <tr>
                        <th colspan="2">
                            CIUDADES DEL PAIS SELECCIONADO
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            CIUDAD 1
                        </td>
                        <td>
                            <div id="ciudad-0"></div>
                        </td>
                    </tr>
                    <tr>
                        <td>CIUDAD 2</td>
                        <td>
                            <div id="ciudad-1"></div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            CIUDAD 3
                        </td>
                        <td>
                            <div id="ciudad-2"></div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </article>

    </section>

</body>

</html>