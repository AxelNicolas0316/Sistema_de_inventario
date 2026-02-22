<?php
include("conexion.php");
$id=intval($_GET['id']);
mysqli_query($conexion,"DELETE FROM equipos WHERE id=$id");
header("Location:ver_equipos.php");
exit();
?>