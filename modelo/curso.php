<?php

class Curso
{


    public $NombreCurso;
    public $Horas;
    public $Alumnos = [];

    public function AgregarAlumno($Alumno)
    {
        $this->Alumnos[] = $Alumno;
    }

    public function MostrarCurso()
    {
        echo "Curso: " . $this->NombreCurso;
        echo "Horas: " . $this->Horas;

        echo "Alumnos";

        foreach ($this->Alumnos as $Alumno) {
            echo $Alumno->Nombre;
            echo $Alumno->Apellido;
            echo $Alumno->Documento;
        }
    }
}
