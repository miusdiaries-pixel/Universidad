<?php
class Estudiante extends Persona{

    private int $codigo;

    public function setCodigo( int $codigoEs ){
        $this->codigo = $codigoEs;
    }

    public function getCodigo(){
        return $this->codigo;
    }

    public function estudiar(){
        echo "Java es un lenguaje de programación";
    }

    public function saludar(){
        echo "Hola, profesor";
    }

    //Corrección 1: Método mostrar() para mostrar la información del estudiante y referenciarlo en el método main.
    public function mostrar(){

    echo "Estudiante: " . $this->getNombre() . "<br>";
    echo "Edad: " . $this->getEdad() . "<br>";
    echo "Codigo: " . $this->getCodigo() . "<br><br>";
}
    //Corrección 2: Añadir nombre y edad al constructor de la clase estudiante para que pueda ser instanciada correctamente en el método main.
    public function __construct( int $idEstudiante, string $nombre, int $edad, int $codigo ){
        parent::__construct( $idEstudiante, $nombre , $edad);
        $this->codigo = $codigo;
    }
}

?>