<?php
include 'db.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Consulta para eliminar por ID
    $sql = "DELETE FROM productos WHERE id = $id";

    if (mysqli_query($conexion, $sql)) {
        echo "Producto eliminado correctamente";
    } else {
        echo "Error al eliminar: " . mysqli_error($conexion);
    }
}
?>