<?php

class Curso{

    private int $idCurso;

    private string $nombreCurso;

    public function setIdC( int $id_Curso ){
        $this->idCurso = $id_Curso;
    }

    public function getIdC(){
        return $this->idCurso;
    }

    public function setNombreC( string $nombreC ){
        $this->nombreC = $nombreC;
    }

    public function getNombreC(){
        return $this->nombreC;
    }

    public function iniciar(){
        echo "El año académico ha iniciado";
    }

    //Corrección 1: Método mostrar() para mostrar la información del curso y referenciarlo en el método mostrar() de la clase Departamento.
    public function mostrar(){
    echo "Curso: " . $this->getNombreC() . "<br><br>";
}
    public function __construct( int $idCurso, string $nombreCurso){
        $this->idCurso = $idCurso;
        $this->nombreC = $nombreCurso;
    }
}

?>