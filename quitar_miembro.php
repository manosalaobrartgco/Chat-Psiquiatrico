<?php
include("Conexion.php");
$conexion=mysqli_connect($host,$user,$pw,$bd);

$g=$_GET['g'];
$u=$_GET['u'];

mysqli_query($conexion,"
    DELETE FROM grupos_miembros
    WHERE id_grupo=$g AND id_usuario=$u
");

header("Location: miembros_grupo.php?id=$g");
