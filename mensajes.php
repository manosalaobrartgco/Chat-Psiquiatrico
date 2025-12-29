<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: iniciar_sesion.php");
    exit();
}

include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);

$yo = $_SESSION['id'];

$sql = "
SELECT 
    u.id,
    u.nombre,
    MAX(m.fecha) AS ultima_fecha,
    SUBSTRING_INDEX(
        GROUP_CONCAT(m.mensaje ORDER BY m.fecha DESC),
        ',',1
    ) AS ultimo_mensaje
FROM mensajes m
JOIN usuarios u 
    ON (u.id = m.emisor OR u.id = m.receptor)
WHERE (m.emisor = $yo OR m.receptor = $yo)
  AND u.id != $yo
GROUP BY u.id
ORDER BY ultima_fecha DESC
";

$result = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mensajes</title>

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
.chat-item{
    padding:14px;
    border-radius:14px;
    background:rgba(255,255,255,0.18);
    margin-bottom:10px;
    cursor:pointer;
}
.chat-item:hover{
    background:rgba(255,255,255,0.3);
}
.nombre{
    font-weight:bold;
}
.ultimo{
    font-size:13px;
    opacity:0.85;
}
.fecha{
    font-size:11px;
    opacity:0.7;
}


</style>
</head>

<body>
<div class="contenedor">
<h2 style="text-align:center;">💬 Mensajes</h2>

<?php while($c = mysqli_fetch_assoc($result)){ ?>
<div class="chat-item"
     onclick="window.location='chat.php?id=<?php echo $c['id']; ?>&tipo=interno'">
    <div class="nombre"><?php echo $c['nombre']; ?></div>
    <div class="ultimo"><?php echo htmlspecialchars($c['ultimo_mensaje']); ?></div>
    <div class="fecha"><?php echo $c['ultima_fecha']; ?></div>
</div>
<?php } ?>

<a href="cuenta.php" style="color:white;display:block;text-align:center;margin-top:15px;">⬅ Volver</a>
</div>
</body>
</html>
