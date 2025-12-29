
     <?php
     session_start();
     $idpasado = $_SESSION['id']; //aqui se esta recibiendo del proceso iniciar sesion el id de la peresona, con el cual se esta buscando el id en el inicio de sesion se esta definiendo los variables 
     include ("conexion.php");
     echo $idpasado;
     $conexion = mysqli_connect($host, $user, $pw) or die("error" . $mysqli->connect_errno);
     if (isset($idpasado)) 
     {
          $conexion = mysqli_connect($host, $user, $pw) or die("error" . $mysqli->connect_errno);
          if ($conexion) 
          {
               $DataBase = mysqli_select_db($conexion, $bd) or die("error con la base de datos  " . $mysqli->connect_errno);
               if ($DataBase) 
               {
                   
                    $listar = mysqli_query($conexion, "SELECT tipo, contenido from img_perfil where id_usuario='$idpasado'");
                    while ($fila = mysqli_fetch_array($listar)): 
                    
     ?>
  <img class="imagen" width=300 src="data:<?php echo $fila['tipo']; ?>;base64,<?php echo  base64_encode($fila['contenido']); ?>">
   <?php  endwhile; }}}?>