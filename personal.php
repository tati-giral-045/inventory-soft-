<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title>Personal del Colegio</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#eaf2ff;
    padding:30px;
}

h1{
    text-align:center;
    color:#003366;
}

.contenedor{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:20px;
}

.caja{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

.caja h2{
    color:#0056b3;
    text-align:center;
}

.caja p{
    font-size:16px;
    color:#333;
}


</style>

</head>


<body>

<h1>Personal del Colegio</h1>


<div class="contenedor">


    <div class="caja">
        <h2>Director</h2>

        <p>
        Nombre: Carlos Martínez<br>
        Área: Dirección General<br>
        Teléfono: 300 000 0000<br>
        Estado: Activo
        </p>
    </div>


    <div class="caja">
        <h2>Docente Matemáticas</h2>

        <p>
        Nombre: Laura Gómez<br>
        Área: Matemáticas<br>
        Aula asignada: 10-A<br>
        Estado: Activo
        </p>
    </div>


    <div class="caja">
        <h2>Docente Ciencias</h2>

        <p>
        Nombre: Andrés Rodríguez<br>
        Área: Ciencias Naturales<br>
        Aula asignada: 8-B<br>
        Estado: Activo
        </p>
    </div>


    <div class="caja">
        <h2>Coordinador</h2>

        <p>
        Nombre: María López<br>
        Área: Coordinación Académica<br>
        Horario: Jornada mañana
        </p>
    </div>


    <div class="caja">
        <h2>Secretaría</h2>

        <p>
        Nombre: Ana Pérez<br>
        Área: Administración<br>
        Atención: Lunes a viernes
        </p>
    </div>


</div>


</body>

</html>