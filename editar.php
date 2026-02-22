<?php
include("conexion.php");
$id = intval($_GET['id']);

$equipo = mysqli_fetch_assoc(mysqli_query($conexion,"
SELECT * FROM equipos WHERE id=$id
"));

if(isset($_POST['actualizar'])){

$serial = $_POST['serial'];
$tipo = $_POST['tipo'];

$persona_nombre = $_POST['persona_nombre'];
$salon_nombre = $_POST['salon_nombre'];
$puesto_nombre = $_POST['puesto_nombre'];

$id_persona = "NULL";
$id_salon = "NULL";
$id_puesto = "NULL";

/* ===== PERSONA ===== */
if(!empty($persona_nombre)){
$buscar = mysqli_query($conexion,"SELECT id FROM personas WHERE nombre='$persona_nombre'");
if(mysqli_num_rows($buscar)>0){
$row = mysqli_fetch_assoc($buscar);
$id_persona = $row['id'];
}else{
mysqli_query($conexion,"INSERT INTO personas(nombre,tipo) VALUES('$persona_nombre','General')");
$id_persona = mysqli_insert_id($conexion);
}
}

/* ===== SALON ===== */
if(!empty($salon_nombre)){
$buscar = mysqli_query($conexion,"SELECT id FROM salones WHERE nombre='$salon_nombre'");
if(mysqli_num_rows($buscar)>0){
$row = mysqli_fetch_assoc($buscar);
$id_salon = $row['id'];
}else{
mysqli_query($conexion,"INSERT INTO salones(nombre) VALUES('$salon_nombre')");
$id_salon = mysqli_insert_id($conexion);
}
}

/* ===== PUESTO ===== */
if(!empty($puesto_nombre)){
$buscar = mysqli_query($conexion,"SELECT id FROM puestos WHERE nombre='$puesto_nombre'");
if(mysqli_num_rows($buscar)>0){
$row = mysqli_fetch_assoc($buscar);
$id_puesto = $row['id'];
}else{
mysqli_query($conexion,"INSERT INTO puestos(nombre) VALUES('$puesto_nombre')");
$id_puesto = mysqli_insert_id($conexion);
}
}

/* ===== ACTUALIZAR ===== */
mysqli_query($conexion,"
UPDATE equipos SET
serial='$serial',
tipo='$tipo',
id_persona=$id_persona,
id_salon=$id_salon,
id_puesto=$id_puesto
WHERE id=$id
");

header("Location: ver_equipos.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h3>Editar Equipo</h3>

<form method="POST">

<label>Serial</label>
<input type="text" name="serial" value="<?php echo $equipo['serial']; ?>" class="form-control mb-3">

<label>Tipo (puedes escribir)</label>
<input list="listaEquipos" name="tipo" 
value="<?php echo $equipo['tipo']; ?>" 
class="form-control mb-3">

<datalist id="listaEquipos">
<option value="Laptop">
<option value="CPU">
<option value="Monitor">
<option value="Teclado">
<option value="Mouse">
<option value="Proyector">
<option value="Pizarra Tactil">
<option value="Impresora">
<option value="Router">
<option value="Switch">
</datalist>

<label>Persona (puedes escribir)</label>
<input list="listaPersonas" name="persona_nombre" 
class="form-control mb-3"
placeholder="Escribir o seleccionar">

<datalist id="listaPersonas">
<?php
$personas = mysqli_query($conexion,"SELECT * FROM personas");
while($p = mysqli_fetch_assoc($personas)){
echo "<option value='{$p['nombre']}'>";
}
?>
</datalist>

<label>Salón (puedes escribir)</label>
<input list="listaSalones" name="salon_nombre" 
class="form-control mb-3"
placeholder="Escribir o seleccionar">

<datalist id="listaSalones">
<?php
$salones = mysqli_query($conexion,"SELECT * FROM salones");
while($s = mysqli_fetch_assoc($salones)){
echo "<option value='{$s['nombre']}'>";
}
?>
</datalist>

<label>Puesto (puedes escribir)</label>
<input list="listaPuestos" name="puesto_nombre" 
class="form-control mb-3"
placeholder="Ej: Mesa 1, Escritorio Admin">

<datalist id="listaPuestos">
<?php
$puestos = mysqli_query($conexion,"SELECT * FROM puestos");
while($pu = mysqli_fetch_assoc($puestos)){
echo "<option value='{$pu['nombre']}'>";
}
?>
</datalist>

<button name="actualizar" class="btn btn-success">Actualizar</button>
<a href="ver_equipos.php" class="btn btn-secondary">Volver</a>

</form>

</body>
</html>