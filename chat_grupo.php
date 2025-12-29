<?php
session_start();
if (!isset($_SESSION['id'])) exit();

include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);

$yo = $_SESSION['id'];
$id_grupo = $_GET['id'];

$grupo = mysqli_fetch_assoc(mysqli_query($conexion,"
    SELECT nombre FROM grupos WHERE id=$id_grupo
"));
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?php echo $grupo['nombre']; ?></title>
<style>
body{background:#e5efff;font-family:Arial;}
.chat{max-width:500px;margin:auto;background:white;height:90vh;
display:flex;flex-direction:column;border-radius:15px;}
.header{padding:15px;background:#0a58ca;color:white;}
.mensajes{flex:1;padding:15px;overflow-y:auto;}
.msg{padding:10px;border-radius:14px;margin-bottom:8px;}
.enviado{background:#0a58ca;color:white;margin-left:auto;}
.recibido{background:#f1f1f1;}
.form{display:flex;padding:10px;}
</style>
</head>
<body>

<div class="chat">
<div class="header">👥 <?php echo $grupo['nombre']; ?></div>
<div class="mensajes" id="mensajes"></div>

<form class="form" id="form">
<input type="text" id="mensaje" placeholder="Mensaje..." required>
<button>➤</button>
</form>
</div>

<script>
const mensajes = document.getElementById('mensajes');
const form = document.getElementById('form');
const grupo = <?php echo $id_grupo; ?>;

form.onsubmit = e =>{
    e.preventDefault();
    fetch('enviar_mensaje.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`receptor=${grupo}&mensaje=${mensaje.value}&tipo=grupo`
    }).then(()=>mensaje.value='');
};

function cargar(){
    fetch(`cargar_mensajes.php?receptor=${grupo}&tipo=grupo`)
    .then(r=>r.json())
    .then(data=>{
        mensajes.innerHTML='';
        data.forEach(m=>{
            let d=document.createElement('div');
            d.className='msg '+(m.emisor==<?php echo $yo;?>?'enviado':'recibido');
            d.textContent=m.nombre+': '+m.mensaje;
            mensajes.appendChild(d);
        });
    });
}
setInterval(cargar,2000);
cargar();
</script>
</body>
</html>
