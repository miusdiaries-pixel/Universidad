<?php
class Profesor extends Persona{

    private int $idProfesor;

    private string $especialidad;

    public function setIdPro( int $idPro ){
        $this->idPro = $idPro;
    }

    public function getIdPro(){
        return $this->idPro;
    }

    public function setEspecialidad( string $especialidadPro ){
        $this->especialidad = $especialidadPro;
    }

    public function getEspecialidad(){
        return $this->especialidad;
    }
    
    public function saludar(){
        echo "Hola, estudiantes";
    }

    public function ensenar(){
        echo "Vamos a ver Java";
    }
    
    //Corrección 1: Método mostrar() para mostrar la información del profesor y referenciarlo en el método main.
    public function mostrar(){

    echo "ID Profesor: " . $this->getIdPro() . "<br>";
    echo "Profesor: " . $this->getNombre() . "<br>";
    echo "Edad: " . $this->getEdad() . "<br>";
    echo "Especialidad: " . $this->getEspecialidad() . "<br><br>";
}
    //Corrección 2: Añadir nombre y edad al constructor de la clase profesor para que pueda ser instanciada correctamente en el método main.
    public function __construct( int $idProfesor, string $nombre, int $edad, string $especialidad ){
        parent::__construct( $idProfesor, $nombre, $edad);
        $this->idPro = $idProfesor;
        $this->especialidad = $especialidad;
    }
}

?>