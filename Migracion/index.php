<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Registro con AJAX</title>
    <script language="JavaScript" type="text/javascript" src="js/ajax.js"></script>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <form name="nuevo_empleado" action="" onsubmit="enviarDatosEmpleado(); return false;">
        <h2>Nuevo empleado</h2>

        <div class="form-group">
            <label for="nombres">Nombres</label>
            <input id="nombres" name="nombres" type="text" />
        </div>

        <div class="form-group">
            <label for="departamento">Departamento</label>
            <select id="departamento" name="departamento">
                <option value="Informatica">Informatica</option>
                <option value="Contabilidad">Contabilidad</option>
                <option value="Administracion">Administracion</option>
                <option value="Logistica">Logistica</option>
            </select>
        </div>

        <div class="form-group">
            <label for="sueldo">Sueldo <strong>S/.</strong></label>
            <input id="sueldo" name="sueldo" type="text" />
        </div>

        <p>
            <input class="btn-submit" type="submit" name="Submit" value="Grabar" />
        </p>
    </form>

    <div id="resultado">
        <?php include('consulta.php'); ?>
    </div>
</div>

</body>
</html>
