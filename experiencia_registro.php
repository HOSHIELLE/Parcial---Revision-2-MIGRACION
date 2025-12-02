<?php
include_once("clases/cEmpleado.php");

$nom  = isset($_POST['nombres']) ? $_POST['nombres'] : "";
$dep  = isset($_POST['departamento']) ? $_POST['departamento'] : "";
$suel = isset($_POST['sueldo']) ? $_POST['sueldo'] : "";

sleep(2);

$objempleados = new cEmpleado();

if ($objempleados->crear($nom, $dep, $suel) == true) {
    echo "Registro grabado correctamente<br>";
} else {
    echo "Error de grabación. Verifique los datos.<br>";
}

include('consulta.php');
?>
