<?php
include("conexion.php");

if(isset($_POST['nombre'])){
    $nombre = $_POST['nombre'];
    mysqli_query($conexion,"INSERT INTO personas(nombre) VALUES('$nombre')");
}

?>

<form method="POST">
<input type="text" name="nombre" placeholder="Nombre docente" required>
<button type="submit">Agregar</button>
</form>