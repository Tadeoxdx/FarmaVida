<?php
session_start();
include 'db.php';

// Limpiamos cualquier salida previa para evitar errores en la respuesta
ob_clean(); 

if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    // Iniciamos la transacción para asegurar que no se descuente stock si falla el registro de venta
    mysqli_begin_transaction($conexion);

    try {
        $detalle_productos = ""; // Para guardar nombres y cantidades de la venta
        $total_venta = 0;        // Para calcular el monto total acumulado

        foreach ($_SESSION['carrito'] as $id => $item) {
            $cantidad = (int)$item['cantidad'];
            $precio = (float)$item['precio'];
            $subtotal = $precio * $cantidad;
            
            // 1. Verificamos stock disponible antes de cualquier operación
            $check_stock = mysqli_query($conexion, "SELECT stock FROM productos WHERE id = $id");
            $prod_data = mysqli_fetch_assoc($check_stock);

            if ($prod_data['stock'] < $cantidad) {
                throw new Exception("Stock insuficiente para: " . $item['nombre']);
            }

            // 2. Descontamos el stock de la tabla productos
            $sql_update = "UPDATE productos SET stock = stock - $cantidad WHERE id = $id";
            if (!mysqli_query($conexion, $sql_update)) {
                throw new Exception("Error al actualizar inventario del ID: $id");
            }

            // 3. Vamos armando el resumen para el historial y sumando el total
            $detalle_productos .= $item['nombre'] . " (x" . $cantidad . "), ";
            $total_venta += $subtotal;
        }

        // Limpiamos la última coma y espacio del detalle de productos
        $detalle_productos = rtrim($detalle_productos, ", ");

        // 4. INSERTAMOS LA VENTA EN EL HISTORIAL (Punto 1 y 5 del plan)
        $sql_venta = "INSERT INTO ventas (total, productos_detalle, estado) 
                      VALUES ('$total_venta', '$detalle_productos', 'Pagado')";
        
        if (!mysqli_query($conexion, $sql_venta)) {
            throw new Exception("Error al registrar el historial de venta");
        }

        // Si todo salió bien, confirmamos los cambios en la BD
        mysqli_commit($conexion);
        
        // Vaciamos el carrito de la sesión
        unset($_SESSION['carrito']); 
        echo "Exito";

    } catch (Exception $e) {
        // Si algo falla, se deshacen todos los cambios (ni stock restado, ni venta registrada)
        mysqli_rollback($conexion);
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Error: El carrito está vacío.";
}
exit;