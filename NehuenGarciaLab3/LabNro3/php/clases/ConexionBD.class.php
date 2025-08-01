<?php
class ConexionBD {
    private static $instancias = [];
    private $conexionBD;

    private function __construct($host, $user, $pass, $bd) {
        $this->conexionBD = new mysqli($host, $user, $pass, $bd);
        if ($this->conexionBD->connect_error) {
            die("Error de conexión: " . $this->conexionBD->connect_error);
        }
    }
    public static function getInstancia($host = "localhost", $user = "root", $pass = "", $bd = "mi_base") {
        $clave = "$host|$user|$bd"; //clave para la conexion
        if(!isset(self::$instancias[$clave])){
            self::$instancias[$clave] = new self($host, $user, $pass, $bd);
        }
        return self::$instancias[$clave];
    }
    public function consulta($stringQuery) {
        $resultado = $this->conexionBD->query($stringQuery) or die("No se pudo realizar la consulta");
        $arrayDatos = array();
        if ($resultado->num_rows > 0) {
            while ($registro = $resultado->fetch_object()) {
                $arrayDatos[] = $registro;
            }
        }
        else{
            $arrayDatos = null;
        }
        $resultado->free();
        return $arrayDatos;
    }
    public function transaccion($arrayQuery) {
        $arrayResultados = array();
        $this->conexionBD->query("BEGIN");
        $proceder = true;
        foreach ($arrayQuery as $query) {
            $arrayResultados[] = $this->conexionBD->query($query);
        }
        foreach ($arrayResultados as $resu) {
            if (!$resu) {
                $proceder = false;
                break;
            }
        }
        if ($proceder) {
            $this->conexionBD->query("COMMIT");
        } else {
            $this->conexionBD->query("ROLLBACK");
        }
        return $proceder;
    }
    public function modificacion($stringQuery) {
        $resultado = $this->conexionBD->query($stringQuery) or die("No se pudo realizar la consulta");
        if($resultado){
            return true;
        }
        else{
            return false;
        }
    }
    public function cerrarConexion() {
        $this->conexionBD->close();
        self::$instancias = []; 
    }
}