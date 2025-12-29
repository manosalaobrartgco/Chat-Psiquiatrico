<?php
session_start();
session_destroy();
echo "Espera...Cerrando Session";
echo "<meta http-equiv=Refresh content=\"4; url=index.php\" />";
?>