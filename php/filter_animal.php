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