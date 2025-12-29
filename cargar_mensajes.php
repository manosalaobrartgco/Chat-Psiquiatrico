<?php
session_start();
if(!isset($_SESSION['id'])) exit();

include("Conexion.php");
$conexion = mysqli_connect($host,$user,$pw,$bd);

$yo = $_SESSION['id'];
$receptor = intval($_GET['receptor'] ?? 0);
$tipo = $_GET['tipo'] ?? 'interno';

if($tipo == 'grupo'){
    // Mensajes de grupo
    $sql = "
        SELECT m.emisor, m.mensaje, u.nombre
        FROM mensajes m
        JOIN usuarios u ON m.emisor = u.id
        WHERE m.receptor = $receptor AND m.tipo='grupo'
        ORDER BY m.fecha ASC
    ";
} else {
    // Mensajes 1 a 1
    $sql = "
        SELECT m.emisor, m.mensaje, u.nombre
        FROM mensajes m
        JOIN usuarios u ON m.emisor = u.id
        WHERE (m.emisor=$yo AND m.receptor=$receptor)
           OR (m.emisor=$receptor AND m.receptor=$yo)
        ORDER BY m.fecha ASC
    ";
}

$result = mysqli_query($conexion,$sql);
$datos=[];
while($f = mysqli_fetch_assoc($result)){
    $datos[] = $f;
}
echo json_encode($datos);
?>
