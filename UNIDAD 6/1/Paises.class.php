<?php

class Ciudad
{
    private $nombreCiudad;

    public function __construct($nombreCiudad)
    {
        $this->nombreCiudad = $nombreCiudad;
    }


    public function getNombreCiudad()
    {
        return $this->nombreCiudad;
    }
}




class Paises
{
    private $id;
    private $nombre;

    public function getId()
    {
        return $this->id;
    }

    public function setId($nuevoId)
    {
        $this->id = $nuevoId;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nuevoNombre)
    {
        $this->nombre = $nuevoNombre;
    }

    public static function getPaisesBD() // busca todos los paises y crea un objeto pais por cada uno y los agrega a una lista
    {
        $listaPaises = array();
        $con = new mysqli("localhost", "root", "", "paises") or die("No es posible conectarse al motor de BD");
        $consulta = "SELECT * FROM paises";
        $listado = $con->query($consulta) or die("No se pudo realizar la consulta");
        while ($registro = $listado->fetch_object()) {
            $unPais = new Paises();
            $unPais->setId($registro->idPais);
            $unPais->setNombre($registro->nombrePais);
            $listaPaises[] = $unPais;
        }
        $listado->free();
        $con->close();
        return $listaPaises;
    }

    public static function getCiudadesBD($idPais)
    {
        $unaCiudad = NULL;
        $con = new mysqli("localhost", "root", "", "paises") or die("No es posible conectarse al motor de BD");
        $consulta = "SELECT * FROM ciudades WHERE idPais = " . $idPais;
        $listado = $con->query($consulta) or die("No se pudo realizar la consulta");
        while ($registro = $listado->fetch_object()) {
            $unaCiudad = new Ciudad($registro->nombreCiudad); // hice la clase ciudad al pedo, podria pasar directamente el nombre y es mas facil
            $listaCiudades[] = $unaCiudad;
        }
        $listado->free();
        $con->close();
        return $listaCiudades;
    }
}