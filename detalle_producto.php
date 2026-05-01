<?php
session_start();
include 'db.php';

// 1. CAPTURAMOS EL ID Y BUSCAMOS EL PRODUCTO
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conexion, $_GET['id']);
    
    // IMPORTANTE: Seleccionamos todos los campos (*), incluyendo descripcion y stock
    $query = "SELECT * FROM productos WHERE id = '$id'";
    $resultado = mysqli_query($conexion, $query);
    $producto = mysqli_fetch_assoc($resultado);

    // Si el producto no existe, volvemos al index
    if (!$producto) {
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $producto['nombre']; ?> | FarmaVida</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --verde: #00a859; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .btn-volver { color: white; text-decoration: none; font-weight: bold; }
        .card-detalle { border: none; border-radius: 20px; background: white; }
        .img-principal { max-height: 400px; object-fit: contain; }
        .badge-categoria { background-color: #e8f5e9; color: var(--verde); font-weight: bold; padding: 8px 15px; border-radius: 50px; }
        .btn-añadir { background-color: var(--verde); border: none; border-radius: 50px; padding: 12px 30px; font-weight: bold; transition: 0.3s; }
        .btn-añadir:hover { background-color: #008f4c; transform: scale(1.05); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-success mb-5 shadow-sm">
    <div class="container">
        <a href="index.php" class="btn-volver"><i class="bi bi-arrow-left"></i> VOLVER</a>
        <a href="carrito.php" class="text-white fs-4"><i class="bi bi-cart3"></i></a>
    </div>
</nav>

<div class="container">
    <div class="card card-detalle shadow-sm p-4 p-md-5">
        <div class="row align-items-center">
            
            <!-- Imagen del Producto -->
            <div class="col-md-6 text-center mb-4 mb-md-0">
                <img src="<?php echo $producto['imagen_url']; ?>" class="img-fluid img-principal" onerror="this.src='https://placehold.co/400x400?text=FarmaVida'">
            </div>

            <!-- Información del Producto -->
            <div class="col-md-6">
                <span class="badge-categoria text-uppercase small mb-3 d-inline-block">
                    <?php echo $producto['categoria']; ?>
                </span>
                
                <h1 class="fw-bold mb-3"><?php echo $producto['nombre']; ?></h1>

                <!-- CIRUGÍA AQUÍ: DESCRIPCIÓN DINÁMICA -->
                <p class="text-muted mb-4 fs-5">
                    <?php 
                    if (!empty($producto['descripcion'])) {
                        // htmlspecialchars protege de errores y nl2br respeta los saltos de línea
                        echo nl2br(htmlspecialchars($producto['descripcion'])); 
                    } else {
                        echo "Calidad garantizada de FarmaVida S.A. Disponible para entrega inmediata en todas nuestras sucursales.";
                    }
                    ?>
                </p>

                <h2 class="text-success fw-bold mb-4">Bs. <?php echo number_format($producto['precio'], 2); ?></h2>

                <!-- INDICADOR DE STOCK -->
                <p class="small mb-3">
                    <i class="bi bi-box-seam"></i> Stock disponible: 
                    <span class="fw-bold <?php echo ($producto['stock'] > 0) ? 'text-success' : 'text-danger'; ?>">
                        <?php echo ($producto['stock'] > 0) ? $producto['stock'] . ' unidades' : 'Agotado'; ?>
                    </span>
                </p>

                <div class="d-flex gap-3 align-items-center">
                    <div style="width: 100px;">
                        <label class="small fw-bold">Cantidad</label>
                        <input type="number" id="cantidad" class="form-control rounded-pill text-center" value="1" min="1" max="<?php echo $producto['stock']; ?>">
                    </div>
                    
                    <button class="btn btn-success btn-añadir w-100 mt-4" onclick="agregarAlCarrito(<?php echo $producto['id']; ?>)" <?php echo ($producto['stock'] <= 0) ? 'disabled' : ''; ?>>
                        <i class="bi bi-cart-plus"></i> <?php echo ($producto['stock'] > 0) ? 'AÑADIR AL CARRITO' : 'SIN STOCK'; ?>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function agregarAlCarrito(id) {
    const cant = document.getElementById('cantidad').value;
    const datos = new FormData();
    datos.append('id', id);
    datos.append('cantidad', cant);

    fetch('carrito.php', {
        method: 'POST',
        body: datos
    })
    .then(res => res.text())
    .then(data => {
        if (data.includes('ok')) {
            alert("¡Producto añadido al carrito!");
            window.location.href = 'carrito.php';
        }
    });
}
</script>

</body>
</html>