<?php
/* 
 * Archivo de configuración general de la conexión a la base de datos.
 */

// 1 --> MySQL (usa mysql.inc.php)
$sql_type = "1";

if ($sql_type == "1") {
    // Si el tipo es MySQL, incluye la clase de conexión mysql.inc.php
    include("mysql.inc.php");
} elseif ($sql_type == "2") {
    // Si fuera MSSQL, incluiría mssql.inc.php
    include("mssql.inc.php");
}

/***** Setting SQL Vars *****/
// Host donde está el servidor de base de datos
$sql_host = "localhost";
// Nombre de la base de datos
$sql_name = "colaboradores";
// Usuario de la base de datos
$sql_user = "root";
// Contraseña del usuario (en XAMPP normalmente va vacía)
$sql_pass = "";

/***** Setting Other Vars *****/
// Cantidad de registros por página para la paginación
$per_page = "10";
?>
