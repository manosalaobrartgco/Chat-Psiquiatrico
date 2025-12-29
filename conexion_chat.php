<?php
//Conexion para el chat
$host="localhost";
$user="Gonzalo";
$pw="gocaocampero";
$bd="chat_psiquiatrico";

$conexion = new mysqli($host, $user, $pw, $bd);
function formatearFecha($fecha) {
     return date('g:i a',strtotime($fecha));
}
