/**
 * FarmaVida S.A. - Lógica Sincronizada con PHP, Stock y Pagos
 */

let todosLosProductos = []; 

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('contenedor-productos')) {
        cargarProductosTienda();
    }
});

// 1. CARGA DESDE LA BASE DE DATOS (Incluye Stock ahora)
async function cargarProductosTienda() {
    const contenedor = document.getElementById('contenedor-productos');
    try {
        const respuesta = await fetch('obtener_productos.php');
        if (!respuesta.ok) throw new Error("Error en la respuesta del servidor");
        
        todosLosProductos = await respuesta.json();
        renderizarProductos(todosLosProductos);
    } catch (e) {
        console.error("Error al cargar productos:", e);
        if (contenedor) {
            contenedor.innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="bi bi-exceder-circle text-danger fs-1"></i>
                    <p class="text-muted mt-3">No se pudieron cargar los productos. <br> 
                    Verifica la conexión con MariaDB o el archivo obtener_productos.php.</p>
                </div>`;
        }
    }
}

// 2. RENDERIZACIÓN (Actualizado para mostrar si hay stock o no)
function renderizarProductos(lista) {
    const contenedor = document.getElementById('contenedor-productos');
    if (!contenedor) return;
    contenedor.innerHTML = '';
    
    if (lista.length === 0) {
        contenedor.innerHTML = '<p class="text-center w-100 py-5">No se encontraron resultados que coincidan con tu búsqueda.</p>';
        return;
    }

    lista.forEach(prod => {
        // Validamos si tiene stock para deshabilitar el botón visualmente
        const sinStock = parseInt(prod.stock) <= 0;
        
        contenedor.innerHTML += `
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 card-producto shadow-sm" onclick="location.href='detalle_producto.php?id=${prod.id}'" style="cursor:pointer; border-radius:15px; border:none;">
                    <img src="${prod.imagen_url}" class="card-img-top p-4" style="height: 200px; object-fit: contain;" onerror="this.src='https://placehold.co/400x400?text=FarmaVida'">
                    <div class="card-body text-center">
                        <small class="text-success fw-bold text-uppercase" style="font-size: 0.7rem;">${prod.categoria}</small>
                        <h6 class="fw-bold my-2 text-dark">${prod.nombre}</h6>
                        <p class="fw-bold text-success fs-5 mb-1">Bs. ${parseFloat(prod.precio).toFixed(2)}</p>
                        
                        <p class="small mb-2 ${sinStock ? 'text-danger' : 'text-muted'}">
                            ${sinStock ? 'Agotado' : 'Stock: ' + prod.stock + ' uds'}
                        </p>

                        <button class="btn ${sinStock ? 'btn-secondary' : 'btn-success'} w-100 rounded-pill shadow-sm" 
                                onclick="event.stopPropagation(); ${sinStock ? '' : `agregarAlCarritoPHP(${prod.id}, 1)`}"
                                ${sinStock ? 'disabled' : ''}>
                            <i class="bi ${sinStock ? 'bi-x-circle' : 'bi-cart-plus'}"></i> 
                            ${sinStock ? 'Sin Stock' : 'Agregar'}
                        </button>
                    </div>
                </div>
            </div>`;
    });
}

// 3. LÓGICA DE AGREGAR (Actualiza el contador del Navbar)
function agregarAlCarritoPHP(id, cantidad) {
    // Verificación de login (asegúrate de que esta variable venga del PHP)
    if (typeof usuarioLogueado !== 'undefined' && !usuarioLogueado) {
        alert("Por favor inicia sesión para comprar en FarmaVida.");
        window.location.href = "login.php";
        return;
    }

    const datos = new FormData();
    datos.append('id', id);
    datos.append('cantidad', cantidad);

    fetch('carrito.php', {
        method: 'POST',
        body: datos
    })
    .then(res => res.text())
    .then(data => {
        const contador = document.getElementById('contador-carrito');
        if (contador) {
            let cantidadActual = parseInt(contador.innerText) || 0;
            contador.innerText = cantidadActual + parseInt(cantidad);
            contador.style.display = "block";
            
            // Animación sencilla para el contador
            contador.classList.add('animate__animated', 'animate__bounceIn');
            setTimeout(() => contador.classList.remove('animate__bounceIn'), 1000);

            alert("¡Medicamento añadido con éxito!"); 
        }
    })
    .catch(error => {
        console.error("Error al agregar:", error);
        alert("No se pudo agregar el producto. Intenta de nuevo.");
    });
}

// 4. BUSCADOR EN TIEMPO REAL
function buscarMedicamento() {
    const input = document.getElementById('input-busqueda');
    if (!input) return;
    
    const query = input.value.toLowerCase();
    const resultados = todosLosProductos.filter(p => 
        p.nombre.toLowerCase().includes(query) || 
        p.categoria.toLowerCase().includes(query)
    );
    renderizarProductos(resultados);
}