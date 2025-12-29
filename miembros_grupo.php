<?php
session_start();
include("Conexion.php");
$conexion = mysqli_connect($host,$user,$pw,$bd);

$yo = $_SESSION['id'];
$id_grupo = $_GET['id'];

$grupo = mysqli_fetch_assoc(mysqli_query($conexion,"
    SELECT * FROM grupos WHERE id=$id_grupo
"));

if($grupo['creado_por'] != $yo){
    die("No autorizado");
}

$miembros = mysqli_query($conexion,"
    SELECT u.id, u.nombre
    FROM grupos_miembros gm
    JOIN usuarios u ON gm.id_usuario = u.id
    WHERE gm.id_grupo=$id_grupo
");
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Miembros</title></head>
<body>
<h2>👥 Miembros del grupo</h2>

<?php while($m=mysqli_fetch_assoc($miembros)){ ?>
<div>
    <?= $m['nombre'] ?>
    <?php if($m['id'] != $yo){ ?>
        <a href="quitar_miembro.php?g=<?=$id_grupo?>&u=<?=$m['id']?>">❌</a>
    <?php } ?>
</div>
<?php } ?>

<a href="agregar_miembro.php?id=<?=$id_grupo?>">➕ Agregar</a><br>
<a href="grupos.php">⬅ Volver</a>


<a href="eliminar_grupo.php?id=<?=$id_grupo?>" onclick="return confirm('¿Eliminar grupo?')">
🗑 Eliminar grupo
</a>

</body>
</html>
