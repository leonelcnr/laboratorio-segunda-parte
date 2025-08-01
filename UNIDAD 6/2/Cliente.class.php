<?php
class Cliente
{
    private $nombre;
    private $apellido;
    private $fechaNacimiento;
    private $productosComprados;

    public function __construct() {}

    public function setDatos($nombre, $apellido, $fechaNacimiento, $productosComprados)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->productosComprados = $productosComprados;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getApellido()
    {
        return $this->apellido;
    }

    public function getFechaNacimiento()
    {
        return $this->fechaNacimiento;
    }
    public function getProductosComprados()
    {
        return $this->productosComprados;
    }


    public static function getCliente($dniCliente)
    {
        $unCliente = NULL;
        $con = new mysqli('localhost', 'root', '', 'compras') or die('No es posible conectar a la base de datos');
        $consultaClientes = "SELECT * FROM personas WHERE dni = $dniCliente";
        $consultaProductos = "SELECT p.nombreProducto, p.precio, c.fechaCompra
        FROM compras c
        JOIN productos p ON c.idProducto = p.idProducto
        WHERE c.dni = '$dniCliente';
        ";

        $datosCliente = $con->query($consultaClientes);
        $datosProductos = $con->query($consultaProductos);

        $productosComprados = array();
        while ($registro = $datosProductos->fetch_object()) {
            $unProducto = null;
            $unProducto['nombreProducto'] = $registro->nombreProducto;
            $unProducto['precioProducto'] = $registro->precio;
            $unProducto['fechaCompra'] = $registro->fechaCompra;
            $productosComprados[] = $unProducto;
        }

        $unCliente = NULL;

        if (!$datosCliente->num_rows == 0) {
            $unCliente = new Cliente();
            $registro = $datosCliente->fetch_object();
            $unCliente->setDatos($registro->nombre, $registro->apellido, $registro->fechaNacimiento, $productosComprados);
        }


        $datosCliente->free();
        $datosProductos->free();
        $con->close(); // CERRAR CONEXION

        return $unCliente;
    }
}