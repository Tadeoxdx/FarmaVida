<?php
session_start();
echo "Paso 2: El valor de la sesion es: " . ($_SESSION['prueba'] ?? "VACIO - La sesion se rompio");
?>