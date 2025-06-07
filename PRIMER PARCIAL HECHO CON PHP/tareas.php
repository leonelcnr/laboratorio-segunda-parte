<?php
include_once 'Usuario.class.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<!-- Chequear si esta seteado el usuario de la sesion -->
<!-- verificar si dicho usuario esta en las cookies  -->
<!-- si no lo esta crear el objeto usuario -->
<!-- si el usuario tenia tareas asociadas guardarlas, y guardar cosas que vaya agregando -->

<body>
    <?php
    // si no hay una sesion iniciada, redirigir a index.php
    $primeraVez = false;

    // DUDA A RESOLVER, SI YO CREO POR PRIMERA VEZ UN USUARIO,SE VAN A GUARDAR LAS TAREAS QUE CREE EN EL MOMENTO?

    if (isset($_SESSION['usuario'])) {
        $usuario = $_SESSION['usuario']; //CARGO EL USUARIO ACTUAL

        if (!isset($_COOKIE['usuario-' . $usuario])) {
            $usuarioActual = $_SESSION['usuario']; //CARGO EL USUARIO ACTUAL
            $primeraVez = true; // si no esta seteada la cookie, es la primera vez que entro
            $usuarioObjeto = new Usuario($usuarioActual);
            setcookie('usuario-' . $usuario, serialize($usuarioObjeto), time() + 3600);
        } else {
            $usuarioObjeto = unserialize($_COOKIE['usuario-' . $usuario]);
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"]) && !empty($_POST['agregar'])) {
            $tarea = trim($_POST['tarea']);
            $usuarioObjeto = unserialize($_COOKIE['usuario-' . $usuario]);
            $usuarioObjeto->agregarTarea($tarea);
            setcookie('usuario-' . $usuario, serialize($usuarioObjeto), time() + 3600);
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnTerminar"]) && !empty($_POST['btnTerminar'])) {
            if (isset($_POST['input-pendiente'])) {
                $tareas = $_POST['input-pendiente'];
                echo "aaaaa";
                foreach ($tareas as $tarea) {
                    $usuarioObjeto->agregarTareaTerminada($tarea);
                    $usuarioObjeto->eliminarTarea($tarea, $usuarioObjeto->getTareas());
                }
                setcookie('usuario-' . $usuario, serialize($usuarioObjeto), time() + 3600);
            }
        }
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["btnBorrarTodo"]) && !empty($_POST['btnBorrarTodo'])) {
            $usuarioObjeto->borrarTodo();
            setcookie('usuario-' . $usuario, serialize($usuarioObjeto), time() + 3600);
        }
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["salir"]) && !empty($_POST['salir'])) {
            session_destroy();
            header("Location: index.php");

            exit();
        }
    }
    ?>

    <section>
        <header>
            <h1>GESTOR DE TAREAS</h1>
            <?php
            if ($primeraVez) {
                echo "<p>BIENVENIDO " . strtoupper($usuario) . " POR PRIMERA VEZ</p>";
            } else {
                echo "<p>BIENVENIDO DE NUEVO " . strtoupper($usuario) . "</p>";
            } ?>
        </header>
        <article id="agregarTarea">
            <form action="tareas.php" method="post">
                <label for="tarea">Tarea:</label>
                <input type="text" name="tarea" id="tarea">
                <button type="submit" name="agregar" value="agregar">Agregar</button>
                <button type="submit" name="salir" value="salir">Cerrar Session</button>
            </form>
        </article>
        <article id="tareasPendientes">
            <h2>Tareas Pendientes</h2>
            <form action="tareas.php" method="post">
                <ul>
                    <?php // muestro primero la tarea que se agrego en el formulario y despues las tareas ya cargadaas
                    if (isset($usuarioObjeto)) {
                        $tareas = $usuarioObjeto->getTareas();
                        foreach ($tareas as $tarea) {
                            echo "<li>" . $tarea . "<input type='checkbox' name='input-pendiente[]' value='$tarea'></li>";
                        }
                    }
                    ?>
                </ul>
                <button type="submit" name="btnTerminar" value="terminar">Terminar Tarea</button>
                <button type="submit" name="btnBorrarTodo" value="borrarTodo">Borrar todo</button>
            </form>



        </article>
        <header>
            <H1> TAREAS TERMINADAS</H1>
        </header>
        <?php
        if (isset($usuarioObjeto)) {
            $tareasTerminadas = $usuarioObjeto->getTareasTerminadas();
            foreach ($tareasTerminadas as $tarea) {
                echo "<p>" . $tarea . "</p>";
            }
        }
        ?>
    </section>
</body>

</html>

<!-- PARA AGREGAR OBJETOS A UNA COOKIE -->
<!-- HAY QUE SEREALIZARLO Y DESEREALIZARLO -->
<!-- SE GUARDA EL OBJETO CON SUS TAREAS RESPECTIVAS -->
<!-- DEBERIA reasignar los valores-->