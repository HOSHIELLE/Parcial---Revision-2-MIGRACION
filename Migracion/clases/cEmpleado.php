<?php
// clases/cEmpleado.php

include_once __DIR__ . "/setting.inc.php";
include_once __DIR__ . "/Cargo.php";
include_once __DIR__ . "/Salario.php";

$sql = new mod_db();

class cEmpleado
{
    public function __construct() {}

    // Consulta
    public function consultar()
    {
        global $sql;
        return $sql->query("SELECT * FROM empleado ORDER BY nombre");
    }

    // Crear empleado con mensajes específicos
    public function crear($nom, $dep, $suel)
    {
        global $sql;

        $nom  = trim($nom);
        $dep  = trim($dep);
        $suel = trim($suel);

        // 1. Validar vacíos
        if ($nom === "" || $dep === "" || $suel === "") {
            return "Todos los campos son obligatorios.";
        }

        // 2. Validar números en el nombre
        if (preg_match('/[0-9]/', $nom)) {
            return "El nombre no puede llevar números.";
        }

        // 3. Validación de departamento
        $cargo = new Cargo($dep);
        if (!$cargo->esValido()) {
            return "Departamento inválido.";
        }

        // 4. Validación de sueldo
        $salario = new Salario($suel);
        if (!$salario->esValido()) {
            return "El sueldo debe ser un número válido.";
        }

        // Insertar
        $cols = "nombre,departamento,sueldo";

        $nombreSql       = addslashes($nom);
        $departamentoSql = addslashes($cargo->getDepartamento());
        $sueldoSql       = $salario->getMonto();

        $val = "'$nombreSql','$departamentoSql','$sueldoSql'";

        if ($sql->insert("empleado", $cols, $val, "")) {
            return "Registro grabado correctamente.";
        } else {
            return "Error al insertar en la base de datos.";
        }
    }
}
?>
