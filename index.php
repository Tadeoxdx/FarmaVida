<?php 
session_start(); 
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmaVida S.A. | Salud Integral</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --verde-farma: #00a859; --verde-oscuro: #008f4c; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* Navbar Personalizado */
        .navbar { background-color: var(--verde-farma) !important; padding: 10px 0; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        
        /* CIRUGÍA: Estilo para el nuevo logo circular en el Navbar */
        .logo-img-circular { 
            height: 65px; 
            width: 65px; 
            object-fit: cover; 
            background: white; 
            border: 2px solid #fff; 
            border-radius: 50%; 
            padding: 2px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        
        /* Buscador */
        .search-container { max-width: 500px; width: 100%; }
        .search-input { border-radius: 50px; border: none; padding: 10px 25px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05); }

        /* Carrusel */
        .carousel { border-radius: 20px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .carousel-item img { height: 400px; object-fit: cover; }

        /* Tarjetas de Productos */
        .card-producto { 
            border: none; 
            border-radius: 20px; 
            transition: all 0.3s ease; 
            cursor: pointer; 
            background: white;
            height: 100%;
        }
        .card-producto:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        
        /* Redes Sociales Laterales */
        .social-sidebar { position: fixed; left: 0; top: 50%; transform: translateY(-50%); z-index: 1000; }
        .social-link { 
            display: flex; align-items: center; background: var(--verde-farma); color: white; 
            padding: 12px 18px; margin-bottom: 5px; border-radius: 0 30px 30px 0; 
            text-decoration: none; width: 55px; transition: 0.4s; overflow: hidden; 
            box-shadow: 2px 4px 10px rgba(0,0,0,0.1);
        }
        .social-link:hover { width: 160px; background: var(--verde-oscuro); color: white; }
        .social-link span { margin-left: 15px; opacity: 0; transition: 0.3s; font-weight: 500; white-space: nowrap; }
        .social-link:hover span { opacity: 1; }
    </style>
</head>
<body>

<!-- BARRA LATERAL -->
<div class="social-sidebar">
    <a href="#" target="_blank" class="social-link">
        <i class="bi bi-facebook"></i> <span>Facebook</span>
    </a>
    <a href="https://wa.me/59172175802?text=Hola%20FarmaVida,%20quisiera%20hacer%20una%20consulta" target="_blank" class="social-link">
        <i class="bi bi-whatsapp"></i> <span>WhatsApp</span>
    </a>
    <a href="https://www.instagram.com/farmacia_vid?igsh=MW55cnVtbHZjNGE5Yg==" target="_blank" class="social-link">
        <i class="bi bi-instagram"></i> <span>Instagram</span>
    </a>
    <a href="#" target="_blank" class="social-link">
        <i class="bi bi-tiktok"></i> <span>TikTok</span>
    </a>
</div>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <!-- LOGO ACTUALIZADO AQUÍ -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="img/logo_farma.jpg" class="logo-img-circular" alt="Logo FarmaVida" onerror="this.src='https://cdn-icons-png.flaticon.com/512/883/883360.png'">
            <div class="ms-3">
                <span class="fw-bold fs-4 d-block" style="line-height: 1;">FarmaVida S.A.</span>
                <small style="font-size: 0.75rem; opacity: 0.9;">Salud & Bienestar</small>
            </div>
        </a>

        <div class="search-container mx-auto d-none d-lg-block">
            <input type="text" id="input-busqueda" class="form-control search-input" 
                   placeholder="¿Qué medicina buscas hoy?" onkeyup="buscarMedicamento()">
        </div>

        <div class="d-flex align-items-center">
            <a href="carrito.php" class="btn btn-light rounded-circle position-relative me-3 shadow-sm">
                <i class="bi bi-cart3 text-success"></i>
                <?php 
                $conteoItems = 0;
                if(isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
                    foreach($_SESSION['carrito'] as $item) {
                        $conteoItems += $item['cantidad'];
                    }
                }
                ?>
                <span id="contador-carrito" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                      style="display: <?php echo ($conteoItems > 0) ? 'block' : 'none'; ?>;">
                    <?php echo $conteoItems; ?>
                </span>
            </a>

            <?php if(isset($_SESSION['usuario'])): ?>
                <div class="text-white me-3 text-end d-none d-sm-block" style="line-height: 1.1;">
                    <small>Hola, <b><?php echo $_SESSION['usuario']; ?></b></small><br>
                    <small style="font-size: 0.7rem;">Cliente Preferencial</small>
                </div>
                <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Salir</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-light btn-sm rounded-pill px-4 fw-bold text-success shadow-sm">Ingresar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/banner_1.jpg" class="d-block w-100" alt="Promoción 1" onerror="this.src='https://placehold.co/1200x400?text=Promociones+FarmaVida'">
            </div>
            <div class="carousel-item">
                <img src="img/banner_2.jpg" class="d-block w-100" alt="Promoción 2" onerror="this.src='https://placehold.co/1200x400?text=Cuidado+de+Salud'">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="d-flex align-items-center mb-4">
        <div style="width: 6px; height: 35px; background: var(--verde-farma); border-radius: 10px; margin-right: 15px;"></div>
        <h2 class="fw-bold m-0 text-dark">Nuestros Productos</h2>
    </div>

    <div id="contenedor-productos" class="row g-4">
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-success" role="status"></div>
            <p class="mt-2 text-muted">Cargando productos de la farmacia...</p>
        </div>
    </div>
</div>

<footer class="bg-white border-top py-4 mt-5">
    <div class="container text-center text-muted">
        <p class="mb-0">FarmaVida S.A. &copy; 2026 - Santa Cruz de la Sierra, Bolivia.</p>
        <small>Sistema de gestión de farmacias v1.2</small>
    </div>
</footer>

<script>
    const usuarioLogueado = <?php echo json_encode(isset($_SESSION['usuario'])); ?>;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</body>
</html>