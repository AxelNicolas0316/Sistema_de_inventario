<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Inventario Profesional</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://unpkg.com/html5-qrcode"></script>

<style>

body{
    background:#eef1f5;
}

/* ===== SIDEBAR ===== */
.sidebar{
    height:100vh;
    width:240px;
    background:#1f2d3d;
    color:white;
    padding:25px 15px;
    position:fixed;
}

.sidebar h4{
    font-weight:600;
    margin-bottom:30px;
}

.sidebar a{
    color:#cfd8dc;
    text-decoration:none;
    display:block;
    padding:12px;
    border-radius:8px;
    margin-bottom:8px;
    transition:0.3s;
}

.sidebar a:hover{
    background:#2c3e50;
    color:white;
}

/* ===== CONTENIDO ===== */
.content{
    margin-left:260px;
    padding:40px;
}

/* ===== CARD MODERNO ===== */
.card-custom{
    border-radius:15px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    border:none;
}

/* ===== BOTÓN ANIMADO ===== */
.btn-success{
    transition:0.2s;
}

.btn-success:hover{
    transform:scale(1.03);
}

.subtitle{
    color:#6c757d;
    font-size:14px;

}

.sidebar img{
    border-radius:10px;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<h4><i class="bi bi-box-seam"></i> INVENTARIO TI</h4>
<div class="text-center mb-4">
    <img src="logo.jpg" width="90" class="mb-2">
    <h6>Instituto Tecnologico San Antonio</h6>
    <small style="color:#cfd8dc;">Sistema de Inventario</small>
</div>


<a href="dashboard.php">
<i class="bi bi-speedometer2"></i> Dashboard
</a>

<a href="servidorweb.php">
<i class="bi bi-plus-circle"></i> Registrar
</a>

<a href="ver_equipos.php">
<i class="bi bi-table"></i> Ver Equipos
</a>

</div>

<!-- CONTENIDO -->
<div class="content">

<h3>Registrar Equipo</h3>
<p class="subtitle">Sistema de gestión y control institucional</p>

<div class="card card-custom p-4">

<form method="POST" action="guardar.php">

<label>Tipo de equipo</label>
<input list="listaEquipos" name="tipo" 
class="form-control mb-3" 
placeholder="Escribir o seleccionar tipo" required>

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

<select id="asignacion" class="form-select mb-3" onchange="mostrar()" required>
<option value="">Asignar a...</option>
<option value="persona">Persona</option>
<option value="salon">Salón</option>
</select>

<!-- PERSONA -->
<div id="personaDiv" style="display:none;">

<label>Seleccionar Persona</label>
<select name="persona" class="form-select mb-2">
<option value="">Seleccionar Persona</option>
<?php
$personas=mysqli_query($conexion,"SELECT * FROM personas");
while($p=mysqli_fetch_assoc($personas)){
echo "<option value='{$p['id']}'>{$p['nombre']} ({$p['tipo']})</option>";
}
?>
</select>

<input type="text" name="persona_nueva" class="form-control mb-3"
placeholder="O escribir nuevo nombre">
</div>

<!-- SALÓN -->
<div id="salonDiv" style="display:none;">

<label>Nombre del Salón</label>
<input type="text" name="salon_nombre" class="form-control mb-2"
placeholder="Escribir nombre real del salón">

<label>Puesto (opcional)</label>
<input type="text" name="puesto_nombre" class="form-control mb-3"
placeholder="Ej: Escritorio, Techo, Mesa 1">

</div>

<label>Código Serial</label>
<input type="text" name="serial" id="serial"
class="form-control mb-3" placeholder="Código Serial" required>

<button class="btn btn-success w-100">
<i class="bi bi-save"></i> Guardar Equipo
</button>

</form>
</div>

<h5 class="mt-4">Escanear QR</h5>
<div id="reader" class="card card-custom p-3"></div>

</div>

<script>
function mostrar(){
let v=document.getElementById("asignacion").value;
document.getElementById("personaDiv").style.display="none";
document.getElementById("salonDiv").style.display="none";

if(v==="persona"){
document.getElementById("personaDiv").style.display="block";
}
if(v==="salon"){
document.getElementById("salonDiv").style.display="block";
}
}

function onScanSuccess(decodedText){
document.getElementById("serial").value=decodedText;
}

let scanner=new Html5QrcodeScanner("reader",{fps:10,qrbox:250});
scanner.render(onScanSuccess);
</script>

</body>
</html>