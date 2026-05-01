<?php
// Configuración de la base de datos
$host = "localhost";    // El servidor de XAMPP
$user = "root";         // Usuario por defecto de XAMPP
$pass = "";             // Contraseña por defecto (vacía)
$db   = "farmacia_db";  // Nombre de tu base de datos

// Crear la conexión
$conexion = mysqli_connect($host, $user, $pass, $db);

// Verificar la conexión
if (!$conexion) {
    die("❌ Error de conexión: " . mysqli_connect_error());
}

// Configurar caracteres especiales (para que se vean bien los acentos y la Ñ)
mysqli_set_charset($conexion, "utf8");

// Si llegamos aquí, la conexión es exitosa
?>