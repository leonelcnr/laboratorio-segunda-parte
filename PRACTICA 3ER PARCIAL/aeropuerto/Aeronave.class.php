<?php



class Aeronave
//HACER 2 CLASES UNA MODELO Y OTRA AERONAVE, O HACER UNA SOLA
{
    private $matricula;
    private $fechaIngreso;
    private $capacidad;
    private $distribucion;

    public function __construct() {}


    public function setMatricula($nuevaMatricula)
    {
        $this->matricula = $nuevaMatricula;
    }
    public function setFechaIngreso($fechaIngreso)
    {
        $this->fechaIngreso = $fechaIngreso;
    }

    public function setCapacidad($capacidad)
    {
        $this->capacidad = $capacidad;
    }

    public function setDistribucion($distribucion)
    {
        $this->distribucion = $distribucion;
    }


    public function getMatricula()
    {
        return $this->matricula;
    }

    public function getFechaIngreso()
    {
        return $this->fechaIngreso;
    }

    public function getCapacidad()
    {
        return $this->capacidad;
    }

    public function getDistribucion()
    {
        return $this->distribucion;
    }
}

class Modelo
{
    private $nombreCompleto;
    private $fabricante;

    public function __construct() {}

    public function setFabricante($fabricante)
    {
        $this->fabricante = $fabricante;
    }
    public function getFabricante()
    {
        return $this->fabricante;
    }

    public function setNombreCompleto($nombreCompleto)
    {
        $this->nombreCompleto = $nombreCompleto;
    }

    public function getNombreCompleto()
    {
        return $this->nombreCompleto;
    }


    public static function modeloValido($nombreModelo)
    {
        $con = new mysqli('localhost', 'root', '', 'aerolineas');
        $consulta = "SELECT idModelo FROM modelos WHERE nombreReducido = '$nombreModelo'";
        $resultado = $con->query($consulta) or die('ERROR CONSULTA');
        $modelo = -1;

        if ($resultado->num_rows > 0) {

            $modelo = ($resultado->fetch_object())->idModelo;
        }
        $resultado->free();
        $con->close();
        return $modelo; //si no existe devuelve -1, SI EXISTE DEVUELVE EL ID DE MODELO
    }


    public static function getModeloDB($idModelo) //SOLO BUSCA INFO MODELO
    {
        // DOS CONSULTAS, las del modelo, y las de las aeronaves disponibles
        $con = new mysqli('localhost', 'root', '', 'aerolineas');
        $consulta = "SELECT nombre, fabricante FROM modelos WHERE idModelo = '$idModelo'";
        $resultadoModelo = $con->query($consulta) or die('ERROR CONSULTA MODELOS');
        $modelo = new Modelo();
        $registro = $resultadoModelo->fetch_object();
        $modelo->setFabricante($registro->fabricante);
        $modelo->setNombreCompleto($registro->nombre);

        $resultadoModelo->free();
        $con->close();

        return $modelo; // devuelve objeto modelo
    }

    public static function getAeronavesDB($idModelo)
    {
        $con = new mysqli('localhost', 'root', '', 'aerolineas');
        $consulta = "SELECT matricula, fechaIngreso, capacidad, distribucion FROM aviones WHERE idModelo = '$idModelo'";
        $resultadoAeronaves = $con->query($consulta) or die('ERROR CONSULTA AERONAVES');
        $listaAeronaves = array();

        while ($registro = $resultadoAeronaves->fetch_object()) {
            $unaAeronave = new Aeronave();
            $unaAeronave->setMatricula($registro->matricula);
            $unaAeronave->setFechaIngreso($registro->fechaIngreso);
            $unaAeronave->setCapacidad($registro->capacidad);
            $unaAeronave->setDistribucion($registro->distribucion);
            $listaAeronaves[] = $unaAeronave;
        }
        return $listaAeronaves; //DEVUELVE TODAS LAS AERONAVES  
    }
}