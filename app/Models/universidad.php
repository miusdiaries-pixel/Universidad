<?php

class Universidad{

    private int $idUni;

    private string $nombreUni;

    //Corrección 4: Hacer departamento una clase privada, no públca, para que solo pueda ser accedida a través de la clase Universidad y así mantener el encapsulamiento.
    private $departamento;

    public function setIdU( int $id_Uni ){
        $this->idUni = $id_Uni;
    }

    public function getIdU(){
        return $this->idUni;
    }

    public function setNombreUni( string $nombre_Uni ){
        $this->nombreUni = $nombre_Uni;
    }

    public function getNombreUni(){
        return $this->nombreUni;
    }

    public function __construct( int $idUni, string $nombreUni, Departamento $departamento ){
        $this->idUni = $idUni;
        $this->nombreUni = $nombreUni;
        $this->departamento = $departamento;
    }

    //Corrección 1: Método mostrar() para mostrar la información de la universidad y referenciarlo en el método main.
    public function mostrar(){
    echo "Id: " . $this->idUni . " - Universidad: " . $this->nombreUni . "<br>";
    $this->departamento->mostrar();
}

    public function informacion(){
        return "La universidad " . $this->nombreUni . " está conformada por un departamento de " . $this->departamento->getnombreD();
}
}

?>