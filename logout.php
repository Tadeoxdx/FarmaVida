<?php
session_start();
session_destroy(); // Borra la información de la sesión
header("Location: index.php"); // Te manda de vuelta a la tienda
exit();
?>