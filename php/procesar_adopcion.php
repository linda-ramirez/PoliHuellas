<?php
// Incluir archivo de conexión a la base de datos
include('conexion.php');

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar si el campo ID_raza está presente en el formulario
    if (isset($_POST['ID_raza']) && !empty($_POST['ID_raza'])) {
        $ID_raza = $_POST['ID_raza'];
    } else {
        // Si no se selecciona raza, mostrar un error
        echo "Por favor, selecciona una raza para el animal.";
        exit(); // Detener la ejecución del script
    }

    // Obtener otros valores del formulario
    $nombre_adopc = $_POST['nombre_adopc'];
    $apellido_adopc = $_POST['apellido_adopc'];
    $tipo_ident = $_POST['tipo_ident'];
    $numero_identificacion_adopc = $_POST['numero_identificacion_adopc'];
    $telefono_adopc = $_POST['telefono_adopc'];
    $correo_adopc = $_POST['correo_adopc'];
    $fecha_nacimiento_adopc = $_POST['fecha_nacimiento_adopc'];
    $nombre_ani = $_POST['nombre_ani'];
    $edad = $_POST['edad'];
    $descripcion_animal = $_POST['descripcion_animal'];

    $ID_tipo_ani = isset($_POST['ID_tipo_ani']) ? intval($_POST['ID_tipo_ani']) : null;

    if (!$ID_tipo_ani) {
        echo "Por favor, selecciona un tipo de animal.";
        exit(); // Detener ejecución si no se seleccionó un tipo
    }

    // Obtener la fecha y hora actual para la fecha de registro
    $fecha_registro = date('Y-m-d H:i:s');

    // Verificar si la fecha de nacimiento está presente
    if (empty($fecha_nacimiento_adopc)) {
        echo "La fecha de nacimiento es obligatoria.";
        exit(); // Detener la ejecución si falta la fecha
    }

    // Verificar si se subió una imagen
    if (isset($_FILES['img_animal']) && $_FILES['img_animal']['error'] == 0) {
        // Definir la ruta de destino
        $upload_dir = "../uploads/"; // Asegúrate de que la carpeta 'uploads' esté en la raíz del proyecto
        $img_animal = $_FILES['img_animal']['name'];
        $img_animal_tmp = $_FILES['img_animal']['tmp_name'];
        $img_animal_dir = $upload_dir . basename($img_animal); // Ruta completa al archivo
        
        // Verificar si la carpeta 'uploads' existe
        if (!is_dir($upload_dir)) {
            // Si no existe, intentamos crearla
            mkdir($upload_dir, 0777, true); // Crea la carpeta con permisos 0777
        }
        
        // Intentar mover el archivo cargado
        if (move_uploaded_file($img_animal_tmp, $img_animal_dir)) {
            // El archivo se movió correctamente
            echo "El archivo se ha subido correctamente.";
        } else {
            echo "Error al subir el archivo. Verifica los permisos de la carpeta.";
            exit(); // Detener la ejecución si hay un error
        }
    } else {
        echo "No se ha seleccionado ningún archivo para subir o hubo un error en el archivo.";
        exit(); // Detener la ejecución si no se selecciona un archivo
    }

    // Insertar la información en la base de datos (si la imagen se sube correctamente)
    $sql_adopcion = "INSERT INTO personas_adopcion (nombre_adopc, apellido_adopc, ID_tipo_ident, numero_identificacion_adopc, telefono_adopc, correo_adopc, fecha_nacimiento_adopc,  fecha_registro) 
                    VALUES ('$nombre_adopc', '$apellido_adopc', '$tipo_ident', '$numero_identificacion_adopc', '$telefono_adopc', '$correo_adopc', '$fecha_nacimiento_adopc', '$fecha_registro')";

    if ($conn->query($sql_adopcion) === TRUE) {
        // Insertar el animal en la base de datos
        $sql_animal = "INSERT INTO animales (nombre_ani, edad, ID_tipo_ani, ID_raza, descripcion_animal, quien_dio_adopcion, img_animal) 
                    VALUES ('$nombre_ani', '$edad', '$ID_tipo_ani', '$ID_raza', '$descripcion_animal', '$nombre_adopc', '$img_animal')";

        if ($conn->query($sql_animal) === TRUE) {
            echo "Adopción registrada con éxito.";
        } else {
            echo "Error al registrar el animal: " . $conn->error;
        }
    } else {
        echo "Error al registrar la persona en adopción: " . $conn->error;
    }
}
?>
