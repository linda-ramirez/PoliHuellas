<?php
include('conexion.php');

// Obtener el tipo de animal desde la solicitud GET
$tipo_animal = $_GET['tipo_animal'];

// Consulta para obtener las razas del tipo de animal seleccionado
$query_razas = "SELECT * FROM raza WHERE ID_tipo_ani = $tipo_animal";
$result_razas = $conn->query($query_razas);

// Crear un arreglo para las razas
$razas = [];
while ($row = $result_razas->fetch_assoc()) {
    $razas[] = $row;
}

// Devolver las razas en formato JSON
echo json_encode($razas);
?>
