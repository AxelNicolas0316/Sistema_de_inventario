<?php
include("conexion.php");

$id_salon = $_GET['id_salon'];

$puestos = mysqli_query($conexion,"SELECT * FROM puestos WHERE id_salon='$id_salon'");

echo "<option value=''>Seleccionar Puesto</option>";

while($p = mysqli_fetch_assoc($puestos)){
    echo "<option value='".$p['id']."'>".$p['nombre']."</option>";
}
?>