<?php
include_once("Paises.class.php");
$listaCiudades = Paises::getCiudadesBD($_GET['idPais']);

$respuesta = new stdClass();
if (is_null($listaCiudades) || empty($listaCiudades)) {
    $respuesta->ciudades = 'No hay ciudades';
} else {
    $ciudadesParaJson = array();

    foreach ($listaCiudades as $ciudad) {
        $ciudadesParaJson[] = $ciudad->getNombreCiudad();
        $respuesta->ciudades = $ciudadesParaJson;
    }
}
echo json_encode($respuesta);