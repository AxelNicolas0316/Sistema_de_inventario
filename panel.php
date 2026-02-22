<?php
include("conexion.php");

$serial = $_POST['serial'];
$tipo = $_POST['tipo'];
$persona = $_POST['persona'] ?: NULL;
$salon = $_POST['salon'] ?: NULL;

$verificar = mysqli_query($conexion,"SELECT * FROM equipos WHERE serial='$serial'");

if(mysqli_num_rows($verificar) > 0){
    echo "<h2 style='color:red;'>⚠ Este serial ya está registrado</h2>";
    echo "<a href='index.php'>Volver</a>";
}else{
    mysqli_query($conexion,"INSERT INTO equipos(serial,tipo,id_persona,id_salon)
    VALUES('$serial','$tipo','$persona','$salon')");
    
    echo "<h2 style='color:green;'>✔ Equipo registrado correctamente</h2>";
    echo "<a href='index.php'>Volver a escanear</a>";
}
?>