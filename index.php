<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animals</title>
    <link rel="icon" href="uploads/logoA.jpg">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <header class="header">
        <div class="menu container">
            <div class="logo-title">
                <a href="#" class="logo">
                    <img src="uploads/logoA.jpg" alt="Logo">
                </a>
                <h1>PoliHuellas</h1>
            </div>
            <nav class="navbar">
                <ul>
                    <li><a href="#Inicio">Inicio</a></li>
                    <li><a href="Adopcion.php">Adopción</a></li>
                    <li><a href="adoptar.php">Adoptar</a></li>
                    <!-- <li><a href="#Nosotros">Nosotros</a></li> -->
                    <li><a href="#Contactanos">Contactanos</a></li>
                    <li>  <a href="login.php" class="icono-login">
        <img src="login.png" alt="Ícono de login" class="icono">
    </a></li>
                </ul>
            </nav>
        </div>

        <div class="header-content container">
            <div class="header-txt">
                <h1>PoliHuellas</h1>
                <p>El sitio ideal para encontrar un amigo de compañía y disfrutar bellos momentos con él.</p>
                <a href="Adopcion.php" class="btn-1">Regístrate</a>
            </div>
            <div class="header-img">
                <img src="uploads/cat.jpg" alt="Imagen de un gato">  
            </div>
        </div>
    </header>

    <main>
        <section id="Adoptar" class="adop">
            <h2 class="adop">¿Quieres adoptar una mascota?</h2>
            <div class="contenedor">
                <div class="contenedor-galeria">
                    <div class="card">
                        <img src="uploads/tipsdog.jpg" alt="Imagen de un perro">
                        <li><a href="perros/perro.php"><h3>Perros</h3></a></li>
                    </div>
                    <div class="card">
                        <img src="uploads/tipcats.jpg" alt="Imagen de un gato">
                        <li><a href="Gatos/gatos.php"><h3>Gatos</h3></a></li>
                    </div>
                    <div class="card">
                        <img src="uploads/tipsbirds.jpg" alt="Imagen de un ave">
                        <li><a href="Aves/aves.php"><h3>Aves</h3></a></li>
                    </div>
                </div>
            </div>
        </section>

        <section class="adopt" id="Adoptar">
            <h2>¿Por qué adoptar es importante?</h2>
            <p>Un animal doméstico puede ser adoptado de un albergue o de un hogar de paso y, en ambos casos, al adoptar,
            estamos salvando la vida de la mascota abandonada y de un nuevo animal doméstico en estado de calle.</p>
            <img src="uploads/adopt.jpg" alt="Imagen de adopción">
        </section>

       

        <footer class="footer">
        <div class="footer-content container">
            <p>&copy; 2024 PoliHuellas. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>
