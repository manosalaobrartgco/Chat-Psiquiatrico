<?php
session_start();
include("Conexion.php");
$conexion=mysqli_connect($host,$user,$pw,$bd);

$yo=$_SESSION['id'];
$id=$_GET['id'];

$g=mysqli_fetch_assoc(mysqli_query($conexion,"
    SELECT creado_por FROM grupos WHERE id=$id
"));

if($g['creado_por']!=$yo){
    die("No autorizado");
}

mysqli_query($conexion,"DELETE FROM mensajes WHERE receptor=$id");
mysqli_query($conexion,"DELETE FROM grupos_miembros WHERE id_grupo=$id");
mysqli_query($conexion,"DELETE FROM grupos WHERE id=$id");

header("Location: grupos.php");
