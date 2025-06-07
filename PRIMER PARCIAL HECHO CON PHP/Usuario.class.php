<?php

class Usuario
{
    private $usuario;
    private $tareas;
    private $tareasTerminadas;

    public function __construct($usuario)
    {
        $this->usuario = $usuario;
        $this->tareas = array();
        $this->tareasTerminadas = array();
    }

    public function __destruct()
    {
        // dest
    }


    public function getUsuario()
    {
        return $this->usuario;
    }

    public function agregarTarea($tarea)
    {
        $this->tareas[] = $tarea;
    }

    public function borrarTodo()
    {
        $this->tareas = array();
        $this->tareasTerminadas = array();
    }


    public function eliminarTarea($elementoAEliminar, $lista)
    {
        $indice = array_search($elementoAEliminar, $lista, true);

        if ($indice !== false) {
            unset($this->tareas[$indice]);
            // return 'borrado';
        }
        // return 'noborrado';
    }


    public function getTareas()
    {
        return $this->tareas;
    }

    public function getTareasTerminadas()
    {
        return $this->tareasTerminadas;
    }

    public function agregarTareaTerminada($tarea)
    {
        $this->tareasTerminadas[] = $tarea;
    }
}
