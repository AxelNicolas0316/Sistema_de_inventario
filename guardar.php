<?php
include("conexion.php");

$serial=$_POST['serial'];
$tipo=$_POST['tipo'];

$persona=!empty($_POST['persona'])?intval($_POST['persona']):NULL;
$persona_nueva=!empty($_POST['persona_nueva'])?$_POST['persona_nueva']:NULL;

$salon_nombre = !empty($_POST['salon_nombre']) ? $_POST['salon_nombre'] : NULL;
$salon = NULL;

if($salon_nombre != NULL){

$buscar_salon = mysqli_query($conexion,"SELECT id FROM salones WHERE nombre='$salon_nombre'");

if(mysqli_num_rows($buscar_salon) > 0){
$row = mysqli_fetch_assoc($buscar_salon);
$salon = $row['id'];
}else{
mysqli_query($conexion,"INSERT INTO salones(nombre) VALUES('$salon_nombre')");
$salon = mysqli_insert_id($conexion);
}
}
$puesto_nombre=!empty($_POST['puesto_nombre'])?$_POST['puesto_nombre']:NULL;

if($persona_nueva!=NULL){
mysqli_query($conexion,"INSERT INTO personas(nombre,tipo)
VALUES('$persona_nueva','Docente')");
$persona=mysqli_insert_id($conexion);
}

$puesto_id=NULL;

if($salon!=NULL && $puesto_nombre!=NULL){
mysqli_query($conexion,"INSERT INTO puestos(nombre,id_salon)
VALUES('$puesto_nombre',$salon)");
$puesto_id=mysqli_insert_id($conexion);
}

mysqli_query($conexion,"INSERT INTO equipos(serial,tipo,id_persona,id_salon,id_puesto)
VALUES('$serial','$tipo',".($persona??"NULL").",".($salon??"NULL").",".($puesto_id??"NULL").")");

header("Location:ver_equipos.php");
exit();
?>