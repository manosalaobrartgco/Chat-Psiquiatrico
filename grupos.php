<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: iniciar_sesion.php");
    exit();
}

include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);

$yo = $_SESSION['id'];

$grupos = mysqli_query($conexion,"
    SELECT g.id, g.nombre
    FROM grupos g
    JOIN grupos_miembros gm ON g.id = gm.id_grupo
    WHERE gm.id_usuario = $yo
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Grupos</title>

<style>
body{
    background:linear-gradient(135deg,#0a58ca,#00c2ff);
    font-family:Arial;
    padding:20px;
    color:white;
}
.contenedor{
    max-width:420px;
    margin:auto;
    background:rgba(255,255,255,0.15);
    backdrop-filter:blur(15px);
    border-radius:18px;
    padding:20px;
}
.grupo{
    padding:14px;
    border-radius:14px;
    background:rgba(255,255,255,0.18);
    margin-bottom:10px;
    cursor:pointer;
}
.grupo:hover{
    background:rgba(255,255,255,0.3);
}
.boton{
    display:block;
    padding:12px;
    text-align:center;
    background:#1e6cff;
    border-radius:12px;
    color:white;
    text-decoration:none;
    margin-top:15px;
}
</style>
</head>

<body>
<div class="contenedor">
<h2 style="text-align:center;">👥 Grupos</h2>

<?php while($g = mysqli_fetch_assoc($grupos)){ ?>
<div class="grupo"
     onclick="window.location='chat_grupo.php?id=<?php echo $g['id']; ?>'">
    👥 <?php echo htmlspecialchars($g['nombre']); ?>
</div>
<?php } ?>

<a class="boton" href="crear_grupo.php">➕ Crear grupo</a>
<a class="boton" href="cuenta.php">⬅ Volver</a>

</div>
</body>
</html>
