<?php
include 'db.php';

// Consultamos los productos de la tabla
$sql = "SELECT * FROM productos";
$resultado = mysqli_query($conexion, $sql);

$productos = [];

if ($resultado) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $productos[] = $fila;
    }
}

// IMPORTANTE: Enviamos los datos en formato JSON para que script.js los entienda
header('Content-Type: application/json');
echo json_encode($productos);
?>