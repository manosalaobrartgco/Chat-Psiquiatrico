<?php
session_start();
if (!isset($_SESSION['id'])) exit();

include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nombre = trim($_POST['nombre']);
    $yo = $_SESSION['id'];

    mysqli_query($conexion,"
        INSERT INTO grupos (nombre, creado_por)
        VALUES ('$nombre', $yo)
    ");

    $id_grupo = mysqli_insert_id($conexion);

    mysqli_query($conexion,"
        INSERT INTO grupos_miembros (id_grupo, id_usuario)
        VALUES ($id_grupo, $yo)
    ");

    header("Location: grupos.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Crear grupo</title>
</head>
<body style="background:#0a58ca;color:white;font-family:Arial;padding:20px">
<h2>➕ Crear grupo</h2>

<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre del grupo" required>
    <br><br>
    <button>Crear</button>
</form>

<a href="grupos.php" style="color:white;">⬅ Volver</a>
</body>
</html>
