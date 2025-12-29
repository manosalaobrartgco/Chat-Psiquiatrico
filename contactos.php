<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: iniciar_sesion.php");
    exit();
}

include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);

$id_usuario = $_SESSION['id'];

/* CONTACTOS INTERNOS */
$internos = mysqli_query($conexion, "
    SELECT u.id, u.nombre, u.servicio_unidad
    FROM contactos_internos ci
    JOIN usuarios u ON ci.id_contacto = u.id
    WHERE ci.id_usuario = '$id_usuario'
");

/* CONTACTOS PERSONALES */
$personales = mysqli_query($conexion, "
    SELECT id, nombre_contacto, telefono, servicio_unidad
    FROM contactos_personales
    WHERE id_usuario = '$id_usuario'
");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Contactos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        
    </style>
</head>

<body>
    <div class="contenedor">
        <div class="titulo">📇 Mis Contactos</div>

        <?php if (mysqli_num_rows($internos) > 0) { ?>
            <h3>Internos</h3>
            <?php while ($c = mysqli_fetch_array($internos)) { ?>
                <div class="contacto">
                    <div onclick="window.location='chat.php?id=<?php echo $c['id']; ?>&tipo=interno'">
                        <div class="nombre"><?php echo $c['nombre']; ?></div>
                        <div class="unidad"><?php echo $c['servicio_unidad']; ?></div>
                    </div>

                    <!-- BOTÓN ELIMINAR -->
                    <form method="POST" action="eliminar_contacto.php" style="margin-top:8px;">
                        <input type="hidden" name="tipo" value="interno">
                        <input type="hidden" name="id_contacto" value="<?php echo $c['id']; ?>">
                        <button class="btn-eliminar" onclick="return confirm('¿Eliminar este contacto?')">
                            🗑 Eliminar
                        </button>
                    </form>
                </div>

            <?php } ?>
        <?php } ?>

        <?php if (mysqli_num_rows($personales) > 0) { ?>
            <h3>Personales</h3>
            <?php while ($p = mysqli_fetch_array($personales)) { ?>
                <div class="contacto">
                    <div onclick="window.location='chat.php?id=<?php echo $p['id']; ?>&tipo=personal'">
                        <div class="nombre"><?php echo $p['nombre_contacto']; ?></div>
                        <div class="unidad"><?php echo $p['servicio_unidad']; ?></div>
                        <div class="telefono"><?php echo $p['telefono']; ?></div>
                    </div>

                    <!-- BOTÓN ELIMINAR -->
                    <form method="POST" action="eliminar_contacto.php" style="margin-top:8px;">
                        <input type="hidden" name="tipo" value="personal">
                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                        <button class="btn-eliminar" onclick="return confirm('¿Eliminar este contacto?')">
                            🗑 Eliminar
                        </button>
                    </form>
                </div>

            <?php } ?>
        <?php } ?>

        <div class="acciones">
            <a class="btn" href="agregar_contacto_interno.php">➕ Agregar Interno</a>
            <a class="btn" href="agregar_contacto_personal.php">➕ Agregar Personal</a>
            <a class="btn" href="cuenta.php">⬅ Volver</a>
        </div>

    </div>


</body>

</html>

</html>