<?php
session_start();
$id_usuarioooo = $_SESSION['id'];
$nombre = $_SESSION['Nombre'];
$Unidad = $_SESSION['Servicio_Unidad'];

include "conexion_chat.php";
include "conexion.php";
?>
<!DOCTYPE html>
<html>

<head>
<title>Chat Psiquiátrico</title>
<meta charset="UTF-8">

<style>
/* ======== ESTILO GENERAL ======== */
body{
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background:#e6ebf0;
    height:100vh;
    display:flex;
    flex-direction: column;
}

/* ======== CABECERA DEL CHAT ======== */
.header{
    background:#075E54;
    color:white;
    padding:12px;
    display:flex;
    align-items:center;
    gap:15px;
    box-shadow:0 2px 5px rgba(0,0,0,0.3);
}

.header .perfil{
    width:50px;
    height:50px;
    border-radius:50%;
    overflow:hidden;
    border:2px solid white;
}

.header img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.user-info{
    flex:1;
}

.user-info .nombre{
    font-size:20px;
    font-weight:bold;
}

.user-info .unidad{
    font-size:13px;
    opacity:0.8;
}

.cerrar{
    color:#ffdddd;
    font-weight:bold;
    text-decoration:none;
    background:#c62828;
    padding:8px 14px;
    border-radius:8px;
}

/* ======== ÁREA DEL CHAT ======== */
#chatbox{
    flex:1;
    padding:15px;
    overflow-y:auto;
    background:white;
    border-top:1px solid #ccc;
}

/* ======== ENVIAR MENSAJE ======== */
.formulario{
    display:flex;
    padding:10px;
    background:#f5f5f5;
    border-top:1px solid #ccc;
}

#usermsg{
    flex:1;
    padding:12px;
    border-radius:20px;
    border:1px solid #bbb;
    font-size:15px;
}

#submitmsg{
    margin-left:10px;
    padding:12px 20px;
    background:#128C7E;
    color:white;
    border:none;
    border-radius:20px;
    cursor:pointer;
    font-size:15px;
}

#submitmsg:hover{
    background:#0d6e63;
}
</style>

<link rel="stylesheet" href="img_perfil.css" />
</head>

<body>

<!-- ======== CABECERA SUPERIOR ======== -->
<div class="header">

    <!-- FOTO DE PERFIL -->
    <div class="perfil">
        <?php
        $consulta = mysqli_query($conexion, 
            "SELECT tipo, contenido 
             FROM img_perfil 
             WHERE id_usuario='$id_usuarioooo'
             ORDER BY id DESC LIMIT 1");

        if (mysqli_num_rows($consulta) > 0) {
            $fila = mysqli_fetch_array($consulta);
            echo "<img src='data:{$fila['tipo']};base64," . base64_encode($fila['contenido']) . "'>";
        } else {
            echo "<img src='img/robot.png'>";
        }
        ?>
    </div>

    <!-- NOMBRE + UNIDAD -->
    <div class="user-info">
        <div class="nombre"><?php echo $nombre; ?></div>
        <div class="unidad"><?php echo $Unidad; ?></div>
    </div>

    <!-- CERRAR SESIÓN -->
    <a class="cerrar" href="Cerrar_Session.php">Cerrar</a>

</div>

<!-- ======== CAJA DEL CHAT ======== -->
<div id="chatbox">
    <!-- Se actualiza desde script.js -->
</div>

<!-- ======== ENVIAR MENSAJE ======== -->
<form class="formulario" action="mensajeria.php" method="post">
    <input name="mensaje" type="text" id="usermsg" placeholder="Escribe un mensaje..." />
    <input name="enviar" type="submit" id="submitmsg" value="➤" />
</form>

<?php
if (isset($_POST['enviar'])) {

    $mensaje = $_POST['mensaje'];

    if (!empty($mensaje)) {
        $sql = "INSERT INTO mensajes(id_usuario, mensaje) VALUES ('$id_usuarioooo', '$mensaje')";
        if (mysqli_query($conexion, $sql)) {
            echo "<embed loop='false' src='messenger-tono-mensaje-.mp3' hidden autoplay>";
        }
    }
}
?>

<script src="script.js"></script>

</body>
</html>
