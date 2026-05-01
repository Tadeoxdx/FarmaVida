<?php
session_start();
$_SESSION['prueba'] = "La sesion funciona";
echo "Paso 1: Variable guardada. <a href='test_sesion_2.php'>Haz clic aqui para el Paso 2</a>";
?>