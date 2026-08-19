<?php
include 'conexion.php';
session_start();

if (!empty($_POST['user']) && !empty($_POST['contra'])) {

    $usuario = $_POST['user'];
    $contra = $_POST['contra'];

    $stmt = mysqli_prepare(
        $con,
        "SELECT * FROM regi_user WHERE user = ? LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "s", $usuario);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) == 1) {

        $pro = mysqli_fetch_assoc($resultado);

        // Comparación con contraseña guardada directamente
        if ($contra == $pro['contra']) {

            session_regenerate_id(true);

            $_SESSION['rol'] = $pro['rol'];
            $_SESSION['usuario'] = $pro['user'];

            if ($pro['rol'] == 'Administrador') {
                echo "<script>
                    alert('Bienvenido administrador');
                    window.location='admin.php';
                </script>";

            } elseif ($pro['rol'] == 'Docente') {
                echo "<script>
                    alert('Bienvenido Docente');
                    window.location='docente.php';
                </script>";

            } elseif ($pro['rol'] == 'Secretaria') {
                echo "<script>
                    alert('Bienvenida Secretaria');
                    window.location='secretaria.php';
                </script>";

            } else {
                echo "<script>
                    alert('Rol no válido');
                    window.location='index.php';
                </script>";
            }

        } else {
            echo "<script>
                alert('Contraseña incorrecta');
                window.location='index.php';
            </script>";
        }

    } else {
        echo "<script>
            alert('Usuario no encontrado');
            window.location='index.php';
        </script>";
    }

    mysqli_stmt_close($stmt);

} else {
    echo "<script>
        alert('Completa todos los campos');
        window.location='index.php';
    </script>";
}
?>