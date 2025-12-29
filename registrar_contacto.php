<?php
session_start();
include("Conexion.php");

$conexion = mysqli_connect($host, $user, $pw, $bd);

$id_usuario = $_SESSION['id'];
$nombre = $_POST['nombre_contacto'];
$tel = $_POST['telefono'];
$unidad = $_POST['servicio_unidad'];

$sql = "INSERT INTO contactos(id_usuario, nombre_contacto, telefono, servicio_unidad)
VALUES ('$id_usuario', '$nombre', '$tel', '$unidad')";

mysqli_query($conexion, $sql);

echo "<script>alert('Contacto agregado correctamente');</script>";
echo "<meta http-equiv='Refresh' content='0; url=contactos.php'>";
?>
