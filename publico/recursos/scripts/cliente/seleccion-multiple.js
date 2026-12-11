// Inicio de seleccionar elementos
const secciones = document.querySelectorAll(".seccion-multiple");
const atajos = document.querySelectorAll(".atajo");
const cuadroSeleccion = document.getElementById("cuadroSeleccion");
const seleccionNombre = document.getElementById("seleccionNombre");
const resumenGrupos = document.getElementById("resumenGrupos");
const resumenDireccion = document.getElementById("resumenDireccion");
const resumenFecha = document.getElementById("resumenFecha");
const avisoFaltan = document.getElementById("avisoFaltan");
const botonContinuar = document.getElementById("botonContinuar");
// Fin de seleccionar elementos
// Inicio de pagina siguiente
// AQUI pones la pagina a la que va cuando ya eligio los problemas
const paginaSiguiente = "index.php?r=cliente.descripcion";
// Fin de pagina siguiente
// Inicio de armar el pedido
// Junta las tarjetas marcadas de cada seccion: [{ categoria, icono, problemas: [...] }]
function armarPedido() {
    return Array.from(secciones).map(function (seccion) {
        return {
            categoria: seccion.dataset.categoria,
            icono: seccion.dataset.icono,
            problemas: Array.from(seccion.querySelectorAll(".tarjeta-problema.seleccionada")).map(function (tarjeta) {
                return { nombre: tarjeta.dataset.nombre, icono: tarjeta.dataset.icono };
            })
        };
    });
}
// Fin de armar el pedido
// Inicio de actualizar pantalla
// Cuenta lo elegido, llena el resumen y activa el boton cuando todo esta completo
function actualizar() {
    const pedido = armarPedido();
    const conProblemas = pedido.filter(function (grupo) { return grupo.problemas.length > 0; });
    const faltantes = pedido.filter(function (grupo) { return grupo.problemas.length === 0; });
    const total = Pedido.todosLosProblemas(pedido).length;
    // contador de cada seccion y de cada atajo
    secciones.forEach(function (seccion, posicion) {
        const cantidad = pedido[posicion].problemas.length;
        seccion.querySelector(".contador-seccion strong").textContent = cantidad;
        seccion.querySelector(".boton-quitar-todo").hidden = cantidad === 0;
        seccion.classList.toggle("completa", cantidad > 0);
        const atajo = atajos[posicion];
        atajo.querySelector(".atajo-cuenta").textContent = cantidad;
        atajo.classList.toggle("completa", cantidad > 0);
    });
    // cuadro de arriba
    cuadroSeleccion.classList.toggle("lleno", total > 0);
    seleccionNombre.textContent = total === 0 ? "Aún no has elegido" : Pedido.textoCantidad(conProblemas);
    // resumen de la derecha
    if (conProblemas.length === 0) {
        resumenGrupos.innerHTML = '<p class="resumen-vacio">Marca al menos un problema en cada problemática.</p>';
    } else {
        const lista = document.createElement("div");
        lista.className = "lista-pedido";
        Pedido.dibujarLista(lista, conProblemas);
        resumenGrupos.innerHTML = "";
        resumenGrupos.appendChild(lista);
    }
    // aviso de lo que falta
    avisoFaltan.textContent = faltantes.length === 0 ? "" : "Falta elegir en: " + faltantes.map(function (grupo) { return grupo.categoria; }).join(", ");
    botonContinuar.disabled = faltantes.length > 0;
}
// Fin de actualizar pantalla
// Inicio de marcar problemas
// Cada tarjeta se marca o se desmarca; se pueden elegir varias en cada seccion
document.querySelectorAll(".tarjeta-problema").forEach(function (tarjeta) {
    tarjeta.addEventListener("click", function () {
        const elegida = tarjeta.classList.toggle("seleccionada");
        tarjeta.setAttribute("aria-pressed", elegida ? "true" : "false");
        cuadroSeleccion.classList.remove("saltar");
        void cuadroSeleccion.offsetWidth; // reinicia la animacion
        cuadroSeleccion.classList.add("saltar");
        actualizar();
    });
});
// Quitar todos: desmarca las tarjetas de esa seccion
secciones.forEach(function (seccion) {
    seccion.querySelector(".boton-quitar-todo").addEventListener("click", function () {
        seccion.querySelectorAll(".tarjeta-problema.seleccionada").forEach(function (tarjeta) {
            tarjeta.classList.remove("seleccionada");
            tarjeta.setAttribute("aria-pressed", "false");
        });
        actualizar();
    });
});
// Fin de marcar problemas
// Inicio de atajos
// Baja suave hasta la seccion y marca el atajo de la seccion que se esta viendo
atajos.forEach(function (atajo) {
    atajo.addEventListener("click", function (evento) {
        evento.preventDefault();
        const seccion = document.getElementById("problematica-" + atajo.dataset.seccion);
        seccion.scrollIntoView({ behavior: "smooth", block: "start" });
    });
});
if ("IntersectionObserver" in window) {
    const observador = new IntersectionObserver(function (entradas) {
        entradas.forEach(function (entrada) {
            if (!entrada.isIntersecting) return;
            const posicion = Array.from(secciones).indexOf(entrada.target);
            atajos.forEach(function (atajo, numero) { atajo.classList.toggle("activo", numero === posicion); });
        });
    }, { rootMargin: "-30% 0px -60% 0px" });
    secciones.forEach(function (seccion) { observador.observe(seccion); });
}
// Fin de atajos
// Inicio de volver a marcar lo que ya habia elegido
// Si el cliente vuelve atras desde la descripcion, sus problemas siguen marcados
Pedido.leer().forEach(function (grupo) {
    const seccion = Array.from(secciones).find(function (s) { return s.dataset.categoria === grupo.categoria; });
    if (!seccion) return;
    grupo.problemas.forEach(function (problema) {
        seccion.querySelectorAll(".tarjeta-problema").forEach(function (tarjeta) {
            if (tarjeta.dataset.nombre === problema.nombre) {
                tarjeta.classList.add("seleccionada");
                tarjeta.setAttribute("aria-pressed", "true");
            }
        });
    });
});
// Fin de volver a marcar lo que ya habia elegido
// Inicio de continuar
// Guarda el pedido completo y manda los datos principales en el link
botonContinuar.addEventListener("click", function () {
    const pedido = armarPedido();
    if (pedido.some(function (grupo) { return grupo.problemas.length === 0; })) return;
    Pedido.guardar(pedido);
    const primerProblema = pedido[0].problemas[0];
    const datos = new URLSearchParams({
        categoria: Pedido.textoCategorias(pedido),
        problema: Pedido.todosLosProblemas(pedido).map(function (p) { return p.nombre; }).join(", "),
        icono: primerProblema.icono,
        iconoCategoria: pedido[0].icono
    });
    window.location.href = paginaSiguiente + "&" + datos.toString();
});
// Fin de continuar
// Inicio de fecha y direccion
resumenFecha.textContent = new Date().toLocaleDateString("es-CO", { day: "numeric", month: "short", year: "numeric" });
fetch("index.php?r=api.sesion&rol=1")
    .then(function (respuesta) { return respuesta.json(); })
    .then(function (r) {
        if (!r.ok) {
            window.location.href = "index.php?r=ingreso";
            return;
        }
        if (r.direccion) resumenDireccion.textContent = r.direccion + ", Bogotá";
    })
    .catch(function () {});
// Fin de fecha y direccion
actualizar();
