// Inicio de categorias
// Cada categoria con su icono y su color (los mismos de la pagina de inicio)
const categorias = [
    { nombre: "Plomería", icono: "fa-faucet-drip", color: "color-azul" },
    { nombre: "Cerrajería", icono: "fa-lock", color: "color-verde" },
    { nombre: "Electricidad", icono: "fa-bolt", color: "color-amarillo" },
    { nombre: "Infraestructura", icono: "fa-trowel-bricks", color: "color-naranja" },
    { nombre: "Electrodomésticos", icono: "fa-jug-detergent", color: "color-rosa" },
    { nombre: "Tecnología", icono: "fa-laptop", color: "color-indigo" },
    { nombre: "Carpintería", icono: "fa-hammer", color: "color-cafe" },
    { nombre: "Servicio largo", icono: "fa-paint-roller", color: "color-morado" }
];
// Fin de categorias
// Inicio de historial de tecnicos
// Cada servicio que se hizo: quien fue, que soluciono, cuando y cuanto costo
// Estos son de ejemplo: los ven las personas de ejemplo de la base de datos (id 1 a 11)
const historialEjemplo = [
    { categoria: "Plomería", tecnico: "Carlos M.", foto: 11, calificacion: 4.9, problema: "Fuga de agua", fecha: "2026-10-16", precio: 50000 },
    { categoria: "Plomería", tecnico: "Carlos M.", foto: 11, calificacion: 4.9, problema: "Tubería tapada", fecha: "2026-10-02", precio: 80000 },
    { categoria: "Plomería", tecnico: "Luis G.", foto: 52, calificacion: 4.6, problema: "Problema con sanitario", fecha: "2026-08-21", precio: 65000 },
    { categoria: "Electricidad", tecnico: "Andrés R.", foto: 13, calificacion: 4.8, problema: "Enchufes que no funcionan", fecha: "2026-09-25", precio: 85000 },
    { categoria: "Electricidad", tecnico: "Andrés R.", foto: 13, calificacion: 4.8, problema: "Instalación de lámpara", fecha: "2026-10-16", precio: 35000 },
    { categoria: "Electricidad", tecnico: "Felipe C.", foto: 57, calificacion: 4.7, problema: "Luces parpadeantes", fecha: "2026-07-14", precio: 60000 },
    { categoria: "Cerrajería", tecnico: "Juan P.", foto: 14, calificacion: 4.7, problema: "Pérdida de llaves", fecha: "2026-06-03", precio: 45000 },
    { categoria: "Tecnología", tecnico: "David L.", foto: 15, calificacion: 4.8, problema: "Fallas en redes WiFi", fecha: "2026-10-02", precio: 70000 },
    { categoria: "Tecnología", tecnico: "David L.", foto: 15, calificacion: 4.8, problema: "Computador que no enciende", fecha: "2026-05-18", precio: 90000 },
    { categoria: "Electrodomésticos", tecnico: "Miguel A.", foto: 33, calificacion: 4.6, problema: "Nevera que no enfría", fecha: "2026-10-06", precio: 120000 },
    { categoria: "Carpintería", tecnico: "Andrés R.", foto: 13, calificacion: 4.8, problema: "Bisagras sueltas o rotas", fecha: "2026-10-10", precio: 60000 },
    { categoria: "Infraestructura", tecnico: "Jorge B.", foto: 60, calificacion: 4.5, problema: "Grietas en paredes o techos", fecha: "2026-04-09", precio: 150000 },
    { categoria: "Servicio largo", tecnico: "Juan P.", foto: 14, calificacion: 4.7, problema: "Pintura integral de vivienda", fecha: "2026-03-22", precio: 850000 }
];
// Fin de historial de tecnicos
// Inicio de historial real
// El servidor manda en window.QF_HISTORIAL los tecnicos que este cliente ha contratado.
// Personas de ejemplo (id 1 a 11): ven los reales + los de ejemplo. Personas nuevas: solo los reales.
const historial = Array.isArray(window.QF_HISTORIAL)
    ? window.QF_HISTORIAL.concat(window.QF_MOSTRAR_EJEMPLOS ? historialEjemplo : [])
    : historialEjemplo;
// si llega una categoria que no esta en la lista, se agrega con un icono general
historial.forEach(function (servicio) {
    if (!categorias.some(function (c) { return c.nombre === servicio.categoria; })) {
        categorias.push({ nombre: servicio.categoria, icono: "fa-screwdriver-wrench", color: "color-azul" });
    }
});
// Fin de historial real
// Inicio de ayudas
// 80000 -> $80.000
function formatoPrecio(valor) {
    return "$" + valor.toLocaleString("es-CO");
}
// "2026-10-16" -> "16 oct. 2026"
function fechaBonita(texto) {
    const partes = texto.split("-");
    const fecha = new Date(partes[0], partes[1] - 1, partes[2]);
    return fecha.toLocaleDateString("es-CO", { day: "numeric", month: "short", year: "numeric" });
}
// crea una etiqueta HTML con clase y texto
function crear(etiqueta, clase, texto) {
    const elemento = document.createElement(etiqueta);
    if (clase) elemento.className = clase;
    if (texto !== undefined) elemento.textContent = texto;
    return elemento;
}
// crea un icono de Font Awesome
function icono(clases) {
    return crear("i", clases);
}
// mensajito de abajo que se va solo
const avisoFlotante = document.getElementById("avisoFlotante");
let relojAviso = null;
function mostrarAviso(texto) {
    avisoFlotante.textContent = texto;
    avisoFlotante.classList.add("visible");
    clearTimeout(relojAviso);
    relojAviso = setTimeout(function () {
        avisoFlotante.classList.remove("visible");
    }, 2200);
}
// Fin de ayudas
// Inicio de favoritos
// Se guardan en el navegador para que no se pierdan al recargar
let favoritos = [];
try {
    favoritos = JSON.parse(localStorage.getItem("tecnicosFavoritos")) || [];
} catch (error) {
    favoritos = [];
}
function guardarFavoritos() {
    try {
        localStorage.setItem("tecnicosFavoritos", JSON.stringify(favoritos));
    } catch (error) {}
}
// Fin de favoritos
// Inicio de crear una tarjeta
function crearTarjeta(servicio, retraso) {
    const tarjeta = crear("article", "tarjeta-tecnico");
    tarjeta.style.animationDelay = retraso + "s";
    tarjeta.appendChild(crear("div", "tarjeta-franja"));
    // corazon de favorito
    const favorito = crear("button", "boton-favorito");
    favorito.setAttribute("aria-label", "Marcar como favorito");
    const esFavorito = favoritos.includes(servicio.tecnico);
    favorito.classList.toggle("marcado", esFavorito);
    favorito.appendChild(icono(esFavorito ? "fa-solid fa-heart" : "fa-regular fa-heart"));
    favorito.addEventListener("click", function () {
        if (favoritos.includes(servicio.tecnico)) {
            favoritos = favoritos.filter(function (nombre) { return nombre !== servicio.tecnico; });
            mostrarAviso(servicio.tecnico + " ya no está en favoritos");
        } else {
            favoritos.push(servicio.tecnico);
            mostrarAviso(" " + servicio.tecnico + " agregado a favoritos");
        }
        guardarFavoritos();
        dibujar(); // se actualizan todos los corazones de ese tecnico
    });
    tarjeta.appendChild(favorito);
    // foto, nombre y especialidad
    const foto = crear("img", "tarjeta-foto");
    foto.src = "https://i.pravatar.cc/150?img=" + servicio.foto;
    foto.alt = "Foto de " + servicio.tecnico;
    tarjeta.appendChild(foto);
    const nombre = crear("h3", "tarjeta-nombre", servicio.tecnico);
    nombre.appendChild(icono("fa-solid fa-circle-check"));
    tarjeta.appendChild(nombre);
    tarjeta.appendChild(crear("p", "tarjeta-especialidad", "Especialista en " + servicio.categoria.toLowerCase()));
    const calificacion = crear("p", "tarjeta-calificacion");
    calificacion.appendChild(icono("fa-solid fa-star"));
    calificacion.append(" " + servicio.calificacion + " ");
    calificacion.appendChild(crear("span", "", "· Verificado"));
    tarjeta.appendChild(calificacion);
    // problema que soluciono
    const problema = crear("div", "problema-solucionado");
    problema.appendChild(icono("fa-solid fa-circle-check"));
    const textos = crear("div");
    textos.appendChild(crear("span", "", "Problema solucionado"));
    textos.appendChild(crear("strong", "", servicio.problema));
    problema.appendChild(textos);
    tarjeta.appendChild(problema);
    // fecha y precio
    const datos = crear("div", "tarjeta-datos");
    const fecha = crear("span");
    fecha.appendChild(icono("fa-regular fa-calendar"));
    fecha.append(" " + fechaBonita(servicio.fecha));
    datos.appendChild(fecha);
    datos.appendChild(crear("strong", "", formatoPrecio(servicio.precio)));
    tarjeta.appendChild(datos);
    // volver a contratar: lleva al inicio
    const contratar = crear("a", "boton-contratar");
    contratar.href = "index.php?r=panel";
    contratar.appendChild(icono("fa-solid fa-rotate-right"));
    contratar.append(" Volver a contratar");
    tarjeta.appendChild(contratar);
    return tarjeta;
}
// Fin de crear una tarjeta
// Inicio de filtros por categoria
let categoriaElegida = "Todas";
const contenedorFiltros = document.getElementById("filtros");
function dibujarFiltros() {
    contenedorFiltros.innerHTML = "";
    // boton "Todas" + uno por cada categoria que tenga servicios
    const opciones = [{ nombre: "Todas", icono: "fa-border-all" }].concat(categorias.filter(function (c) {
        return historial.some(function (s) { return s.categoria === c.nombre; });
    }));
    opciones.forEach(function (opcion) {
        const cantidad = opcion.nombre === "Todas" ? historial.length : historial.filter(function (s) { return s.categoria === opcion.nombre; }).length;
        const boton = crear("button", "filtro");
        boton.classList.toggle("activo", opcion.nombre === categoriaElegida);
        boton.appendChild(icono("fa-solid " + opcion.icono));
        boton.append(" " + opcion.nombre + " ");
        boton.appendChild(crear("span", "cantidad", cantidad));
        boton.addEventListener("click", function () {
            categoriaElegida = opcion.nombre;
            dibujarFiltros();
            dibujar();
        });
        contenedorFiltros.appendChild(boton);
    });
}
// Fin de filtros por categoria
// Inicio de dibujar las secciones
// Una seccion por categoria, con las tarjetas de sus servicios (el mas reciente primero)
const contenedorSecciones = document.getElementById("secciones");
const campoBuscar = document.getElementById("campoBuscar");
function dibujar() {
    contenedorSecciones.innerHTML = "";
    const texto = campoBuscar.value.toLowerCase().trim();
    let hayAlguna = false;
    categorias.forEach(function (categoria) {
        if (categoriaElegida !== "Todas" && categoriaElegida !== categoria.nombre) return;
        const servicios = historial.filter(function (s) {
            const coincide = (s.tecnico + " " + s.problema).toLowerCase().includes(texto);
            return s.categoria === categoria.nombre && coincide;
        }).sort(function (a, b) { return b.fecha.localeCompare(a.fecha); });
        if (servicios.length === 0) return;
        hayAlguna = true;
        // encabezado de la seccion
        const seccion = crear("section", "seccion");
        const encabezado = crear("div", "seccion-encabezado");
        const iconoSeccion = crear("span", "seccion-icono " + categoria.color);
        iconoSeccion.appendChild(icono("fa-solid " + categoria.icono));
        const titulos = crear("div");
        titulos.appendChild(crear("h2", "", categoria.nombre));
        titulos.appendChild(crear("span", "", servicios.length + (servicios.length === 1 ? " servicio" : " servicios")));
        encabezado.appendChild(iconoSeccion);
        encabezado.appendChild(titulos);
        seccion.appendChild(encabezado);
        // tarjetas
        const cuadricula = crear("div", "cuadricula-tarjetas");
        servicios.forEach(function (servicio, posicion) {
            cuadricula.appendChild(crearTarjeta(servicio, posicion * 0.06));
        });
        seccion.appendChild(cuadricula);
        contenedorSecciones.appendChild(seccion);
    });
    const sinResultados = document.getElementById("sinResultados");
    sinResultados.hidden = hayAlguna;
    // cliente nuevo: mensaje distinto al de "no hay resultados en la busqueda"
    sinResultados.textContent = historial.length === 0 ? "Todavía no has contratado técnicos. Cuando pidas tu primer servicio, tus técnicos aparecerán aquí." : "No encontramos técnicos con esa búsqueda";
}
campoBuscar.addEventListener("input", dibujar);
// Fin de dibujar las secciones
// Inicio de menu del perfil y menu en celular
const perfil = document.getElementById("perfil");
document.getElementById("perfilBoton").addEventListener("click", function (evento) {
    evento.stopPropagation();
    perfil.classList.toggle("abierto");
});
document.addEventListener("click", function (evento) {
    if (!perfil.contains(evento.target)) perfil.classList.remove("abierto");
});
const menuLateral = document.getElementById("menuLateral");
const fondoOscuro = document.getElementById("fondoOscuro");
document.getElementById("botonHamburguesa").addEventListener("click", function () {
    menuLateral.classList.add("abierto");
    fondoOscuro.classList.add("visible");
});
fondoOscuro.addEventListener("click", function () {
    menuLateral.classList.remove("abierto");
    fondoOscuro.classList.remove("visible");
});
document.getElementById("botonSoporte").addEventListener("click", function () {
    mostrarAviso(" Te estamos conectando con soporte...");
});
document.addEventListener("keydown", function (evento) {
    if (evento.key === "Escape") perfil.classList.remove("abierto");
});
// Fin de menu del perfil y menu en celular
// Inicio de arrancar la pagina
document.getElementById("totalTecnicos").textContent = historial.length;
dibujarFiltros();
dibujar();
// Fin de arrancar la pagina