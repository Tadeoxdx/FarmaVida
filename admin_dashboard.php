<?php
session_start();
include 'db.php';

/**
 * CIRUGÍA DE SEGURIDAD (Punto 2)
 * Verifica que el usuario tenga una sesión activa y que su rol sea 'admin'.
 * Si no cumple, lo redirige al index para proteger los datos sensibles.
 */
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

/**
 * 📊 1. CÁLCULO DE ESTADÍSTICAS (Punto 4)
 */
// Suma de ingresos totales desde la tabla ventas
$res_ingresos = mysqli_query($conexion, "SELECT SUM(total) as neto FROM ventas");
$datos_ingresos = mysqli_fetch_assoc($res_ingresos);
$total_neto = $datos_ingresos['neto'] ?? 0;

// Contador de productos con stock crítico (menos de 10 unidades)
$res_bajo_stock = mysqli_query($conexion, "SELECT COUNT(*) as alertas FROM productos WHERE stock < 10");
$datos_alerta = mysqli_fetch_assoc($res_bajo_stock);

// Producto con menor existencia (Posiblemente el más demandado)
$res_estrella = mysqli_query($conexion, "SELECT nombre FROM productos ORDER BY stock ASC LIMIT 1");
$prod_estrella = mysqli_fetch_assoc($res_estrella);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrativo | FarmaVida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --verde: #00a859; --oscuro: #1a1a1a; }
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background-color: var(--oscuro); min-height: 100vh; color: white; position: sticky; top: 0; }
        .nav-link { color: #adb5bd; transition: 0.3s; padding: 12px; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(255,255,255,0.1); border-radius: 8px; }
        .card-stat { border: none; border-radius: 15px; background: white; transition: 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .icon-box { width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- BARRA LATERAL DE NAVEGACIÓN -->
        <div class="col-md-2 d-none d-md-block sidebar p-3 border-end border-secondary">
            <h4 class="fw-bold mb-4 text-center text-success mt-3">FarmaVida</h4>
            <hr class="text-secondary">
            <nav class="nav flex-column gap-2">
                <a class="nav-link active" href="admin_dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a class="nav-link" href="admin.php"><i class="bi bi-box-seam me-2"></i> Inventario</a>
                <a class="nav-link" href="gestion_usuarios.php"><i class="bi bi-people me-2"></i> Usuarios</a>
                <a class="nav-link text-danger mt-5" href="logout.php"><i class="bi bi-door-open me-2"></i> Salir</a>
            </nav>
        </div>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold text-dark">Resumen de Operaciones</h3>
                <div class="text-end">
                    <span class="badge bg-white text-dark shadow-sm p-2 border">Bolivia, <?php echo date('d/m/Y'); ?></span>
                </div>
            </div>

            <!-- TARJETAS DE ESTADÍSTICAS (Punto 4) -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card card-stat shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-success text-white me-3"><i class="bi bi-cash-stack"></i></div>
                            <div>
                                <p class="text-muted mb-0 small">Ingresos Totales</p>
                                <h4 class="fw-bold mb-0">Bs. <?php echo number_format($total_neto, 2); ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stat shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-danger text-white me-3"><i class="bi bi-exclamation-octagon"></i></div>
                            <div>
                                <p class="text-muted mb-0 small">Alertas de Stock</p>
                                <h4 class="fw-bold mb-0"><?php echo $datos_alerta['alertas']; ?> <small class="fs-6 fw-normal">bajos</small></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stat shadow-sm p-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-primary text-white me-3"><i class="bi bi-star"></i></div>
                            <div>
                                <p class="text-muted mb-0 small">Más Demandado</p>
                                <h5 class="fw-bold mb-0 text-truncate" style="max-width: 150px;"><?php echo $prod_estrella['nombre'] ?? 'N/A'; ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- HISTORIAL DE VENTAS (Punto 1 y 5) -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 15px; min-height: 400px;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Ventas Recientes</h5>
                            <i class="bi bi-cart-check text-success fs-4"></i>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr class="small text-muted">
                                        <th>FECHA</th>
                                        <th>PRODUCTOS</th>
                                        <th>TOTAL</th>
                                        <th>ESTADO</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Obtenemos las últimas 8 ventas
                                    $ventas = mysqli_query($conexion, "SELECT * FROM ventas ORDER BY fecha DESC LIMIT 8");
                                    if(mysqli_num_rows($ventas) > 0):
                                        while($v = mysqli_fetch_array($ventas)): ?>
                                        <tr>
                                            <td class="small text-muted"><?php echo date('d/m H:i', strtotime($v[1])); ?></td>
                                            <td class="small fw-bold text-truncate" style="max-width: 200px;"><?php echo $v[3]; ?></td>
                                            <td class="text-success fw-bold">Bs. <?php echo number_format($v[2], 2); ?></td>
                                            <td><span class="badge bg-success-subtle text-success border border-success-subtle px-3">Pagado</span></td>
                                        </tr>
                                    <?php endwhile; 
                                    else: ?>
                                        <tr><td colspan="4" class="text-center py-5 text-muted small">No hay ventas registradas aún.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ACCESO DE PERSONAL (Punto 2) -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 15px;">
                        <h5 class="fw-bold mb-4">Acceso de Personal</h5>
                        <?php 
                        $usuarios = mysqli_query($conexion, "SELECT * FROM usuarios");
                        if($usuarios):
                            while($u = mysqli_fetch_array($usuarios)): 
                            ?>
                            <div class="d-flex align-items-center mb-3 p-2 border-bottom">
                                <div class="icon-box bg-light text-dark me-3 shadow-sm border"><i class="bi bi-person-badge"></i></div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 fw-bold small text-capitalize"><?php echo $u[1]; ?></h6>
                                    <small class="badge <?php echo ($u[3] == 'admin') ? 'bg-dark text-success border border-success' : 'bg-light text-muted border'; ?>" style="font-size: 0.6rem;">
                                        <?php echo strtoupper($u[3] ?? 'cliente'); ?>
                                    </small>
                                </div>
                            </div>
                            <?php endwhile; 
                        endif; ?>
                        <div class="mt-3 text-center">
                            <a href="gestion_usuarios.php" class="btn btn-sm btn-outline-success w-100 rounded-pill">Gestionar Usuarios</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>