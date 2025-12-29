<!--?php
session_start();
$Tiempo_Actual = date("Y-m-d H:i:s ");
echo $Tiempo_Actual;

$_telefono = $_POST['F_Servicio'];
$_nombre = $_POST['F_Nombre'];
$_contrasenia = $_POST['F_Contrasenia'];
include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);
if (!$conexion) {
     die("no se ha podido conectar" . mysqli_connect_error());
} else {
     $_Peticion = "INSERT INTO usuarios (servicio_unidad, nombre, pasword) VALUES ('$_telefono', '$_nombre', '$_contrasenia')";
     if (mysqli_query($conexion, $_Peticion)) {
          echo "Usuario registrado satisfactoriamente";
          echo "<meta http-equiv=Refresh content=\"1; url=iniciar_sesion.php\" />";
     } else {
          echo "Error: " . $_Peticion . "<br>" . mysqli_error($conexion);
     }
     mysqli_close($conexion);
}
?-->

<?php
session_start();
date_default_timezone_set("America/La_Paz");

// Mostrar fecha actual (opcional)
$Tiempo_Actual = date("Y-m-d H:i:s");
echo $Tiempo_Actual;

// Capturar datos del formulario
$servicio = $_POST['F_Servicio'] ?? '';
$nombre   = $_POST['F_Nombre'] ?? '';
$telefono = $_POST['F_Telefono'] ?? null;   // nuevo
$pass     = $_POST['F_Contrasenia'] ?? '';

// Seguridad: encriptar contraseña
$passHash = password_hash($pass, PASSWORD_DEFAULT);

// Conectar a base de datos
include("Conexion.php");
$conexion = mysqli_connect($host, $user, $pw, $bd);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Usar consulta preparada (seguro)
$Peticion = $conexion->prepare("
    INSERT INTO usuarios (servicio_unidad, nombre, telefono, pasword)
    VALUES (?, ?, ?, ?)
");

$Peticion->bind_param("ssss", $servicio, $nombre, $telefono, $passHash);

if ($Peticion->execute()) {
    echo "Usuario registrado satisfactoriamente";
    echo "<meta http-equiv='Refresh' content='1; url=iniciar_sesion.php' />";
} else {
    echo "Error al registrar: " . $conexion->error;
}

// Cerrar conexión
$Peticion->close();
$conexion->close();
?>
