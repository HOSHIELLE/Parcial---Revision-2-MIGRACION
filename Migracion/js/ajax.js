function objetoAjax(){
    var xmlhttp = false;
    if (window.XMLHttpRequest) xmlhttp = new XMLHttpRequest();
    return xmlhttp;
}

function enviarDatosEmpleado(){
    var divResultado = document.getElementById('resultado');

    var nom  = document.nuevo_empleado.nombres.value.trim();
    var dep  = document.nuevo_empleado.departamento.value.trim();
    var suel = document.nuevo_empleado.sueldo.value.trim();

    if (nom === "" || dep === "" || suel === "") {
        alert("Todos los campos son obligatorios.");
        return;
    }

    if (isNaN(suel) || suel < 0) {
        alert("El sueldo debe ser un número válido.");
        return;
    }

    divResultado.innerHTML = '<img src="anim.gif">';

    var ajax = objetoAjax();
    ajax.open("POST","registro.php", true);
    ajax.onreadystatechange = function(){
        if (ajax.readyState == 4){
            divResultado.innerHTML = ajax.responseText;
            LimpiarCampos();
        }
    }

    ajax.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
    ajax.send("nombres="+nom+"&departamento="+dep+"&sueldo="+suel);
}

function LimpiarCampos(){
    document.nuevo_empleado.nombres.value = "";
    document.nuevo_empleado.sueldo.value  = "";
    document.nuevo_empleado.nombres.focus();
}
