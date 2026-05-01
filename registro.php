<?php
include 'db.php'; // Asegúrate de que db.php esté en la misma carpeta
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Escapamos los datos para evitar errores con caracteres especiales
    $user = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $pass = mysqli_real_escape_string($conexion, $_POST['password']);
    $rol = 'cliente'; // Cambiado a 'cliente' para consistencia con tu sistema de roles

    // Verificamos si el usuario ya existe
    $checkUser = mysqli_query($conexion, "SELECT * FROM usuarios WHERE user = '$user'");
    
    if (mysqli_num_rows($checkUser) > 0) {
        $mensaje = "<div class='alert alert-warning small text-center p-2'>El nombre de usuario ya existe.</div>";
    } else {
        // Insertamos el nuevo usuario
        $sql = "INSERT INTO usuarios (user, pass, rol) VALUES ('$user', '$pass', '$rol')";
        
        if (mysqli_query($conexion, $sql)) {
            // Si tiene éxito, lo mandamos al login con un aviso
            header("Location: login.php?registro=exito");
            exit();
        } else {
            $mensaje = "<div class='alert alert-danger small p-2 text-center'>Error al registrar: " . mysqli_error($conexion) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - FarmaVida S.A.</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f0f2f5; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .register-card { width: 100%; max-width: 420px; padding: 2.5rem; border-radius: 25px; background: #ffffff; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border: none; }
        
        /* CIRUGÍA: Estilos del nuevo Logo Circular */
        .logo-container { text-align: center; margin-bottom: 1.5rem; }
        .logo-img { 
            width: 120px; 
            height: 120px; 
            object-fit: cover; 
            border-radius: 50%; 
            border: 4px solid #fff; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .btn-success { background-color: #00a859; border: none; border-radius: 12px; padding: 12px; transition: 0.3s; font-weight: bold; }
        .btn-success:hover { background-color: #008544; transform: translateY(-2px); shadow: 0 5px 15px rgba(0,168,89,0.3); }
        .form-control { border-radius: 10px; }
    </style>
</head>
<body>

    <div class="register-card">
        <!-- SECCIÓN DEL LOGO ACTUALIZADA -->
        <div class="logo-container">
            <img src="img/logo_farma.jpg" alt="Logo FarmaVida" class="logo-img" onerror="this.src='https://cdn-icons-png.flaticon.com/512/883/883360.png'">
        </div>

        <h4 class="text-center fw-bold mb-4">Crea tu cuenta</h4>

        <?php echo $mensaje; ?>

        <form method="POST" action="registro.php" autocomplete="off">
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Nombre de Usuario</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-success"></i></span>
                    <input type="text" name="usuario" class="form-control border-start-0 ps-0" placeholder="Ej: JuanPerez" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-success"></i></span>
                    <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Mínimo 6 caracteres" required>
                </div>
            </div>
            <button type="submit" class="btn btn-success w-100 mb-3 shadow-sm">
                Registrarme ahora
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="small text-muted mb-1">¿Ya tienes cuenta?</p>
            <a href="login.php" class="text-success fw-bold text-decoration-none">Inicia sesión aquí</a>
            <hr class="my-4 opacity-25">
            <a href="index.php" class="text-muted small text-decoration-none">← Volver a la tienda</a>
        </div>
    </div>

</body>
</html>