<?php

require_once 'modelo/alumno.php';
require_once 'modelo/curso.php';

$Curso = new Curso();


$Curso->NombreCurso = "Desarrollo de Sistemas";
$Curso->Horas = 42;

$Alumno1 = new Alumno("Juan", "Pablo", "325343254");
$Alumno2 = new Alumno("Juan", "Perez", "542342");
$Alumno3 = new Alumno("Juan", "Fernandez", "544232");

$Curso->AgregarAlumno($Alumno1);
$Curso->AgregarAlumno($Alumno2);
$Curso->AgregarAlumno($Alumno3);


$Curso->MostrarCurso();
