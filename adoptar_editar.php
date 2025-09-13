<?php
// Conexión a la base de datos
include('php/conexion.php');

// Verificar si se envió el ID del animal
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Obtener los datos del animal
    $query_animal = "SELECT * FROM animales WHERE ID_animales = $id";
    $result_animal = $conn->query($query_animal);
    $animal = $result_animal->fetch_assoc();

    // Si el animal no existe, redirigir a la página principal
    if (!$animal) {
        header("Location: adoptar.php");
        exit();
    }

    // Obtener los tipos de animales y razas
    $query_tipo_animal = "SELECT * FROM tipo_animal";
    $result_tipo_animal = $conn->query($query_tipo_animal);

    $query_razas = "SELECT * FROM raza";
    $result_razas = $conn->query($query_razas);
} else {
    header("Location: adoptar.php");
    exit();
}

// Guardar cambios en la base de datos
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre_ani = $_POST['nombre_ani'];
    $edad = intval($_POST['edad']);
    $id_tipo_ani = intval($_POST['tipo_animal']);
    $id_raza = intval($_POST['raza']);
    $descripcion = $_POST['descripcion_animal'];
    $disponible = isset($_POST['disponible']) ? 1 : 0;

    $query_update = "
        UPDATE animales SET 
        nombre_ani = '$nombre_ani',
        edad = $edad,
        ID_tipo_ani = $id_tipo_ani,
        ID_raza = $id_raza,
        descripcion_animal = '$descripcion',
        disponible = $disponible
        WHERE ID_animales = $id
    ";

    if ($conn->query($query_update)) {
        header("Location: adoptar.php?success=1");
        exit();
    } else {
        $error = "Error al actualizar el animal.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Animal</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/editar.css">

</head>
<body>
    <header class="header">
        <h1>Editar Información del Animal</h1>
    </header>

    <div class="edit-form">
        <form method="post">
            <label for="nombre_ani">Nombre del animal:</label>
            <input type="text" name="nombre_ani" id="nombre_ani" value="<?php echo $animal['nombre_ani']; ?>" required>

            <label for="edad">Edad:</label>
            <input type="number" name="edad" id="edad" value="<?php echo $animal['edad']; ?>" required>

            <label for="tipo_animal">Tipo de animal:</label>
            <select name="tipo_animal" id="tipo_animal">
                <?php while ($row = $result_tipo_animal->fetch_assoc()): ?>
                    <option value="<?php echo $row['ID_tipo_ani']; ?>" <?php echo ($row['ID_tipo_ani'] == $animal['ID_tipo_ani']) ? 'selected' : ''; ?>>
                        <?php echo $row['tipo_animal']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="raza">Raza:</label>
            <select name="raza" id="raza">
                <?php while ($row = $result_razas->fetch_assoc()): ?>
                    <option value="<?php echo $row['ID_raza']; ?>" <?php echo ($row['ID_raza'] == $animal['ID_raza']) ? 'selected' : ''; ?>>
                        <?php echo $row['raza']; ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label for="descripcion_animal">Descripción:</label>
            <textarea name="descripcion_animal" id="descripcion_animal"><?php echo $animal['descripcion_animal']; ?></textarea>

            <label>
                <input type="checkbox" name="disponible" <?php echo ($animal['disponible'] == 1) ? 'checked' : ''; ?>>
                ¿Disponible para adopción?
            </label>

            <button type="submit">Guardar cambios</button>
            <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
        </form>
    </div>
</body>
</html>
