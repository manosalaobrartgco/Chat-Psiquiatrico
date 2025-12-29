<?php
session_start();
include("Conexion.php");

$conexion = mysqli_connect($host,$user,$pw,$bd);
$yo = $_SESSION['id'];

$r = mysqli_query($conexion,"
    SELECT COUNT(*) nuevos
    FROM mensajes
    WHERE receptor=$yo AND leido=0
");

echo json_encode(mysqli_fetch_assoc($r));
