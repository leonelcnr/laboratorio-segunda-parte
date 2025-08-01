<?php
require_once('ConexionBD.class.php');
class Producto{
    private $idProducto;
    private $nombreProducto;
    private static $bd = null;
    public function __construct(){
    }
    public function setIdProducto($id){
        $this->idProducto = $id;
    }
    public function getIdProducto(){
        return $this->idProducto;
    }
    public function setNombreProducto($nombre){
        $this->nombreProducto = $nombre;
    }
    public function getNombreProducto(){
        return $this->nombreProducto;
    }
    public static function getBD($bd){
        if(self::$bd == null){
            self::$bd = ConexionBD::getInstancia();
        }
        return self::$bd;
    }
    public static function getProductos($nombreProducto){
        if (self::$bd == null){
            self::$bd = ConexionBD::getInstancia("localhost", "root", "", "comparador");
        }
        $query = "SELECT p.id_producto, r.precio, s.nombre, s.ubicacion FROM comparador.producto p INNER JOIN comparador.supermercado s INNER JOIN comparador.precios r WHERE p.id_producto = r.id_producto AND s.id_supermercado = r.id_supermercado AND p.nombre LIKE '%$nombreProducto%';";
        $resultado = self::$bd->consulta($query);
        self::$bd->cerrarConexion();
        return $resultado;
    }
    public static function getProductosUbicacion($nombre, $ubi){
        if (self::$bd == null){
            self::$bd = ConexionBD::getInstancia("localhost", "root", "", "comparador");
        }
        $query = "SELECT p.id_producto, r.precio, s.nombre, s.ubicacion FROM comparador.producto p INNER JOIN comparador.supermercado s INNER JOIN comparador.precios r WHERE p.id_producto = r.id_producto AND s.id_supermercado = r.id_supermercado AND p.nombre LIKE '%$nombre%' AND s.ubicacion LIKE '%$ubi%';";
        $resultado = self::$bd->consulta($query);
        self::$bd->cerrarConexion();
        return $resultado;
    }
    public static function getNombreId($id){
        if (self::$bd == null){
            self::$bd = ConexionBD::getInstancia("localhost", "root", "", "comparador");
        }
        $query = "SELECT nombre FROM producto WHERE id_producto = ".$id.";";
        $resultado = self::$bd->consulta($query);
        self::$bd->cerrarConexion();
        return $resultado;
    }
}