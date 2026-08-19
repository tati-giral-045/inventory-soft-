
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redes Sociales - Institución Educativa ignaccio Botero Vallejo</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f2f4f7;
            color: #000000;
        }

        header {
            background-color: #000000;
            color: white;
            text-align: center;
            padding: 30px;
        }

        header img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        header h1 {
            font-size: 30px;
        }

        header p {
            margin-top: 8px;
            font-size: 16px;
        }

        .contenedor {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
        }

        .presentacion {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .presentacion h2 {
            color: #04080c;
            margin-bottom: 10px;
        }

        .redes {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .red {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .red h3 {
            margin-bottom: 10px;
            color: #080c11;
        }

        .red p {
            margin-bottom: 15px;
            color: #666;
        }

        .boton {
            display: inline-block;
            text-decoration: none;
            background-color: #000000;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .boton:hover {
            background-color: #000000;
        }

        .contacto {
            background-color: white;
            margin-top: 30px;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .contacto h2 {
            color: #04080c;
            margin-bottom: 15px;
        }

        footer {
            background-color: #000000;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    <header>
        <!-- Cambia "logo.png" por el nombre de tu logo -->
        <img src="logo.png" alt="Logo de la institución">

        <h1>Institución Educativa ignacio botero vallejo</h1>
        <p>Conoce todas nuestras redes sociales </p>
    </header>

    <main class="contenedor">

        <section class="presentacion">
            <h2>¡MI COLEGIO ES TENDECIA¡</h2>
            <p>
                Mantente informado sobre nuestras actividades,
                eventos, noticias y proyectos institucionales.
            </p>
        </section>

        <section class="redes">

            <div class="red">
                <h3>Instagram</h3>
                <p>micolegioEs Tendencia</p>
                <a href="//https://www.instagram.com/" 
                   target="_blank" 
                   class="boton">
                    Visitar Instagram
                </a>
            </div>

            <div class="red">
                <h3>Facebook</h3>
                <p>micolegioEs tendencia
                <a href="https://www.facebook.com/" 
                   target="_blank" 
                   class="boton">
                    Visitar Facebook
                </a>
            </div>

            <div class="red">
                <h3>TikTok</h3>
                <p>micolegioEs tendencia</p>
                <a href="https://www.tiktok.com/@micolegioestendencia" 
                   target="_blank" 
                   class="boton">
                    Visitar TikTok
                </a>
            </div>

            <div class="red">
                <h3>YouTube</h3>
                <p>micolegioEs tendencia</p>
                <a href="https://www.youtube.com/@micolegioestendencia7102" 
                   target="_blank" 
                   class="boton">
                    Visitar YouTube
                </a>
            </div>

        </section>

        <section class="contacto">
            <h2>Información de contacto</h2>

            <p>📍 Dirección: Calle 00 #00-00</p>
            <p>📧 Correo: contacto@institucion.edu.co</p>
            <p>📞 Teléfono: 000 000 0000</p>
        </section>

    </main>

    <footer>
        <p>&copy; 2026 Institución Educativa. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
```
