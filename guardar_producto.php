<?php
// Incluimos la conexión a la base de datos
include 'db.php';

// Verificamos que los datos hayan llegado por el método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Capturamos los datos enviados desde el formulario de admin.php
    // Implementamos los nuevos campos: 'stock' y 'descripcion'
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $precio = mysqli_real_escape_string($conexion, $_POST['precio']);
    $stock = mysqli_real_escape_string($conexion, $_POST['stock']);
    $categoria = mysqli_real_escape_string($conexion, $_POST['categoria']);
    $imagen_url = mysqli_real_escape_string($conexion, $_POST['imagen_url']);
    $descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);

    // Validamos que los campos obligatorios no estén vacíos
    // Ahora el stock también es importante para el control de inventario
    if (empty($nombre) || empty($precio) || empty($descripcion)) {
        echo "Error: El nombre, el precio y la descripción son obligatorios.";
        exit();
    }

    // Preparamos la consulta SQL para insertar el medicamento incluyendo los nuevos campos
    // El orden de las columnas debe coincidir con el orden de los VALUES
    $sql = "INSERT INTO productos (nombre, precio, stock, categoria, imagen_url, descripcion) 
            VALUES ('$nombre', '$precio', '$stock', '$categoria', '$imagen_url', '$descripcion')";

    // Ejecutamos la consulta
    if (mysqli_query($conexion, $sql)) {
        // Redirigimos de vuelta al panel administrativo con un mensaje de éxito
        header("Location: admin.php?status=success");
    } else {
        // En caso de error, mostramos el detalle técnico
        echo "Error en la base de datos: " . mysqli_error($conexion);
    }

} else {
    echo "Acceso no autorizado.";
}

// Cerramos la conexión
mysqli_close($conexion);
?>