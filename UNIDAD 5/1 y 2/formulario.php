<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingreso</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == 'POST' && isset($_POST['volver'])) {
        header('Location: index.php');
    }


    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar'])) {
        // no se pueden ingresar cosas vacias 
        $tipoDomicilio = htmlspecialchars($_POST['tipoDomiciio']);
        $domicilio = htmlspecialchars($_POST['domicilio']);
        $mejoras = htmlspecialchars($_POST['mejoras']);
        $cantidadDormitorios = htmlspecialchars($_POST['cantidadDormitorios']);
        $cantidadBanios = htmlspecialchars($_POST['cantidadBanios']);
        $observaciones = htmlspecialchars($_POST['observaciones']) ?? '';

        $con = new mysqli('localhost', 'root', '', 'inmobiliaria') or die("ERROR CONEXION");
        $consulta = "INSERT INTO `inmueble`(`tipoInmueble`, `domicilio`, `cantidadDormitorios`, `mejoras`, `cantidadBanios`, `observacion`) VALUES ( '$tipoDomicilio' , '$domicilio' , '$cantidadDormitorios','$mejoras','$cantidadBanios','$observaciones')";

        $resultado = $con->query($consulta);
        if ($resultado) {
            echo "OPERACION EXITOSA";
        } else {
            echo "error";
        }

        $con->close();
    }

    ?>
    <section>
        <article>
            <form id="formulario" action="formulario.php" method="post">
                <header>
                    <h1>Ingreso de inmuebles</h1>
                </header>
                <div class="contenedorInputs">
                    <div class="fila">
                        <div class="divInputs">
                            <label for="tipoDomicilio">Tipo Domicilio</label>
                            <input type="text" name="tipoDomiciio" required>
                        </div>
                        <div class="divInputs">
                            <label for="tipoDomicilio">Domicilio</label>
                            <input type="text" name="domicilio" required>
                        </div>
                    </div>
                    <div class="fila-1">
                        <div class="divInputs">
                            <label for="mejoras">Mejoras</label>
                            <input type="text" name="mejoras" required>
                        </div>
                        <div class="divInputs">
                            <label for="tipoDomicilio">Cantidad Dormitorios</label>
                            <input type='number' name="cantidadDormitorios" class="input-chico" required>
                        </div>
                        <div class="divInputs">
                            <label for="">Cantidad Baños</label>
                            <input type="number" name="cantidadBanios" class="input-chico" required>
                        </div>
                    </div>
                    <div class="fila-2">
                        <div class="divInputs" id="observaciones">
                            <label for="">Observaciones</label>
                            <textarea name="observaciones"></textarea>
                        </div>
                    </div>
                </div>
                <div id="divBoton">
                    <button type="submit" name="agregar"><span>Agregar inmueble</span></button>
                </div>
                <!-- podria generar todo esto dinamicamente? -->
            </form>
        </article>
    </section>
    <form action="formulario.php" method="post">
        <button type="submit" name="volver" class="botonFlotante"><span>Volver</span></button>
    </form>
</body>

</html>