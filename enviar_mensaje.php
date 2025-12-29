<?php
session_start();
if(!isset($_SESSION['id'])) exit();

include("Conexion.php");
$conexion = mysqli_connect($host,$user,$pw,$bd);

$emisor   = $_SESSION['id'];
$receptor = intval($_POST['receptor'] ?? 0);
$mensaje  = trim($_POST['mensaje'] ?? '');

if(!$receptor || !$mensaje) exit();

$stmt = $conexion->prepare(
    "INSERT INTO mensajes (emisor,receptor,mensaje) VALUES (?,?,?)"
);
$stmt->bind_param("iis",$emisor,$receptor,$mensaje);
$stmt->execute();
