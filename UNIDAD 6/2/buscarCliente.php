<?php

include_once 'Cliente.class.php';
$dniCliente = $_GET['dniCliente'];
$cliente = Cliente::getCliente($dniCliente);


$respuesta = new stdClass();

if (is_null($cliente) || empty($cliente)) {
    $respuesta->cliente = 'No hay cliente';
} else {

    $clienteParaJson = array();
    $respuesta->nombreCliente = $cliente->getNombre();
    $respuesta->apellidoCliente = $cliente->getApellido();
    $respuesta->fechaNacimientoCliente = $cliente->getFechaNacimiento();
    $respuesta->productosCompradosCliente = $cliente->getProductosComprados();
}

echo json_encode($respuesta);