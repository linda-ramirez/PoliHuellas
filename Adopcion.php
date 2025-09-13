<?php
// Incluir archivo de conexión a la base de datos
include('php/conexion.php');

// Obtener los tipos de identificación
$query_ident = "SELECT * FROM tipo_ident";
$result_ident = $conn->query($query_ident);

// Obtener los tipos de animales
$query_tipo_animal = "SELECT * FROM tipo_animal";
$result_tipo_animal = $conn->query($query_tipo_animal);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Animals - Adopciones</title>
    <link rel="icon" href="uploads/logoA.jpg">
    <link rel="stylesheet" href="css/adopcion.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="menu container">
            <div class="logo-title">
                <a href="#" class="logo">
                    <img src="uploads/logoA.jpg" alt="Logo de PoliHuellas">
                </a>
                <h1>PoliHuellas</h1>
            </div>
            <nav class="navbar">
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="Adopcion.php">Adopción</a></li>
                    <li><a href="adoptar.php">Adoptar</a></li>
                    <li><a href="index.php">Contáctanos</a></li>
                    
                </ul>
            </nav>
        </div>
    </header>

    <!-- Formulario de Adopción -->
    <main class="container">
        <form action="php/procesar_adopcion.php" method="post" enctype="multipart/form-data" class="adopcion-form">
            <h2>Datos de la Persona que Da en Adopción</h2>
            <label for="nombre_adopc">Nombre:</label>
            <input type="text" id="nombre_adopc" name="nombre_adopc" required>

            <label for="apellido_adopc">Apellido:</label>
            <input type="text" id="apellido_adopc" name="apellido_adopc" required>

            <label for="tipo_ident">Tipo de Identificación:</label>
            <select id="tipo_ident" name="tipo_ident" required>
                <?php while ($row = $result_ident->fetch_assoc()): ?>
                    <option value="<?php echo $row['ID_tipo_ident']; ?>"><?php echo $row['tipo_identificacion']; ?></option>
                <?php endwhile; ?>
            </select>

            <label for="numero_identificacion_adopc">Número de Identificación:</label>
            <input type="text" id="numero_identificacion_adopc" name="numero_identificacion_adopc" required>

            <label for="fecha_nacimiento_adopc">Fecha de Nacimiento:</label>
            <input type="date" id="fecha_nacimiento_adopc" name="fecha_nacimiento_adopc" required>

            <label for="telefono_adopc">Teléfono:</label>
            <input type="text" id="telefono_adopc" name="telefono_adopc" required>

            <label for="correo_adopc">Correo Electrónico:</label>
            <input type="email" id="correo_adopc" name="correo_adopc" required>

            <h2>Datos del Animal en Adopción</h2>
            <label for="nombre_ani">Nombre del Animal:</label>
            <input type="text" id="nombre_ani" name="nombre_ani" required>

            <label for="tipo_animal">Tipo de Animal:</label>
            <select id="tipo_animal" name="ID_tipo_ani" required>
                <option value="" disabled selected>Seleccionar animal</option>
                <?php while ($row = $result_tipo_animal->fetch_assoc()): ?>
                <option value="<?php echo $row['ID_tipo_ani']; ?>"><?php echo $row['tipo_animal']; ?></option>
                <?php endwhile; ?>
            </select><br>

           <!-- Dependiendo del tipo de animal, mostramos las razas -->
           <div id="razas_div"></div>
 

            <label for="edad">Edad del Animal:</label>
            <input type="number" id="edad" name="edad" required>

            <label for="descripcion_animal">Descripción del Animal:</label>
            <textarea id="descripcion_animal" name="descripcion_animal" rows="4" required></textarea>

            <label for="img_animal">Imagen del Animal:</label>
            <input type="file" id="img_animal" name="img_animal" required>

            <button type="submit" class="submit-btn">Registrar Adopción</button>
        </form>
    </main>

    <script src="js/scripts.js"></script>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content container">
            <p>&copy; 2024 PoliHuellas. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>
