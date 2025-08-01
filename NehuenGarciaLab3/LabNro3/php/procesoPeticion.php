<?php
require_once('clases/ConexionBD.class.php');
require_once('clases/Producto.class.php');
require_once('clases/Supermercado.class.php');
if(isset($_GET['consultar']) && $_GET['consultar'] == "Productos"){
    $resu = Producto::getProductos($_GET['parametro']);
    echo json_encode($resu);
}
else if (isset($_GET['consultar']) && $_GET['consultar'] == "Ubicacion"){
    $resu = Supermercado::getSuperMercadoUbicacion($_GET['parametro']);
    echo json_encode($resu);
}
else if (isset($_GET['consultar']) && $_GET['consultar'] == "ProductoUbicacion"){
    $resu = Producto::getProductosUbicacion($_GET['parametro'], $_GET['parametro2']);
    echo json_encode($resu);
}
else if (isset($_GET['consultar']) && $_GET['consultar'] == "ProductoNombre"){
    $resu = Producto::getNombreId($_GET['parametro']);
    echo json_encode($resu);
}