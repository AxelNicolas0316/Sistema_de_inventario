<?php
include("conexion.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=inventario_equipos.xls");

echo "ID\tSerial\tTipo\tPersona\tTipo Persona\tSalon\tPuesto\n";

$query = mysqli_query($conexion,"
SELECT e.*, 
p.nombre AS persona_nombre,
p.tipo AS persona_tipo,
s.nombre AS salon_nombre,
pu.nombre AS puesto_nombre
FROM equipos e
LEFT JOIN personas p ON e.id_persona = p.id
LEFT JOIN salones s ON e.id_salon = s.id
LEFT JOIN puestos pu ON e.id_puesto = pu.id
");

while($row = mysqli_fetch_assoc($query)){
    echo $row['id']."\t";
    echo "'".$row['serial']."'\t";
    echo $row['tipo']."\t";
    echo ($row['persona_nombre'] ?? '')."\t";
    echo ($row['persona_tipo'] ?? '')."\t";
    echo ($row['salon_nombre'] ?? '')."\t";
    echo ($row['puesto_nombre'] ?? '')."\n";
}
exit();
?>