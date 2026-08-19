<?php
// Incluimos el archivo de la conexión
include "conexion.php";

//declaramos las variables
$nombre = $_POST['nombre'];
$ubicacion = $_POST['ubicacion'];
$descripcion = $_POST['descripcion'];
$imagen= addslashes(file_get_contents($_FILES['imagen']['tmp_name']));

// creamos la ruta para el ingreso de los datos
$insertar_laboratorio = "INSERT INTO laboratorios (nombre, ubicacion, descripcion, imagen)
 VALUES ('$nombre', '$ubicacion', '$descripcion', '$imagen')";

//verficamos que la ruta este correctamente
$verificacion_datos = mysqli_query($con, $insertar_laboratorio);

// verificamos que los datos se inserten correctamente
if ($verificacion_datos) {
    echo "<script> alert('Estimado usuario, sus datos fueron registrados exitosamente.'); 
    window.location='admin.php';</script>";
} else {
    echo "<script> alert('No, se registraron los datos, intentalo de nuevo');SSS
     window.location='form_reg.php';</script>";
}
