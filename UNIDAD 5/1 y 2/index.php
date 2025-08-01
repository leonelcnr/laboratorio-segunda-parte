<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == 'POST' && isset($_POST['agregarInmueble'])) {
        header('Location: formulario.php');
    }
    $con = new mysqli('localhost', 'root', '', 'inmobiliaria') or die("ERROR CONEXION"); // CONEXION
    $query = 'SELECT * FROM `inmueble` ORDER BY `idInmueble` DESC LIMIT 40';
    $resultado = $con->query($query);
    ?>
    <section>
        <article>
            <h1> INMUEBLES </h1>
            <?php
            $titulos = false;
            // $titulos = array_keys($resultado->fetch_array(MYSQLI_ASSOC)); NO SABIA QUE SE PODIA HACER ESTO, PARA LA PROX
            $titulos = ['id', 'Tipo Inmueble', 'Domicilio', 'Cantidad Dormitorios', 'Mejoras', 'Cantidad Baños', 'Observaciones'];
            if ($resultado) {
                echo "<table>";
                echo '<tr>';
                echo '<thead>';
                foreach ($titulos as $titulo) {
                    echo '<th>';
                    echo $titulo;
                    echo '</th>';
                }
                echo '</tr>';
                echo '</thead>';

                while ($inmuebles = $resultado->fetch_array(MYSQLI_ASSOC)) {
                    foreach ($inmuebles as $nombre_columna => $valor_columna) {
                        echo '<td>';
                        echo $valor_columna;
                        echo '<br>';
                        echo '</td>';
                    }
                    echo '</tr>';
                }
                echo "</table>";
            }
            $con->close();
            ?>
        </article>
        <form action="index.php" method="post">
            <button type="submit" name="agregarInmueble" class="botonFlotante"><span>Agregar Inmueble</span></button>
        </form>
    </section>

</body>

</html>