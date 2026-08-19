<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <!-- Link de boostraop-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
        crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="card mb-3" style="max-width: 540px;">
            <div class="row g-0">
                <div class="col-md-4"><br><br><br><br><br>
                    <img src="../assets/img/user.jpg" class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">Formulario de registro</h5>
                        <form action="insert_reg.php" method="POST">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Documento</label>
                                <input type="number" name="documento" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Nombres Completos</label>
                                <input type="text" name="nombre_completo" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Usuario</label>
                                <input type="text" name="user" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Contraseña</label>
                                <input type="password" name="contra" class="form-control" id="exampleInputPassword1">
                            </div>
                            <select type="text" name="rol" class="form-select" aria-label="Default select example">
                                <option selected>Seleccione un rol</option>
                                <option value="admin">Administrador</option>
                                <option value="Cliente">Cliente</option>
                                <option value="Usuario">Usuario</option>
                            </select><br>
                            <button type="submit" class="btn btn-primary">Registrarse</button>
                            <a href="ini_ses.php">Si ya tienes cuenta, ingresa aquí.</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--Link de javascript-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>