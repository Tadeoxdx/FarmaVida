<?php
include 'db.php'; 
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $pass = mysqli_real_escape_string($conexion, $_POST['password']);

    // Consulta para validar las credenciales en la tabla 'usuarios'
    $sql = "SELECT * FROM usuarios WHERE user = '$user' AND pass = '$pass'";
    $resultado = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $datos = mysqli_fetch_assoc($resultado);
        $_SESSION['usuario'] = $datos['user'];
        $_SESSION['rol'] = $datos['rol'];

        // Redirección según el rol
        if ($datos['rol'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - FarmaVida S.A.</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f0f2f5; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-card { width: 100%; max-width: 400px; padding: 2.5rem; border: none; border-radius: 25px; background: #ffffff; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .btn-success { background-color: #00a859; border: none; border-radius: 12px; padding: 12px; transition: 0.3s; }
        .btn-success:hover { background-color: #008544; transform: translateY(-2px); }
        
        /* CIRUGÍA: Estilo para el nuevo Logo Circular */
        .logo-container { text-align: center; margin-bottom: 1.5rem; }
        .logo-img { 
            width: 130px; 
            height: 130px; 
            object-fit: cover; 
            border-radius: 50%; 
            border: 4px solid #fff; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- SECCIÓN DEL LOGO ACTUALIZADA -->
        <div class="logo-container">
            <img src="img/logo_farma.jpg" alt="Logo FarmaVida" class="logo-img" onerror="this.src='https://cdn-icons-png.flaticon.com/512/883/883360.png'">
        </div>
        
        <h4 class="text-center fw-bold mb-4">Bienvenido a FarmaVida</h4>

        <?php if($error != ""): ?>
            <div class="alert alert-danger small p-2 text-center" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php" autocomplete="off">
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Usuario</label>
                <input type="text" name="usuario" class="form-control form-control-lg fs-6" placeholder="Escribe tu usuario" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Contraseña</label>
                <input type="password" name="password" class="form-control form-control-lg fs-6" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-bold mb-3 shadow-sm">
                Entrar al Sistema
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="small text-muted mb-1">¿No tienes una cuenta?</p>
            <a href="registro.php" class="text-success fw-bold text-decoration-none">Crea una cuenta aquí</a>
            <hr class="my-4 opacity-25">
            <a href="index.php" class="text-muted small text-decoration-none hover-dark">← Volver a la tienda</a>
        </div>
    </div>

</body>
</html>