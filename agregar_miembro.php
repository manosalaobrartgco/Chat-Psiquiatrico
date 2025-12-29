<?php
session_start();
include("Conexion.php");
$conexion=mysqli_connect($host,$user,$pw,$bd);

$id_grupo=$_GET['id'];

if($_POST){
    $usuario=$_POST['usuario'];
    mysqli_query($conexion,"
        INSERT INTO grupos_miembros (id_grupo,id_usuario)
        VALUES ($id_grupo,$usuario)
    ");
}

$usuarios=mysqli_query($conexion,"SELECT id,nombre FROM usuarios");
?>
<form method="POST">
<select name="usuario">
<?php while($u=mysqli_fetch_assoc($usuarios)){ ?>
<option value="<?=$u['id']?>"><?=$u['nombre']?></option>
<?php } ?>
</select>
<button>Agregar</button>
</form>
