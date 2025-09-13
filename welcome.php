<?php
// Conexión a la base de datos
include('php/conexion.php');

// Obtener los tipos de animales
$query_tipo_animal = "SELECT * FROM tipo_animal";
$result_tipo_animal = $conn->query($query_tipo_animal);

// Obtener todas las razas
$query_razas = "SELECT * FROM raza";
$result_razas = $conn->query($query_razas);

// Obtener los valores del filtro si están establecidos
$tipo_selected = isset($_GET['tipo']) ? intval($_GET['tipo']) : null;
$raza_selected = isset($_GET['raza']) ? intval($_GET['raza']) : null;

// Consulta para obtener los animales disponibles con los filtros
$query = "SELECT a.ID_animales, a.nombre_ani, a.img_animal, a.edad, r.raza, a.descripcion_animal 
        FROM animales a 
        LEFT JOIN raza r ON a.ID_raza = r.ID_raza 
        WHERE a.disponible = 1";

// Añadir filtros a la consulta si se selecciona tipo o raza
if ($tipo_selected) {
    $query .= " AND a.ID_tipo_ani = $tipo_selected";
}
if ($raza_selected) {
    $query .= " AND a.ID_raza = $raza_selected";
}

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animals</title>
    <link rel="icon" href="uploads/logoA.jpg">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/adoptar.css">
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

    <div class="adoption-container">
        <h1>Animales Disponibles para Adopción</h1>

        <!-- Filtros -->
        <div class="filters">
            <form method="get" action="adoptar.php">
                <select id="filter-tipo-animal" name="tipo">
                    <option value="">Seleccionar tipo de animal</option>
                    <?php while ($row = $result_tipo_animal->fetch_assoc()): ?>
                        <option value="<?php echo $row['ID_tipo_ani']; ?>" <?php echo ($row['ID_tipo_ani'] == $tipo_selected) ? 'selected' : ''; ?>>
                            <?php echo $row['tipo_animal']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <select id="filter-raza" name="raza">
                    <option value="">Seleccionar raza</option>
                    <?php while ($row = $result_razas->fetch_assoc()): ?>
                        <option value="<?php echo $row['ID_raza']; ?>" data-tipo="<?php echo $row['ID_tipo_ani']; ?>"
                        <?php echo ($row['ID_raza'] == $raza_selected) ? 'selected' : ''; ?>>
                            <?php echo $row['raza']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" class="adopt-button">Filtrar</button>
            </form>
        </div>

        <!-- Contenedor de animales -->
        <div class="animals-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="animal-card" onclick="toggleDescription('<?php echo $row['ID_animales']; ?>')">
                    <img src="uploads/<?php echo $row['img_animal']; ?>" alt="<?php echo $row['nombre_ani']; ?>">
                    <h2><?php echo $row['nombre_ani']; ?></h2>
                    <p>Raza: <?php echo $row['raza']; ?></p>
                    <p>Edad: <?php echo $row['edad']; ?> años</p>
                    <div class="animal-description" id="desc-<?php echo $row['ID_animales']; ?>" style="display: none;">
                        <p><?php echo $row['descripcion_animal']; ?></p>
                    </div>
                    <!-- Botón de adopción -->
                    <a href="adoptar_editar.php?id=<?php echo $row['ID_animales']; ?>" class="adopt-button">Editar</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content container">
            <p>&copy; 2024 PoliHuellas. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>