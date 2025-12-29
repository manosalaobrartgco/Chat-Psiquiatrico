<?php
session_start();

if (!isset($_SESSION['id'])) {
    echo '<meta http-equiv="Refresh" content="0; url=iniciar_sesion.html">';
    exit();
}

include("Conexion.php");

$conexion = mysqli_connect($host, $user, $pw);
mysqli_select_db($conexion, $bd);

$id = $_SESSION['id'];

$consulta = mysqli_query($conexion, "SELECT nombre, servicio_unidad FROM usuarios WHERE id='$id'");
$usuario = mysqli_fetch_array($consulta);

//desde aqui se añadio 
$yo = $_SESSION['id'];

$r = mysqli_query($conexion, "
    SELECT COUNT(*) nuevos
    FROM mensajes
    WHERE receptor = $yo AND leido = 0
");

$nuevos = mysqli_fetch_assoc($r)['nuevos'];

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>

    <!-- GOOGLE FONTS -->


    <style>

    </style>
    <link rel="stylesheet" href="style.css">
</head>

<body>
<p class="app" id="app">&#9776;</p>
    <div class="contenedor" id="contenedor">
        <div class="encabezado_menu">
            
            <div class="Datos_usuario">
                <div class="titulo">
                    <?php echo $usuario['nombre']; ?>
                </div>

                <div class="subtitulo">
                    Servicio / Unidad: <b><?php echo $usuario['servicio_unidad']; ?></b>
                </div>
            </div>
        </div>
        <!-- MENÚ PRINCIPAL -->
        <button class="menu-boton" onclick="window.location='contactos.php'">📇 Contactos</button>
        <!--button class="menu-boton" onclick="window.location='mensajes.php'">💬 Mensajes</button-->
        <div class="menu-boton" onclick="window.location='mensajes.php'">
            💬 Mensajesssss
            <?php if ($nuevos > 0) { ?>
            <span class="badge"><?php echo $nuevos; ?></span>
            <?php } ?>
        </div>

        <button class="menu-boton" onclick="window.location='grupos.php'">👥 Grupos</button>
        <button class="menu-boton" onclick="window.location='notificaciones.php'">🔔 Notificaciones</button>
        <button class="menu-boton" onclick="window.location='ajustes.php'">⚙️ Ajustes</button>

        <form method="POST" action="cerrar_sesion.php">
            <button class="menu-boton cerrar" type="submit">🚪 Cerrar sesión</button>
        </form>

    </div>
    <script>
    setInterval(() => {
        fetch('contador_mensajes.php')
            .then(r => r.json())
            .then(d => {
                const badge = document.querySelector('.badge');
                if (d.nuevos > 0) {
                    badge.innerText = d.nuevos;
                    badge.style.display = 'inline-block';
                } else if (badge) {
                    badge.style.display = 'none';
                }
            });
    }, 3000);
    </script>
    <script src="eventos.js"></script>

</body>

</html>