<?php

class Alumno
{


    public $Nombre;
    public $Apellido;
    public $Documento;

    public function __construct($Nombre, $Apellido, $Documento)
    {
        $this->Nombre = $Nombre;
        $this->Apellido = $Apellido;
        $this->Documento = $Documento;
    }
}
