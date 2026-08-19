<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I.E IGNACIO BOTERO VALLEJO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <h1 style="text-align: center;">I.E.I.B.V</h1>
    <p style="text-align: center;">Inventario Institucional</p>

    </style>
</head>

              
    </ul>
         
</nav>
<style>
body {
  margin: 0;
  font-family: Arial;
}
nav {
  display: flex;
  align-items: center;
  background-color: #222;
  height: 70px;
  padding: 0 20px;
}
/* LOGO */
.logo {
  color: white;
  font-size: 22px;
  font-weight: bold;
}

/* MENÚ CENTRADO */
.menu {
  flex: 1;
  display: flex;
  justify-content: center;
}

.menu a {
  color: white;
  text-decoration: none;
  padding: 0 20px;
  font-size: 18px;
}

.menu a:hover {
  color: #00bcd4;
}


</style>
</head>
<body>

<nav>
  <div class="logo"><img src="../../../assets/img/LOGO.jpg alt="logo"></div>

<style>
.logo img {
  width: 80px;
  height: 60px;
}

</style>


  <div class="menu">  
     
    <!-- Button trigger modal -->
<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Laboratorios</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ingresar laboratorios</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="insert_laboratorio.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Nombre Laboratorio</label>
                                <input type="text" name="nombre" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Ubicacion Del Laboratorio</label>
                                <input type="text" name="ubicacion" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Descripción Del laboratorio</label>
                                <input type="text" name="descripcion" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Imgen Del Laboratorio</label>
                                <input type="file" name="imagen" class="form-control" id="exampleInputPassword1">
                            </div>
                           
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-primary">Guardar Laboratorio</button>
        <input type="submit" value="guardar">
         </form>
      </div>
    </div>
  </div>
</div>
<!-- Button trigger modal -->
<button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#exampleModal1">
  Aulas De Informatica</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ingresar Aula De Informatica</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="insert_reg.php" method="POST">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Nombre Del Aula De Informatica</label>
                                <input type="text" name="nombre" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Ubicacion Del Aula De Informatica</label>
                                <input type="text" name="ubicacion" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Descripción Del Aula De Informatica</label>
                                <input type="text" name="descripcion" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Imgen Del Aula De Informatica</label>
                                <input type="FILE" name="imagen" class="form-control" id="exampleInputPassword1">
                            </div>
                            </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary">Guardar Laboratorio</button>
      </div>
    </div>
  </div>
</div>

<!-- Button trigger modal -->
<button type="button" class="btn btn-warning"" data-bs-toggle="modal" data-bs-target="#exampleModal2">
  Aulas De Clase</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ingresar Aula De Clase</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="insert_reg.php" method="POST">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Nombre Del Aula De Clase</label>
                                <input type="text" name="nombre" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Ubicacion Del Aula De Clase</label>
                                <input type="text" name="ubicacion" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Descripción Del Aula De Clase</label>
                                <input type="text" name="descripcion" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Imgen Del Aula De Clase</label>
                                <input type="FILE" name="imagen" class="form-control" id="exampleInputPassword1">
                            </div>
                            </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary">Guardar Laboratorio</button>
      </div>
    </div>
  </div>
</div>

<!-- Button trigger modal -->
<button type="button" class="btn btn-danger"" data-bs-toggle="modal" data-bs-target="#exampleModal3">
Oficinas Administrativas</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ingresar Oficina Administrativa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="insert_reg.php" method="POST">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Nombre de la Oficina Administrativa</label>
                                <input type="text" name="nombre" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Ubicacion De La Oficina Administrativa</label>
                                <input type="text" name="ubicacion" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Descripción De La Oficina Administrativa</label>
                                <input type="text" name="descripcion" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Imgen De La Oficina Administrativa</label>
                                <input type="FILE" name="imagen" class="form-control" id="exampleInputPassword1">
                            </div>
                            </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary">Guardar Oficina Administrativa</button>
      </div>
    </div>
  </div>
</div>

 
</nav><br>
  
        </div>
        
        
        <p style="text-align: center;">Laboratorios</p><br><br>


 


</div>

 
<style>

  body {
    margin: 0;
     height: 100vh;
    font-family: Arial;
    background-image: url("../assets/img/fondo.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

</style>

 <style>
    .titulo {
      text-align: center;
      font-size: 50px;
      margin-top: 20%;
    }

  </style>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</html>
