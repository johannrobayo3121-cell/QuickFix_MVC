// Inicio de seleccionar elementos
// Guardamos en variables las partes del HTML que vamos a usar
const textoCategoria = document.getElementById("textoCategoria");
const textoProblema = document.getElementById("textoProblema");
const iconoCategoria = document.getElementById("iconoCategoria");
const tiempoRespuesta = document.getElementById("tiempoRespuesta");
const puntoUsuario = document.getElementById("puntoUsuario");
const capaPines = document.getElementById("capaPines");
const avisoBusqueda = document.getElementById("avisoBusqueda");
const textoBusqueda = document.getElementById("textoBusqueda");
const tarjetaInfo = document.getElementById("tarjetaInfo");
const cerrarTarjeta = document.getElementById("cerrarTarjeta");
const botonElegir = document.getElementById("botonElegir");
const botonVerTecnicos = document.getElementById("botonVerTecnicos");
const textoVerTecnicos = document.getElementById("textoVerTecnicos");
const panelTecnicos = document.getElementById("panelTecnicos");
const botonCerrarPanel = document.getElementById("botonCerrarPanel");
const listaTecnicos = document.getElementById("listaTecnicos");
const selectorOrdenar = document.getElementById("selectorOrdenar");
const barraSolicitar = document.getElementById("barraSolicitar");
const solicitarTitulo = document.getElementById("solicitarTitulo");
const solicitarDetalle = document.getElementById("solicitarDetalle");
const botonBuscarOtraVez = document.getElementById("botonBuscarOtraVez");
const botonMiUbicacion = document.getElementById("botonCerrarTarjetaMapa");
const botonVolver = document.getElementById("botonVolver");
// Fin de seleccionar elementos
// Inicio de pagina siguiente
// AQUI pones la pagina de confirmacion
const paginaSiguiente = "index.php?r=cliente.confirmacion";
// Fin de pagina siguiente
// Inicio de leer lo que eligio antes
// La pagina de detalles manda los datos en el link (despues del ?)
const parametros = new URLSearchParams(window.location.search);
parametros.delete("r"); // quitamos la ruta de esta pagina para no mandarla repetida a la siguiente
const categoria = parametros.get("categoria") || "Plomería";
const problema = parametros.get("problema") || "Sin problema";
// revisamos que el icono sea un nombre valido de Font Awesome
const iconoRecibido = parametros.get("iconoCategoria") || "";
const iconoCat = /^fa-[a-z0-9-]+$/.test(iconoRecibido) ? iconoRecibido : "fa-screwdriver-wrench";
// lo mostramos debajo del titulo
textoCategoria.textContent = categoria;
textoProblema.textContent = problema;
iconoCategoria.className = "fa-solid " + iconoCat;
// Fin de leer lo que eligio antes
// Inicio de problematicas del pedido
// Si eligio varias, se buscan tecnicos para todas y se marca cuantas cubre cada uno
const pedido = Pedido.leer();
const problematicas = pedido.length > 0 ? Pedido.categorias(pedido) : [categoria];
if (pedido.length > 0) {
    textoCategoria.textContent = Pedido.textoCategorias(pedido);
    textoProblema.textContent = Pedido.textoCantidad(pedido);
}
// Fin de problematicas del pedido
// Inicio de lista de tecnicos
// Los de ejemplo tienen id negativo: asi nunca se confunden con un tecnico real de la base de datos
// Datos de ejemplo. x y y son la posicion en el mapa (en %)
// Despues estos datos pueden venir de una base de datos
const tecnicos = [
    { id: -1, nombre: "Carlos M.",  foto: "https://i.pravatar.cc/150?img=11", x: 64, y: 70, minutos: 4, distancia: 0.8, calificacion: 4.9, resenas: 128, experiencia: 8,  servicios: 320, precio: 80000 },
    { id: -2, nombre: "Andrés R.",  foto: "https://i.pravatar.cc/150?img=13", x: 26, y: 30, minutos: 5, distancia: 1.2, calificacion: 4.8, resenas: 96,  experiencia: 6,  servicios: 210, precio: 85000 },
    { id: -3, nombre: "Juan P.",    foto: "https://i.pravatar.cc/150?img=14", x: 56, y: 22, minutos: 6, distancia: 1.5, calificacion: 4.7, resenas: 74,  experiencia: 5,  servicios: 180, precio: 90000 },
    { id: -4, nombre: "David L.",   foto: "https://i.pravatar.cc/150?img=15", x: 30, y: 72, minutos: 7, distancia: 1.8, calificacion: 4.8, resenas: 102, experiencia: 10, servicios: 410, precio: 95000 },
    { id: -5, nombre: "Miguel A.",  foto: "https://i.pravatar.cc/150?img=33", x: 80, y: 32, minutos: 8, distancia: 2.1, calificacion: 4.6, resenas: 58,  experiencia: 4,  servicios: 140, precio: 100000 }
];
// frases de especialidad: se arman con la categoria que eligio el usuario
const especialidades = [
    "Especialista en " + categoria.toLowerCase(),
    "Experto en " + categoria.toLowerCase(),
    "Soluciones de " + categoria.toLowerCase(),
    categoria + " profesional",
    "Técnico en " + categoria.toLowerCase()
];
tecnicos.forEach(function (tecnico, posicion) {
    tecnico.especialidad = especialidades[posicion % especialidades.length];
    // los de ejemplo cubren todas las problematicas elegidas
    tecnico.categorias = problematicas.slice();
    tecnico.cubre = problematicas.length;
    tecnico.total = problematicas.length;
});
// el que llega mas rapido lleva la etiqueta "Mas rapido"
const minutosMasRapido = Math.min.apply(null, tecnicos.map(function (t) { return t.minutos; }));
// Fin de lista de tecnicos
// Inicio de ayudas
// Pone el precio con puntos: 80000 -> $80.000
function formatoPrecio(valor) {
    return "$" + valor.toLocaleString("es-CO");
}
// Crea una etiqueta HTML con su clase y su texto
function crear(etiqueta, clase, texto) {
    const elemento = document.createElement(etiqueta);
    if (clase) elemento.className = clase;
    if (texto !== undefined) elemento.textContent = texto;
    return elemento;
}
// Etiqueta "Cubre 2 de 2": solo se muestra cuando eligio mas de una problematica
function etiquetaCubre(tecnico, clase) {
    const etiqueta = crear("span", clase + (tecnico.cubre === tecnico.total ? " cubre-todas" : " cubre-algunas"));
    const icono = crear("i", tecnico.cubre === tecnico.total ? "fa-solid fa-circle-check" : "fa-solid fa-circle-half-stroke");
    etiqueta.append(icono, " Cubre " + tecnico.cubre + " de " + tecnico.total);
    etiqueta.title = "Atiende: " + tecnico.categorias.join(", ");
    return etiqueta;
}
// Busca un tecnico por su id
function buscarTecnico(id) {
    return tecnicos.find(function (t) { return t.id === id; });
}
// Fin de ayudas
// Inicio de buscar tecnicos con sonar
// Los tecnicos aparecen en el mapa uno por uno mientras el sonar busca
let temporizadores = [];
let tecnicosEncontrados = 0;
function buscarTecnicos() {
    // limpiamos una busqueda anterior
    temporizadores.forEach(clearTimeout);
    temporizadores = [];
    capaPines.innerHTML = "";
    tecnicosEncontrados = 0;
    puntoUsuario.classList.add("buscando");
    avisoBusqueda.classList.remove("listo");
    textoBusqueda.textContent = "Buscando técnicos cerca de ti...";
    botonVerTecnicos.disabled = true;
    textoVerTecnicos.textContent = "Buscando...";
    tiempoRespuesta.textContent = "-- min";
    // el mas cercano aparece primero
    const enOrden = tecnicos.slice().sort(function (a, b) { return a.minutos - b.minutos; });
    enOrden.forEach(function (tecnico, posicion) {
        const temporizador = setTimeout(function () {
            ponerPin(tecnico);
            tecnicosEncontrados++;
            textoBusqueda.textContent = tecnicosEncontrados + " de " + tecnicos.length + " técnicos encontrados...";
            // cuando aparece el ultimo, termina la busqueda
            if (tecnicosEncontrados === tecnicos.length) {
                terminarBusqueda();
            }
        }, 1200 + posicion * 900); // 1.2 segundos para el primero y casi 1 segundo entre cada uno
        temporizadores.push(temporizador);
    });
}
function terminarBusqueda() {
    puntoUsuario.classList.remove("buscando");
    avisoBusqueda.classList.add("listo");
    textoBusqueda.textContent = tecnicos.length + " técnicos disponibles";
    botonVerTecnicos.disabled = false;
    textoVerTecnicos.textContent = "Ver " + tecnicos.length + " técnicos";
    // tiempo de respuesta: del mas rapido al mas lento
    const minutos = tecnicos.map(function (t) { return t.minutos; });
    tiempoRespuesta.textContent = Math.min.apply(null, minutos) + " - " + Math.max.apply(null, minutos) + " min";
    // si ya habia elegido uno, lo volvemos a marcar
    marcarElegido();
}
// Fin de buscar tecnicos con sonar
// Inicio de poner un pin en el mapa
function ponerPin(tecnico) {
    const pin = crear("button", "pin-tecnico");
    pin.style.left = tecnico.x + "%";
    pin.style.top = tecnico.y + "%";
    pin.dataset.id = tecnico.id;
    pin.setAttribute("aria-label", "Ver a " + tecnico.nombre);
    const contenedorFoto = crear("span", "pin-foto");
    const foto = crear("img");
    foto.src = tecnico.foto;
    foto.alt = tecnico.nombre;
    const burbuja = crear("span", "pin-minutos", tecnico.minutos);
    burbuja.appendChild(crear("small", "", "min"));
    contenedorFoto.appendChild(foto);
    contenedorFoto.appendChild(burbuja);
    pin.appendChild(contenedorFoto);
    if (tecnico.total > 1) {
        pin.classList.toggle("pin-parcial", tecnico.cubre < tecnico.total);
        pin.appendChild(etiquetaCubre(tecnico, "pin-cubre"));
    }
    // al darle clic se abre la tarjeta con su informacion
    pin.addEventListener("click", function () {
        mostrarTarjeta(tecnico);
    });
    capaPines.appendChild(pin);
}
// Fin de poner un pin en el mapa
// Inicio de tarjeta de informacion
// Llena la tarjeta con los datos del tecnico que se toco
let tecnicoEnTarjeta = null;
function mostrarTarjeta(tecnico) {
    tecnicoEnTarjeta = tecnico;
    document.getElementById("infoFoto").src = tecnico.foto;
    document.getElementById("infoNombre").textContent = tecnico.nombre;
    document.getElementById("infoEspecialidad").textContent = tecnico.especialidad;
    const infoCubre = document.getElementById("infoCubre");
    infoCubre.innerHTML = "";
    infoCubre.hidden = tecnico.total < 2;
    if (tecnico.total > 1) {
        infoCubre.appendChild(etiquetaCubre(tecnico, "etiqueta-cubre"));
        infoCubre.append(" " + tecnico.categorias.join(" · "));
    }
    document.getElementById("infoCalificacion").textContent = tecnico.calificacion;
    document.getElementById("infoResenas").textContent = "(" + tecnico.resenas + " reseñas)";
    document.getElementById("infoExperiencia").textContent = tecnico.experiencia + " años";
    document.getElementById("infoDistancia").textContent = tecnico.distancia + " km";
    document.getElementById("infoServicios").textContent = tecnico.servicios + "+";
    document.getElementById("infoMinutos").textContent = tecnico.minutos + " min";
    document.getElementById("infoPrecio").textContent = formatoPrecio(tecnico.precio);
    tarjetaInfo.classList.add("visible");
}
function ocultarTarjeta() {
    tarjetaInfo.classList.remove("visible");
}
cerrarTarjeta.addEventListener("click", ocultarTarjeta);
// "Elegir este tecnico" lo selecciona y abre la lista abajo
botonElegir.addEventListener("click", function () {
    elegirTecnico(tecnicoEnTarjeta);
    ocultarTarjeta();
    abrirPanel();
});
// Fin de tarjeta de informacion
// Inicio de tarjetas de la lista
function dibujarLista() {
    listaTecnicos.innerHTML = "";
    // ordenamos segun lo que diga el selector
    const orden = selectorOrdenar.value;
    const ordenados = tecnicos.slice().sort(function (a, b) {
        // primero los que cubren todas las problematicas
        if (b.cubre !== a.cubre) return b.cubre - a.cubre;
        if (orden === "calificacion") return b.calificacion - a.calificacion;
        if (orden === "precio") return a.precio - b.precio;
        return a.minutos - b.minutos;
    });
    ordenados.forEach(function (tecnico) {
        const tarjeta = crear("button", "tarjeta-tecnico");
        tarjeta.dataset.id = tecnico.id;
        if (tecnico.minutos === minutosMasRapido) {
            const etiqueta = crear("span", "etiqueta-rapido");
            etiqueta.innerHTML = '<i class="fa-solid fa-bolt"></i> ';
            etiqueta.append("Más rápido");
            tarjeta.appendChild(etiqueta);
        }
        const calificacion = crear("span", "tarjeta-calificacion");
        calificacion.innerHTML = '<i class="fa-solid fa-star"></i> ';
        calificacion.append(tecnico.calificacion);
        const foto = crear("img");
        foto.src = tecnico.foto;
        foto.alt = tecnico.nombre;
        const distancia = crear("span", "tarjeta-distancia");
        distancia.innerHTML = '<i class="fa-solid fa-location-dot"></i> ';
        distancia.append(tecnico.distancia + " km · " + tecnico.minutos + " min");
        const precio = crear("span", "tarjeta-precio", formatoPrecio(tecnico.precio) + " ");
        precio.appendChild(crear("small", "", "aprox."));
        tarjeta.appendChild(calificacion);
        tarjeta.appendChild(foto);
        tarjeta.appendChild(crear("span", "tarjeta-nombre", tecnico.nombre));
        tarjeta.appendChild(crear("span", "tarjeta-especialidad", tecnico.especialidad));
        if (tecnico.total > 1) tarjeta.appendChild(etiquetaCubre(tecnico, "etiqueta-cubre"));
        tarjeta.appendChild(distancia);
        tarjeta.appendChild(precio);
        // al tocar la tarjeta: se elige y se muestra su informacion
        tarjeta.addEventListener("click", function () {
            elegirTecnico(tecnico);
            mostrarTarjeta(tecnico);
        });
        listaTecnicos.appendChild(tarjeta);
    });
    marcarElegido();
}
// si cambia el orden, se vuelve a dibujar la lista
selectorOrdenar.addEventListener("change", dibujarLista);
// Fin de tarjetas de la lista
// Inicio de elegir un tecnico
let tecnicoElegido = null;
function elegirTecnico(tecnico) {
    tecnicoElegido = tecnico;
    marcarElegido();
    // la barra de abajo se activa con su nombre
    barraSolicitar.disabled = false;
    solicitarTitulo.textContent = "Solicitar a " + tecnico.nombre;
    solicitarDetalle.textContent = "Llega en " + tecnico.minutos + " min · " + formatoPrecio(tecnico.precio) + " aprox.";
}
// pone la clase "elegido" en su pin y en su tarjeta (y se la quita a los demas)
function marcarElegido() {
    document.querySelectorAll(".pin-tecnico, .tarjeta-tecnico").forEach(function (elemento) {
        const esElegido = tecnicoElegido && Number(elemento.dataset.id) === tecnicoElegido.id;
        elemento.classList.toggle("elegido", Boolean(esElegido));
    });
}
// Fin de elegir un tecnico
// Inicio de abrir y cerrar el panel
function abrirPanel() {
    panelTecnicos.classList.add("abierto");
    botonVerTecnicos.classList.add("escondido");
}
function cerrarPanel() {
    panelTecnicos.classList.remove("abierto");
    botonVerTecnicos.classList.remove("escondido");
}
botonVerTecnicos.addEventListener("click", abrirPanel);
botonCerrarPanel.addEventListener("click", cerrarPanel);
// Fin de abrir y cerrar el panel
// Inicio de solicitar tecnico
// Manda todo a la siguiente pagina: lo que traia + el tecnico elegido
barraSolicitar.addEventListener("click", function () {
    if (!tecnicoElegido) return;
    // copiamos lo que llego (categoria, problema, urgencia...) y agregamos el tecnico
    const datos = new URLSearchParams(window.location.search);
    datos.delete("r"); // quitamos la ruta de esta pagina para no mandarla repetida a la siguiente
    datos.set("idTecnico", tecnicoElegido.id);
    datos.set("tecnico", tecnicoElegido.nombre);
    datos.set("foto", tecnicoElegido.foto);
    datos.set("especialidad", tecnicoElegido.especialidad);
    datos.set("calificacion", tecnicoElegido.calificacion);
    datos.set("servicios", tecnicoElegido.servicios);
    datos.set("experiencia", tecnicoElegido.experiencia);
    datos.set("distancia", tecnicoElegido.distancia);
    datos.set("precio", tecnicoElegido.precio);
    datos.set("minutos", tecnicoElegido.minutos);
    datos.set("cubre", tecnicoElegido.cubre);
    datos.set("categoriasTecnico", tecnicoElegido.categorias.join(","));
    if (paginaSiguiente) {
        window.location.href = paginaSiguiente + "&" + datos.toString();
    } else {
        alert("¡Listo! " + tecnicoElegido.nombre + " va en camino para: " + categoria + " · " + problema);
    }
});
// Fin de solicitar tecnico
// Inicio de botones del mapa
// Buscar otra vez: repite la animacion del sonar
botonBuscarOtraVez.addEventListener("click", function () {
    ocultarTarjeta();
    cerrarPanel();
    buscarTecnicos();
});
// Mi ubicacion: cierra todo para ver el mapa limpio
botonMiUbicacion.addEventListener("click", function () {
    ocultarTarjeta();
    cerrarPanel();
});
// Volver a la pagina de detalles
botonVolver.addEventListener("click", function () {
    history.back();
});
// Con Escape se cierra la tarjeta y el panel
document.addEventListener("keydown", function (evento) {
    if (evento.key === "Escape") {
        ocultarTarjeta();
        cerrarPanel();
    }
});
// Fin de botones del mapa
// Inicio de arrancar la pagina
// Trae los tecnicos reales de la categoria. Usan la foto y posicion del mapa de ejemplo
fetch("index.php?r=api.tecnicos&categorias=" + encodeURIComponent(problematicas.join(",")))
    .then(function (respuesta) { return respuesta.json(); })
    .then(function (r) {
        if (!r.ok || r.datos.length === 0) return; // si no hay, se quedan los de ejemplo
        const ejemplo = tecnicos.slice();
        tecnicos.length = 0;
        r.datos.forEach(function (real, posicion) {
            const base = ejemplo[posicion % ejemplo.length];
            tecnicos.push(Object.assign({}, base, {
                id: real.id,
                nombre: real.nombre,
                experiencia: real.experiencia,
                categorias: real.categorias,
                cubre: real.cubre,
                total: real.total,
                especialidad: real.total > 1 ? "Técnico en " + real.categorias.join(" y ").toLowerCase() : base.especialidad
            }));
        });
    })
    .catch(function () {})
    .finally(function () {
        dibujarLista();
        buscarTecnicos();
    });
// Fin de arrancar la pagina
