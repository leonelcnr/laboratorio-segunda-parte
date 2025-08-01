<?php
include_once('Aeronave.class.php');

$idModelo = Modelo::modeloValido($_GET['nombre']);
$respuesta = new stdClass();

if ($idModelo == -1) {
    $respuesta->modeloValido = false;
} else {
    $respuesta->modeloValido = true;

    $modelo = Modelo::getModeloDB($idModelo);

    $respuesta->modelo = $modelo->getNombreCompleto();
    $respuesta->fabricante = $modelo->getFabricante();

    $listaAeronaves = Modelo::getAeronavesDB($idModelo);
    foreach ($listaAeronaves as $unaAeronave) {
        $aeronavesJson = array();
        $aeronavesJson[] = $unaAeronave->getMatricula();
        $aeronavesJson[] = $unaAeronave->getFechaIngreso();
        $aeronavesJson[] = $unaAeronave->getCapacidad();
        $aeronavesJson[] = $unaAeronave->getDistribucion();
        $respuesta->aeronaves[] = $aeronavesJson;
    }
}

echo json_encode($respuesta);