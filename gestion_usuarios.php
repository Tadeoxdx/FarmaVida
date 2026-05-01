<?php
session_start();
include 'db.php';

// 1. PROCESAR CAMBIO DE ROL
if (isset($_GET['cambiar_rol']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $rol_actual = $_GET['cambiar_rol'];
    $nuevo_rol = ($rol_actual == 'admin') ? 'cliente' : 'admin';
    
    $update = "UPDATE usuarios SET rol = '$nuevo_rol' WHERE id = $id";
    mysqli_query($conexion, $update);
    header("Location: gestion_usuarios.php");
    exit;
}

// 2. CONSULTAR USUARIOS
$query = "SELECT * FROM usuarios ORDER BY rol ASC";
$res = mysqli_query($conexion, $query);

if (!$res) {
    die("Error en la consulta: " . mysqli_error($conexion));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios | FarmaVida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8faf9; font-family: 'Segoe UI', sans-serif; }
        .card-users { border: none; border-radius: 15px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark py-3 mb-4">
    <div class="container">
        <a href="admin.php" class="btn btn-outline-light btn-sm rounded-pill">
            <i class="bi bi-arrow-left"></i> Volver al Panel
        </a>
        <h5 class="text-white mb-0">Control de Personal y Clientes</h5>
    </div>
</nav>

<div class="container">
    <div class="card card-users shadow-sm p-4 bg-white">
        <h5 class="fw-bold mb-4 text-success"><i class="bi bi-people-fill"></i> Usuarios Registrados</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = mysqli_fetch_array($res)): ?>
                    <tr>
                        <!-- u[1] es Nombre, u[2] es Email, u[3] es Rol -->
                        <td><i class="bi bi-person-circle me-2 text-secondary"></i> <?php echo $u[1]; ?></td>
                        <td><?php echo $u[2]; ?></td>
                        <td>
                            <span class="badge rounded-pill <?php echo ($u[3] == 'admin') ? 'bg-dark text-success border border-success' : 'bg-light text-dark border'; ?>">
                                <?php echo strtoupper($u[3] ?? 'cliente'); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="?cambiar_rol=<?php echo $u[3]; ?>&id=<?php echo $u[0]; ?>" 
                               class="btn btn-sm <?php echo ($u[3] == 'admin') ? 'btn-outline-secondary' : 'btn-outline-success'; ?> rounded-pill px-3">
                               Hacer <?php echo ($u[3] == 'admin') ? 'Cliente' : 'Admin'; ?>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>