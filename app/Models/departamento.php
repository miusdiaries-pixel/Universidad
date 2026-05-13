<?php

class Departamento{
    
    private int $idDep;

    private string $nombreDep;

    private $curso;

    public function setIdDep( int $idDepa ){
        $this->idDepa = $idDep;
    }

    public function getIdDep(){
        return $this->idDep;
    }

    public function setNombreD( string $nombreDepartamento ){
        $this->nombreDep = $nombreDepartamento;
    }

    public function getnombreD(){
        return $this->nombreDep;
    }

    //Correción 3: Unificar el constructor de la clase Departamento para que reciba el nombre del departamento y el curso, y así poder instanciarlo correctamente en el método main.
    public function __construct( int $idDep, string $nombreDep){
        $this->idDepa = $idDep;
        $this->nombreDep = $nombreDep;
        $this->curso = new Curso(8, "Software");
    }

    //Corrección 1: Método mostrar() para mostrar la información del departamento y referenciarlo en el método mostrar() de la clase Universidad.
    public function mostrar(){
    echo "Departamento: " . $this->getnombreD() . "<br>";
    $this->curso->mostrar();
}

    public function darClases(){
        return $this->curso->iniciar();
    }
}

?>