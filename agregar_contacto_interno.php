<?php
session_start();
include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);

$id_usuario = $_SESSION['id'];

if(isset($_POST['id_contacto'])){
    $id_contacto = $_POST['id_contacto'];

    mysqli_query($conexion,"
        INSERT INTO contactos_internos (id_usuario, id_contacto)
        VALUES ('$id_usuario', '$id_contacto')
    ");

    header("Location: contactos.php");
}
$usuarios = mysqli_query($conexion,"
    SELECT id, nombre FROM usuarios WHERE id != '$id_usuario'
");
?>
<form method="POST">
<h3>Agregar contacto interno</h3>
<select name="id_contacto">
<?php while($u = mysqli_fetch_assoc($usuarios)){ ?>
<option value="<?= $u['id'] ?>"><?= $u['nombre'] ?></option>
<?php } ?>
</select>
<br><br>
<button type="submit">Guardar</button>
</form>
