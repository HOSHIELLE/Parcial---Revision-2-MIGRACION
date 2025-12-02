<?php
include_once("clases/cEmpleado.php");

$nom  = $_POST['nombres'] ?? "";
$dep  = $_POST['departamento'] ?? "";
$suel = $_POST['sueldo'] ?? "";

sleep(1);

$obj = new cEmpleado();

// Ahora crear() devuelve un texto
$mensaje = $obj->crear($nom, $dep, $suel);

// Mostrar el mensaje exacto
echo $mensaje . "<br>";

include("consulta.php");
?>
