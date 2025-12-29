<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
</head>

<body>

     <?php
     session_start();
     $idpasado = $_SESSION['id'];
     include("Conexion.php");
     echo $idpasado;
  
     $conexion = mysqli_connect($host, $user, $pw) or die("error" . $mysqli->connect_errno);
     if (isset($idpasado)) {
          $conexion = mysqli_connect($host, $user, $pw) or die("error" . $mysqli->connect_errno);
          if ($conexion) {
               $DataBase = mysqli_select_db($conexion, $bd) or die("error con la base de datos  " . $mysqli->connect_errno);
               if ($DataBase) {
                    $listar = mysqli_query($conexion, "SELECT tipo,contenido from img_perfil where id_usuario='$idpasado'");
                    while ($fila = mysqli_fetch_array($listar)) {
     ?>

                         <img class="imagen" width=300 src="data:<?php echo $fila['tipo']; ?>;base64,<?php echo  base64_encode($fila['contenido']); ?>">

     <?php
                    }
               } else {
                    echo "data Base not existe";
               }
          } else {
               echo "not conection...";
          }
          
     }
      else {
          echo "do not user";
     }
     ?>
</body>

</html>