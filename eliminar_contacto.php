<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: iniciar_sesion.php");
    exit();
}

include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);

$id_usuario = $_SESSION['id'];
$tipo = $_POST['tipo'] ?? '';

if ($tipo === 'interno') {

    $id_contacto = $_POST['id_contacto'] ?? 0;

    $stmt = $conexion->prepare("
        DELETE FROM contactos_internos 
        WHERE id_usuario = ? AND id_contacto = ?
    ");
    $stmt->bind_param("ii", $id_usuario, $id_contacto);
    $stmt->execute();
    $stmt->close();

} elseif ($tipo === 'personal') {

    $id = $_POST['id'] ?? 0;

    $stmt = $conexion->prepare("
        DELETE FROM contactos_personales 
        WHERE id = ? AND id_usuario = ?
    ");
    $stmt->bind_param("ii", $id, $id_usuario);
    $stmt->execute();
    $stmt->close();
}

mysqli_close($conexion);
header("Location: contactos.php");
exit();
