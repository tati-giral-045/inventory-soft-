<?php
// Incluimos el archivo de la conexión
include "conexion.php";

//declaramos las variables
$documento = $_POST['documento'];
$nombre_completo = $_POST['nombre_completo'];
$user = $_POST['user'];
$contra = $_POST['contra'];
$rol = $_POST['rol'];

// creamos la ruta para el ingreso de los datos
$insertar_datos = "INSERT INTO user_regi (documento, nombre_completo, user, contra, rol)
 VALUES ('$documento', '$nombre_completo', '$user', '$contra', '$rol')";

//verficamos que la ruta este correctamente
$verificacion_datos = mysqli_query($conectar, $insertar_datos);

// verificamos que los datos se inserten correctamente
if ($verificacion_datos) {
    echo "<script> alert('Estimado usuario, sus datos fueron registrados exitosamente.'); 
    window.location='form_reg.php';</script>";
} else {
    echo "<script> alert('No, se registraron los datos, intentalo de nuevo');
     window.location='form_reg.php';</script>";
}
