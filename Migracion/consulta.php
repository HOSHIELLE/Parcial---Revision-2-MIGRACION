<?php
include_once("clases/cEmpleado.php");

$obj = new cEmpleado();
$lista = $obj->consultar();
?>

<table class="tabla-empleados">
<thead>
<tr>
    <th>Nombres</th>
    <th>Departamento</th>
    <th>Sueldo</th>
</tr>
</thead>

<tbody>
<?php
if ($lista) {
    while ($ad = $lista->fetch(PDO::FETCH_OBJ)) {
        echo "<tr>
            <td>{$ad->nombre}</td>
            <td>{$ad->departamento}</td>
            <td>{$ad->sueldo}</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No hay registros</td></tr>";
}
?>
</tbody>
</table>
