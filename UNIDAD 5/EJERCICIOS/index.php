<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $con = new mysqli('localhost', 'root', '', 'prueba') or die("connection failed"); // CONEXION 
    // $query = 'INSERT INTO `usuario`(`dni`, `nombre`, `apellido`, `edad`) VALUES (4319994, "AZA" , "canario" , 17)'; // SENSIBLE A COMILLAS SIMPLES
    // $query = 'SELECT * FROM `usuario`';
    // $resultados = $con->query($query) or die("error query");

    //RECORRER REGISTROS 
    echo "<h1> BASE DE DATOS</h1>";
    if ($resultados->num_rows > 0) {
        while ($persona = $resultados->fetch_object()) { // RECORRERLO COMO OBJETO O COMO ARRAY
            echo "<BR> PERSONA: ";
            echo "<br>";
            echo $persona->dni;
            echo "<br>";
            echo $persona->nombre;
            echo "<br>";
            echo $persona->apellido;
            echo "<br>";
            echo $persona->edad;
            echo "<br>";
        }
    }
    $resultados->free(); // LIBERAR MEMORIA


    // TRANSACCIONES 
    $consulta1 = 'INSERT INTO `usuario`(`dni`, `nombre`, `apellido`, `edad`) VALUES (0000000, "usuario1", "apellido1", 22)';
    $consulta2 = 'INSERT INTO `usuario`(`dni`, `nombre`, `apellido`, `edad`) VALUES (1111111, "usuario2", "apellido2", 22)';

    $con->begin_transaction();
    $resul1 = $con->query($consulta1);
    $resul2 = $con->query($consulta2);

    if ($resul1 && $resul2) {
        $con->commit(); // CONFIRMAR TRANSACCION
        echo "transaccion realizada";
    } else {
        $con->rollback(); // REVERTIR TRANSACCION
        echo "transaccion fallida";
    }

    $con->close(); // CERRAR CONEXION
    ?>
</body>

</html>