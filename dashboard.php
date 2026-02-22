<?php
include("conexion.php");

/* ===== CONTADORES ===== */
$total_equipos = mysqli_fetch_assoc(mysqli_query($conexion,"SELECT COUNT(*) as total FROM equipos"))['total'];

$total_docentes = mysqli_fetch_assoc(mysqli_query($conexion,"SELECT COUNT(*) as total FROM personas WHERE tipo='Docente'"))['total'];

$total_admin = mysqli_fetch_assoc(mysqli_query($conexion,"SELECT COUNT(*) as total FROM personas WHERE tipo='Administrativo'"))['total'];

$total_salones = mysqli_fetch_assoc(mysqli_query($conexion,"SELECT COUNT(*) as total FROM salones"))['total'];

/* ===== EQUIPOS POR TIPO ===== */
$tipos_query = mysqli_query($conexion,"
SELECT tipo, COUNT(*) as cantidad 
FROM equipos 
GROUP BY tipo
");

$tipos = [];
$cantidades = [];

while($row = mysqli_fetch_assoc($tipos_query)){
    $tipos[] = $row['tipo'];
    $cantidades[] = $row['cantidad'];
}

/* ===== TOP SALONES ===== */
$salones_query = mysqli_query($conexion,"
SELECT s.nombre, COUNT(e.id) as cantidad
FROM salones s
LEFT JOIN equipos e ON e.id_salon = s.id
GROUP BY s.id
ORDER BY cantidad DESC
LIMIT 5
");

/* ===== ÚLTIMOS REGISTROS ===== */
$ultimos = mysqli_query($conexion,"
SELECT serial, tipo 
FROM equipos 
ORDER BY id DESC 
LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{ background:#eef1f5; }
.card-custom{
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<div class="container mt-4">

<h2 class="mb-4">📊 Dashboard Inventario</h2>

<!-- TARJETAS -->
<div class="row mb-4">

<div class="col-md-3">
<div class="card card-custom p-3 text-center bg-primary text-white">
<h5>Total Equipos</h5>
<h3><?php echo $total_equipos; ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card card-custom p-3 text-center bg-success text-white">
<h5>Docentes</h5>
<h3><?php echo $total_docentes; ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card card-custom p-3 text-center bg-warning text-dark">
<h5>Administrativos</h5>
<h3><?php echo $total_admin; ?></h3>
</div>
</div>

<div class="col-md-3">
<div class="card card-custom p-3 text-center bg-dark text-white">
<h5>Salones</h5>
<h3><?php echo $total_salones; ?></h3>
</div>
</div>

</div>

<!-- GRÁFICA -->
<div class="card card-custom p-4 mb-4">
<h5>Equipos por Tipo</h5>
<canvas id="grafica"></canvas>
</div>

<!-- TOP SALONES + ÚLTIMOS -->
<div class="row">

<div class="col-md-6">
<div class="card card-custom p-3">
<h5>Top 5 Salones con más equipos</h5>
<table class="table">
<tr><th>Salón</th><th>Cantidad</th></tr>
<?php while($s = mysqli_fetch_assoc($salones_query)){ ?>
<tr>
<td><?php echo $s['nombre']; ?></td>
<td><?php echo $s['cantidad']; ?></td>
</tr>
<?php } ?>
</table>
</div>
</div>

<div class="col-md-6">
<div class="card card-custom p-3">
<h5>Últimos 5 Equipos Registrados</h5>
<table class="table">
<tr><th>Serial</th><th>Tipo</th></tr>
<?php while($u = mysqli_fetch_assoc($ultimos)){ ?>
<tr>
<td><?php echo $u['serial']; ?></td>
<td><?php echo $u['tipo']; ?></td>
</tr>
<?php } ?>
</table>
</div>
</div>

</div>

<a href="index.php" class="btn btn-secondary mt-4">Volver</a>

</div>

<script>
const ctx = document.getElementById('grafica');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($tipos); ?>,
        datasets: [{
            label: 'Cantidad',
            data: <?php echo json_encode($cantidades); ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.6)'
        }]
    }
});
</script>

</body>
</html>