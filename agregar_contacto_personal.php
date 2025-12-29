<?php
session_start();
include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);

$id_usuario = $_SESSION['id'];

if(isset($_POST['nombre'])){
    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $servicio = $_POST['servicio'];

    mysqli_query($conexion,"
        INSERT INTO contactos_personales
        (id_usuario, nombre_contacto, telefono, servicio_unidad)
        VALUES ('$id_usuario','$nombre','$telefono','$servicio')
    ");

    header("Location: contactos.php");
}
?>
<form method="POST">
<h3>Agregar contacto personal</h3>
<input name="nombre" placeholder="Nombre"><br>
<input name="telefono" placeholder="Teléfono"><br>
<input name="servicio" placeholder="Servicio / Unidad"><br><br>
<button type="submit">Guardar</button>
</form>
