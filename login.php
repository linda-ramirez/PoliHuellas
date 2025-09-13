<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animals</title>
    <link rel="icon" href="uploads/logoA.jpg">
    <link rel="stylesheet" href="css/login.css">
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
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="Adopcion.php">Adopción</a></li>
                    <li><a href="adoptar.php">Adoptar</a></li>
                    <!-- <li><a href="#Nosotros">Nosotros</a></li> -->
                    <li><a href="#Contactanos">Contactanos</a></li>
                    <li></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="login-container">
        <h1>Iniciar Sesión</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="username">Usuario:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" name="login">Ingresar</button>
        </form>
        <?php
        // Verificar si se envió el formulario
        if (isset($_POST['login'])) {
            // Capturar los datos del formulario
            $username = $_POST['username'];
            $password = $_POST['password'];

            // Validación básica (acepta cualquier usuario y contraseña)
            if (!empty($username) && !empty($password)) {
                // Redirigir a la página de bienvenida
                header("Location: welcome.php");
                exit();
            } else {
                echo "<p class='error'>Por favor, complete todos los campos.</p>";
            }
        }
        ?>
    </div>
       

        <footer class="footer">
        <div class="footer-content container">
            <p>&copy; 2024 PoliHuellas. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>
