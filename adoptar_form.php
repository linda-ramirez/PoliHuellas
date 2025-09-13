<?php
// Conexión a la base de datos
include('php/conexion.php');

// Obtener el ID del animal desde la URL
$animal_id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Si no hay ID, redirigir al listado
if (!$animal_id) {
    header("Location: adoptar.php");
    exit();
}

// Consultar los datos del animal
$query = "SELECT a.nombre_ani, a.img_animal, a.edad, r.raza, a.descripcion_animal 
        FROM animales a 
        LEFT JOIN raza r ON a.ID_raza = r.ID_raza 
        WHERE a.ID_animales = $animal_id";
$result = $conn->query($query);

// Validar si el animal existe
if ($result->num_rows === 0) {
    echo "El animal no existe o no está disponible para adopción.";
    exit();
}

$animal = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Adopción</title>
    <link rel="stylesheet" href="css/adoptar_form.css">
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
                    <li><a href="#Contactanos">Contactanos</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <h1>Formulario de Adopción para <?php echo $animal['nombre_ani']; ?></h1>
    
    <div class="animal-info">
        <h2>Información del Animal</h2>
        <img src="uploads/<?php echo $animal['img_animal']; ?>" alt="<?php echo $animal['nombre_ani']; ?>">
        <p><strong>Nombre:</strong> <?php echo $animal['nombre_ani']; ?></p>
        <p><strong>Raza:</strong> <?php echo $animal['raza']; ?></p>
        <p><strong>Edad:</strong> <?php echo $animal['edad']; ?> años</p>
        <p><strong>Descripción:</strong> <?php echo $animal['descripcion_animal']; ?></p>
    </div>

    
</body>
</html>
