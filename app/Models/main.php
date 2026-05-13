
<?php
require_once "conexion.php";
class Main{

    function main(){

        $profesor1 = new Profesor(17, "Lázaro", 20, "Biología");
        $estudiante1 = new Estudiante(9, "Juan", 17, 2210165);
        $departamento1 = new Departamento(8, "Software");
        $universidad1 = new Universidad(1, "Universidad Javeriana", $departamento1);
        $profesor1->mostrar();
        $estudiante1->mostrar();
        $universidad1->mostrar();
        echo $universidad1->informacion();
    }
}
$main = new Main();
$main->main();

?>