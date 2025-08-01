<?php
require_once('ConexionBD.class.php');
class Supermercado{
    private $idSupermercado;
    private $nombreSupermercado;
    private $ubicacionSupermercado;
    private static $bd = null;
    public function __construct(){
    }
    public function setIdSupermercado ($id){
        $this->idSupermercado = $id;
    }
    public function getIdSupermercado (){
        return $this->idSupermercado;
    }
        public function setNombreSupermercado ($nombre){
        $this->nombreSupermercado = $nombre;
    }
    public function getNombreSupermercado (){
        return $this->nombreSupermercado;
    }
        public function setUbicacionSupermercado ($ubi){
        $this->ubicacionSupermercado = $ubi;
    }
    public function getUbicacionSupermercado (){
        return $this->ubicacionSupermercado;
    }
    
    public static function getBD($bd){
        if(self::$bd == null){
            self::$bd = ConexionBD::getInstancia();
        }
        return self::$bd;
    }
    

    public static function getSuperMercadoUbicacion($ubi){
        if (self::$bd == null){
            self::$bd = ConexionBD::getInstancia("localhost", "root", "", "comparador");
        }
        $query = "SELECT p.id_producto, r.precio, s.nombre, s.ubicacion FROM comparador.producto p INNER JOIN comparador.supermercado s INNER JOIN comparador.precios r WHERE p.id_producto = r.id_producto AND s.id_supermercado = r.id_supermercado AND s.ubicacion LIKE '%$ubi%';";
        $resultado = self::$bd->consulta($query);
        self::$bd->cerrarConexion();
        return $resultado;
    }
}