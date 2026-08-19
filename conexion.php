<?php
// declaramos las variables
$host = "localhost";
$user = "root";
$password = "";
$name_bd = "inventorysoft";
// creo la ruta para laconexion a la bd

$con = mysqli_connect($host, $user, $password, $name_bd);

// valido que la conexion sea correcta
if ($con) {
   // echo "La conexión a la bd es correcta";
} else {
   // echo "incorrecto";
}
