<?php
include("conexion.php");

$buscar = isset($_GET['buscar']) ? $_GET['buscar'] : '';

$query = mysqli_query($conexion,"
SELECT e.id, e.serial, e.tipo, 
p.nombre as persona, 
s.nombre as salon,
pu.nombre as puesto
FROM equipos e
LEFT JOIN personas p ON e.id_persona = p.id
LEFT JOIN salones s ON e.id_salon = s.id
LEFT JOIN puestos pu ON e.id_puesto = pu.id
WHERE e.serial LIKE '%$buscar%' 
OR e.tipo LIKE '%$buscar%'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Lista Equipos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Lista de Equipos</h2>
    <div>
        <a href="exportar_excel.php" class="btn btn-success">
            📊 Exportar Excel
        </a>
        <a href="dashboard.php" class="btn btn-secondary">
            Volver
        </a>
    </div>
</div>

<form method="GET" class="mb-3">
<input type="text" name="buscar" class="form-control" 
placeholder="Buscar por serial o tipo" 
value="<?php echo $buscar; ?>">
</form>

<table class="table table-bordered table-striped table-hover">
<tr class="table-dark">
<th>Serial</th>
<th>Tipo</th>
<th>Persona</th>
<th>Salón</th>
<th>Puesto</th>
<th>Acciones</th>
</tr>

<?php while($row = mysqli_fetch_assoc($query)) { ?>
<tr>
<td><?php echo $row['serial']; ?></td>
<td><?php echo $row['tipo']; ?></td>
<td><?php echo $row['persona'] ?? '---'; ?></td>
<td><?php echo $row['salon'] ?? '---'; ?></td>
<td><?php echo $row['puesto'] ?? '---'; ?></td>
<td>
<a href="editar.php?id=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-warning">Editar</a>

<a href="eliminar.php?id=<?php echo $row['id']; ?>" 
class="btn btn-sm btn-danger" 
onclick="return confirm('¿Eliminar equipo?')">Eliminar</a>
</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>