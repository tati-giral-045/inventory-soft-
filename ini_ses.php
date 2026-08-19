<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg, #341ba3, #010813);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card{
            max-width: 850px;
            width: 100%;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,.2);
        }

        .lado-imagen{
            background: #2a12b4;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .lado-imagen img{
            width: 180px;
        }

        .lado-formulario{
            padding: 40px;
            background: white;
        }

        .titulo{
            font-weight: bold;
            color: #240f70;
        }

        .btn-primary{
            border-radius: 30px;
            padding: 10px;
        }

        a{
            text-decoration: none;
        }

        a:hover{
            text-decoration: underline;
        }
    </style>

</head>

<body>

    <div class="card login-card">

        <div class="row g-0">

            <!-- Imagen -->
            <div class="col-md-5 lado-imagen">

                <img src="../assets/inicio de sesion.webp" alt="Usuario" class="img-fluid">

            </div>

            <!-- Formulario -->
            <div class="col-md-7 lado-formulario">

                <h2 class="text-center titulo mb-4">
                    Iniciar Sesión
                </h2>

                <p class="text-center text-muted mb-4">
                    Bienvenido. Ingresa tus credenciales para continuar.
                </p>

                <form action="validation.php" method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Usuario
                        </label>

                        <input
                            type="text"
                            name="user"
                            class="form-control"
                            placeholder="Ingrese su usuario"
                            required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            name="contra"
                            class="form-control"
                            placeholder="Ingrese su contraseña"
                            required>

                    </div>

                    <div class="d-grid">

                        <button type="submit" class="btn btn-primary">
                            Iniciar Sesión
                        </button>

                    </div>

                </form>

                <div class="text-center mt-4">

                    <a href="registro.php">
                        ¿No tienes cuenta? Regístrate aquí
                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>