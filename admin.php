<?php
session_start();
include 'db.php'; 

/**
 * CIRUGÍA DE SEGURIDAD
 * Verifica que el usuario tenga una sesión activa y que su rol sea 'admin'.
 * Si no es admin, lo expulsa a la página principal.
 */
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

/**
 * CONSULTA DE INVENTARIO
 * Consultar todos los productos para la tabla, ordenados por los más recientes.
 */
$query = "SELECT * FROM productos ORDER BY id DESC";
$resultado = mysqli_query($conexion, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Inventario | FarmaVida Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --verde: #00a859; --oscuro: #1a1a1a; }
        body { background-color: #f8faf9; font-family: 'Segoe UI', sans-serif; }
        .navbar-admin { background-color: var(--oscuro); color: white; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .btn-verde { background-color: var(--verde); color: white; border-radius: 50px; font-weight: bold; transition: 0.3s; }
        .btn-verde:hover { background-color: #008f4c; color: white; transform: scale(1.02); }
        .img-tabla { width: 50px; height: 50px; object-fit: contain; border-radius: 5px; }
        .nav-admin-link { color: white; text-decoration: none; padding: 8px 15px; border-radius: 8px; transition: 0.3s; }
        .nav-admin-link:hover { background: rgba(255,255,255,0.1); }
        .badge-alert { font-size: 0.75rem; vertical-align: middle; }
    </style>
</head>
<body>

<!-- BARRA DE NAVEGACIÓN SUPERIOR -->
<nav class="navbar navbar-admin py-3 mb-4 shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <h4 class="mb-0 fw-bold me-4"><i class="bi bi-patch-check-fill text-success"></i> FarmaVida Admin</h4>
            <div class="d-none d-md-flex gap-2">
                <a href="admin_dashboard.php" class="nav-admin-link"><i class="bi bi-graph-up-arrow text-success"></i> Reportes y Ventas</a>
                <a href="gestion_usuarios.php" class="nav-admin-link"><i class="bi bi-people"></i> Usuarios</a>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white-50 small d-none d-sm-inline text-capitalize">Admin: <?php echo $_SESSION['nombre'] ?? 'Usuario'; ?></span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Cerrar Sesión</a>
        </div>
    </div>
</nav>

<div class="container">
    
    <!-- ACCESO RÁPIDO AL DASHBOARD -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-custom bg-white p-3 d-flex flex-row justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1">Panel de Inventario</h5>
                    <p class="text-muted small mb-0">Registre nuevos productos o modifique las existencias actuales.</p>
                </div>
                <a href="admin_dashboard.php" class="btn btn-dark rounded-pill btn-sm px-4">
                    <i class="bi bi-speedometer2"></i> Ir al Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- FORMULARIO DE CARGA DE PRODUCTOS -->
    <div class="card card-custom p-4 mb-5">
        <h6 class="fw-bold mb-3 text-uppercase small text-muted">Añadir Nuevo Medicamento</h6>
        <form action="guardar_producto.php" method="POST">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="small fw-bold">Nombre del Medicamento</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Paracetamol 500mg" required>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold">Precio (Bs.)</label>
                    <input type="number" name="precio" step="0.01" class="form-control" placeholder="0.00" required>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold">Stock Inicial</label>
                    <input type="number" name="stock" class="form-control" placeholder="10" required>
                </div>
                <div class="col-md-4">
                    <label class="small fw-bold">Categoría</label>
                    <select name="categoria" class="form-select" required>
                        <option value="" disabled selected>Seleccione...</option>
                        <option value="Analgésicos">Analgésicos</option>
                        <option value="Antibióticos">Antibióticos</option>
                        <option value="Vitaminas">Vitaminas</option>
                        <option value="Cuidado de la Piel">Cuidado de la Piel</option>
                        <option value="Infantil">Infantil</option>
                        <option value="Higiene">Higiene</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <label class="small fw-bold">URL de la Imagen</label>
                    <input type="text" name="imagen_url" class="form-control" placeholder="https://ejemplo.com/imagen.jpg" required>
                </div>
                <div class="col-md-12">
                    <label class="small fw-bold">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2" placeholder="Indicaciones breves..." required></textarea>
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-verde px-5 py-2 w-100 shadow-sm text-uppercase">
                        <i class="bi bi-save"></i> Registrar en Inventario
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- LISTA DE PRODUCTOS (TABLA) -->
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-list-stars text-success"></i> Stock Actual</h5>
    </div>

    <div class="card card-custom p-0 overflow-hidden shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-dark text-white">
                    <tr>
                        <th class="ps-4">Imagen</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Stock</th>
                        <th>Precio</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="ps-4">
                            <img src="<?php echo $row['imagen_url']; ?>" class="img-tabla shadow-sm border" onerror="this.src='https://placehold.co/100x100?text=FarmaVida'">
                        </td>
                        <td>
                            <div class="fw-bold"><?php echo $row['nombre']; ?></div>
                            <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                <?php echo $row['descripcion']; ?>
                            </small>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?php echo $row['categoria']; ?></span></td>
                        <td>
                            <!-- Alerta visual de stock crítico -->
                            <?php if($row['stock'] < 10): ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle badge-alert">
                                    <i class="bi bi-exclamation-circle"></i> <?php echo $row['stock']; ?> uds
                                </span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle badge-alert">
                                    <?php echo $row['stock']; ?> uds
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold text-dark">Bs. <?php echo number_format($row['precio'], 2); ?></td>
                        <td class="text-center">
                            <a href="eliminar_producto.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm border-0" onclick="return confirm('¿Está seguro de eliminar este producto?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="text-center py-4 text-muted small">
    FarmaVida S.A. &copy; 2026 - Control Interno Administrativo
</footer>

</body>
</html>