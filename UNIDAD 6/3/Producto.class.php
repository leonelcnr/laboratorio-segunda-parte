<?php
class Producto
{

    private $nombreProducto;
    private $idProducto;
    private $precio;
    private $stock;

    public function __construct() {}


    public function getNombreProducto()
    {
        return $this->nombreProducto;
    }

    public function getIdProducto()
    {
        return $this->idProducto;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function getStock()
    {
        return $this->stock;
    }

    public function setNombreProducto($nombreProducto)
    {
        $this->nombreProducto = $nombreProducto;
    }

    public function setIdProducto($idProducto)
    {
        $this->idProducto = $idProducto;
    }

    public function setPrecio($precio)
    {
        $this->precio = $precio;
    }

    public function setStock($stock)
    {
        $this->stock = $stock;
    }

    public static function getProductoBD($nombreProducto)
    {
        $con = new mysqli('localhost', 'root', '', 'compras') or die('No es posible conectar a la base de datos');
        $consultaProductos = "SELECT nombreProducto FROM compras.productos WHERE nombreProducto LIKE '$nombreProducto%'";
        $datosProductos = $con->query($consultaProductos);
    }
}