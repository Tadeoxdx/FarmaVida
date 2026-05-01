<?php
session_start();
include 'db.php'; 

// --- 1. LÓGICA PARA RECIBIR PRODUCTOS ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $cantidad = (int)$_POST['cantidad'];

    $query_prod = "SELECT nombre, precio, imagen_url FROM productos WHERE id = $id";
    $res_prod = mysqli_query($conexion, $query_prod);
    $datos_p = mysqli_fetch_assoc($res_prod);

    if ($datos_p) {
        if (!isset($_SESSION['carrito'])) { 
            $_SESSION['carrito'] = []; 
        }

        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad'] += $cantidad;
        } else {
            $_SESSION['carrito'][$id] = [
                'nombre' => $datos_p['nombre'],
                'precio' => $datos_p['precio'],
                'imagen_url' => $datos_p['imagen_url'],
                'cantidad' => $cantidad
            ];
        }
    }
    echo "ok";
    exit;
}

// --- 2. LÓGICA PARA ELIMINAR O VACIAR ---
if (isset($_GET['eliminar'])) {
    $id_del = $_GET['eliminar'];
    if (isset($_SESSION['carrito'][$id_del])) {
        unset($_SESSION['carrito'][$id_del]);
    }
    header("Location: carrito.php");
    exit;
}

if (isset($_GET['vaciar'])) {
    unset($_SESSION['carrito']);
    header("Location: carrito.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Carrito | FarmaVida S.A.</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --verde-farma: #00a859; --verde-oscuro: #008f4c; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .navbar { background-color: var(--verde-farma); }
        .card-carrito { border: none; border-radius: 15px; background: white; }
        .text-verde { color: var(--verde-farma); }
        .btn-confirmar { background-color: var(--verde-farma); border: none; border-radius: 50px; padding: 12px; font-weight: bold; transition: 0.3s; color: white; }
        .btn-confirmar:hover { background-color: var(--verde-oscuro); transform: scale(1.02); color: white; }
        .img-prod { width: 60px; height: 60px; object-fit: cover; border-radius: 10px; border: 1px solid #eee; }
        .modal-content { border-radius: 20px; border: none; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark shadow-sm mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold" href="index.php">FarmaVida S.A.</a>
            <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Volver a la tienda</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="fw-bold mb-4">Tu Carrito de Compras</h2>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="card card-carrito shadow-sm p-4 mb-4">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr class="text-muted small">
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th class="text-center">Cantidad</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_acumulado = 0;
                                if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])): 
                                    foreach ($_SESSION['carrito'] as $id_item => $item): 
                                        $subtotal_item = $item['precio'] * $item['cantidad'];
                                        $total_acumulado += $subtotal_item;
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo $item['imagen_url']; ?>" class="img-prod me-3" onerror="this.src='https://placehold.co/100x100?text=FarmaVida'">
                                            <span class="fw-bold"><?php echo $item['nombre']; ?></span>
                                        </div>
                                    </td>
                                    <td>Bs. <?php echo number_format($item['precio'], 2); ?></td>
                                    <td class="text-center"><?php echo $item['cantidad']; ?></td>
                                    <td class="fw-bold">Bs. <?php echo number_format($subtotal_item, 2); ?></td>
                                    <td>
                                        <a href="?eliminar=<?php echo $id_item; ?>" class="text-danger fs-5"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="bi bi-cart-x fs-1 text-muted"></i>
                                        <p class="text-muted mt-3">El carrito está vacío.</p>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-carrito shadow-sm p-4 text-center">
                    <h4 class="fw-bold mb-4">Resumen de Compra</h4>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted">Total a pagar:</span>
                        <span class="fw-bold text-verde fs-4">Bs. <?php echo number_format($total_acumulado, 2); ?></span>
                    </div>
                    
                    <button class="btn btn-confirmar w-100 shadow-sm" onclick="abrirModalPago()">
                        🚀 Confirmar Pedido
                    </button>

                    <div class="mt-3">
                        <a href="?vaciar=1" class="text-danger small text-decoration-none" onclick="return confirm('¿Vaciar todo el carrito?')">Vaciar Carrito</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE PAGO QR -->
    <div class="modal fade" id="modalQR" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Pago Seguro por QR</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-5">
                    <p class="text-muted">Escanea para pagar <strong>Bs. <?php echo number_format($total_acumulado, 2); ?></strong></p>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=FarmaVida_Pago_<?php echo $total_acumulado; ?>" class="img-fluid mb-4 shadow-sm" style="border-radius: 15px;">
                    <div class="d-grid gap-2 px-4">
                        <button type="button" class="btn btn-success rounded-pill fw-bold py-2" onclick="procesarVenta()">
                            <i class="bi bi-check-circle"></i> YA REALICÉ EL PAGO
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Inicializar el modal de Bootstrap
    let modalPago;

    document.addEventListener('DOMContentLoaded', function() {
        modalPago = new bootstrap.Modal(document.getElementById('modalQR'));
    });

    function abrirModalPago() {
        <?php if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])): ?>
            alert("Tu carrito está vacío.");
            return;
        <?php endif; ?>
        modalPago.show();
    }

    function procesarVenta() {
        modalPago.hide();
        
        fetch('finalizar_pedido.php')
        .then(res => res.text())
        .then(data => {
            if(data.trim() === "Exito") {
                alert("¡Pago verificado! El stock ha sido actualizado correctamente.");
                window.location.href = "index.php"; 
            } else {
                alert("Error al procesar: " + data);
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Hubo un fallo en la conexión con el servidor.");
        });
    }
    </script>
</body>
</html>