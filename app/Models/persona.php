<?php

abstract class Persona{

    private int $idPersona;

    private string $nombre;

    private int $edad;

    public function setIdPer( int $idPer ){
        $this->idPer = $idPersona;
    }

    public function getIdPer(){
        return $this->idPersona;
    }

    public function setNombre( string $nombrePer ){
        $this->nombrePer = $nombrePer;
    }

    public function getNombre(){
        return $this->nombrePer;
    }

    public function setEdad( int $edad ){
        $this->edad = $edad;
    }

    public function getEdad(){
        return $this->edad;
    }

    abstract public function saludar();

    public function __construct(int $idPersona, string $nombre, int $edad){
        $this->idPer = $idPersona;
        $this->nombrePer = $nombre;
        $this->edad = $edad;
    }
}

?>