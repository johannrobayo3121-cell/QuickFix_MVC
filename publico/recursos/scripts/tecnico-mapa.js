// Inicio de links
// En MVC las paginas se abren con index.php?r=nombre.de.ruta
const paginaServicio = "index.php?r=tecnico.servicio";
// Fin de links
// Inicio de datos del tecnico
// Ubicacion del tecnico (Chapinero, Bogota)
const tecnico = { lat: 4.6486, lng: -74.0628, foto: "https://i.pravatar.cc/100?img=59" };
// Fin de datos del tecnico
// Inicio de servicios de ejemplo
// Solo de electricidad. lat y lng son barrios reales de Bogota
// Despues estos datos pueden venir de una base de datos
const servicios = [
    { problema: "Cortocircuito en la cocina", icono: "fa-bolt", descripcion: "Conecté el microondas y se fue la luz de la cocina. Huele un poco a quemado.", cliente: "Laura Gómez", foto: "https://i.pravatar.cc/100?img=47", calificacion: 4.8, barrio: "Quinta Camacho", lat: 4.6560, lng: -74.0585, pago: 85000, urgente: true, cuando: "Lo antes posible", fotos: 2 },
    { problema: "Enchufes que no funcionan", icono: "fa-plug", descripcion: "Tres enchufes de la sala dejaron de funcionar de un momento a otro.", cliente: "Camilo Pérez", foto: "https://i.pravatar.cc/100?img=12", calificacion: 4.9, barrio: "Chapinero Central", lat: 4.6445, lng: -74.0655, pago: 65000, urgente: false, cuando: "Hoy, 4:00 p. m.", fotos: 1 },
    { problema: "Luces parpadeantes", icono: "fa-lightbulb", descripcion: "Las luces del pasillo y el baño parpadean todo el tiempo.", cliente: "Sofía Ruiz", foto: "https://i.pravatar.cc/100?img=45", calificacion: 4.7, barrio: "Rosales", lat: 4.6525, lng: -74.0520, pago: 60000, urgente: false, cuando: "Hoy, 6:00 p. m.", fotos: 0 },
    { problema: "Breaker que se dispara", icono: "fa-toggle-off", descripcion: "El breaker principal se baja cada vez que prendo la lavadora.", cliente: "Julián Torres", foto: "https://i.pravatar.cc/100?img=15", calificacion: 4.6, barrio: "Teusaquillo", lat: 4.6355, lng: -74.0715, pago: 90000, urgente: true, cuando: "Lo antes posible", fotos: 1 },
    { problema: "Instalación de lámpara", icono: "fa-lightbulb", descripcion: "Necesito instalar una lámpara de techo nueva en el comedor. Ya la tengo.", cliente: "Valentina Díaz", foto: "https://i.pravatar.cc/100?img=44", calificacion: 5.0, barrio: "El Nogal", lat: 4.6640, lng: -74.0535, pago: 40000, urgente: false, cuando: "Mañana, 9:00 a. m.", fotos: 1 },
    { problema: "Instalación de ducha eléctrica", icono: "fa-shower", descripcion: "Quiero cambiar la ducha eléctrica, la vieja ya no calienta.", cliente: "Diego Martínez", foto: "https://i.pravatar.cc/100?img=53", calificacion: 4.5, barrio: "Galerías", lat: 4.6425, lng: -74.0760, pago: 75000, urgente: false, cuando: "Hoy, 5:30 p. m.", fotos: 2 },
    { problema: "Cableado dañado", icono: "fa-bolt", descripcion: "Un cable de la pared está pelado y suelta chispas cuando lo muevo.", cliente: "Mariana López", foto: "https://i.pravatar.cc/100?img=32", calificacion: 4.9, barrio: "Palermo", lat: 4.6400, lng: -74.0680, pago: 110000, urgente: true, cuando: "Lo antes posible", fotos: 3 },
    { problema: "Revisión de tablero eléctrico", icono: "fa-gauge-high", descripcion: "Me mudé y quiero que revisen el tablero antes de conectar todo.", cliente: "Andrea Castro", foto: "https://i.pravatar.cc/100?img=38", calificacion: 4.8, barrio: "Chicó", lat: 4.6735, lng: -74.0495, pago: 95000, urgente: false, cuando: "Mañana, 11:00 a. m.", fotos: 0 }
];
// Estos aparecen despues, para simular que siguen llegando solicitudes
const serviciosNuevos = [
    { problema: "Timbre que no suena", icono: "fa-bell", descripcion: "El timbre de la casa dejó de sonar, creo que es el cable.", cliente: "Felipe Rojas", foto: "https://i.pravatar.cc/100?img=68", calificacion: 4.7, barrio: "Marly", lat: 4.6365, lng: -74.0640, pago: 45000, urgente: false, cuando: "Hoy, 7:00 p. m.", fotos: 0 },
    { problema: "Corto en la habitación", icono: "fa-bolt", descripcion: "Se quemó un enchufe del cuarto y no hay luz en toda la habitación.", cliente: "Natalia Herrera", foto: "https://i.pravatar.cc/100?img=26", calificacion: 4.9, barrio: "Antiguo Country", lat: 4.6680, lng: -74.0590, pago: 80000, urgente: true, cuando: "Lo antes posible", fotos: 1 }
];
// Fin de servicios de ejemplo
// Inicio de ayudas
// 85000 -> $85.000
function formatoPrecio(valor) {
    return "$" + Math.round(valor).toLocaleString("es-CO");
}
// distancia en km entre dos puntos del mapa (formula de haversine)
function calcularDistancia(lat1, lng1, lat2, lng2) {
    const radioTierra = 6371;
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = Math.sin(dLat / 2) ** 2 + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLng / 2) ** 2;
    return radioTierra * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}
// crea una etiqueta HTML con clase y texto
function crear(etiqueta, clase, texto) {
    const elemento = document.createElement(etiqueta);
    if (clase) elemento.className = clase;
    if (texto !== undefined) elemento.textContent = texto;
    return elemento;
}
// mensajito que aparece arriba y se va solo
const avisoFlotante = document.getElementById("avisoFlotante");
let relojAviso = null;
function mostrarAviso(texto) {
    avisoFlotante.textContent = texto;
    avisoFlotante.classList.add("visible");
    clearTimeout(relojAviso);
    relojAviso = setTimeout(function () {
        avisoFlotante.classList.remove("visible");
    }, 2800);
}
// a cada servicio le calculamos la distancia y los minutos (en moto unos 22 km/h en Bogota)
function completarServicio(servicio, posicion) {
    servicio.id = posicion;
    servicio.distancia = calcularDistancia(tecnico.lat, tecnico.lng, servicio.lat, servicio.lng);
    servicio.minutos = Math.round((servicio.distancia / 22) * 60) + 3;
    servicio.postulado = false;
}
// Fin de ayudas
// Inicio del mapa
// Leaflet dibuja el mapa real con las calles de Bogota
const mapa = L.map("mapa", { zoomControl: false }).setView([tecnico.lat, tecnico.lng], 14);
L.control.zoom({ position: "bottomright" }).addTo(mapa);
// Mapa de Esri (funciona abriendo el archivo con doble clic, sin servidor)
L.tileLayer("https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}", {
    attribution: "Tiles &copy; Esri",
    maxZoom: 19
}).addTo(mapa);
// circulo de la zona donde buscas servicios (3 km)
L.circle([tecnico.lat, tecnico.lng], { radius: 3000, color: "#14b8a6", weight: 1.5, dashArray: "6 6", fillColor: "#14b8a6", fillOpacity: 0.05 }).addTo(mapa);
// marcador del tecnico con el sonar
const iconoTecnico = L.divIcon({
    className: "marcador-tecnico",
    html: '<span class="sonar"></span><span class="sonar sonar-2"></span><img src="' + tecnico.foto + '" alt="Tú">',
    iconSize: [46, 46],
    iconAnchor: [23, 23]
});
L.marker([tecnico.lat, tecnico.lng], { icon: iconoTecnico, zIndexOffset: 1000 }).addTo(mapa).bindTooltip("Tú estás aquí", { direction: "top", offset: [0, -24] });
// linea punteada del tecnico al servicio que estas mirando
let lineaRuta = null;
// Fin del mapa
// Inicio de marcadores de servicios
const marcadores = {};
const serviciosVisibles = [];
function agregarServicio(servicio) {
    completarServicio(servicio, serviciosVisibles.length);
    serviciosVisibles.push(servicio);
    const icono = L.divIcon({
        className: "marcador-servicio" + (servicio.urgente ? " urgente" : ""),
        html: '<div class="pin"><i class="fa-solid ' + servicio.icono + '"></i></div>',
        iconSize: [40, 40],
        iconAnchor: [20, 40]
    });
    const marcador = L.marker([servicio.lat, servicio.lng], { icon: icono }).addTo(mapa);
    marcador.bindTooltip(servicio.problema + " · " + formatoPrecio(servicio.pago), { direction: "top", offset: [0, -40] });
    marcador.on("click", function () {
        abrirTarjeta(servicio);
    });
    marcadores[servicio.id] = marcador;
    document.getElementById("contadorServicios").textContent = serviciosVisibles.length;
    dibujarLista();
}
// cambia como se ve el pin (seleccionado o postulado)
function marcarPin(servicio, clase, activar) {
    const elemento = marcadores[servicio.id].getElement();
    if (elemento) elemento.classList.toggle(clase, activar);
}
// Fin de marcadores de servicios
// Inicio de aparecer servicios uno por uno
const avisoBusqueda = document.getElementById("avisoBusqueda");
const textoBusqueda = document.getElementById("textoBusqueda");
avisoBusqueda.classList.add("buscando");
servicios.forEach(function (servicio, posicion) {
    setTimeout(function () {
        agregarServicio(servicio);
        // cuando aparece el ultimo, cambia el aviso
        if (posicion === servicios.length - 1) {
            avisoBusqueda.classList.remove("buscando");
            textoBusqueda.textContent = serviciosVisibles.length + " servicios de electricidad cerca de ti";
        }
    }, 1200 + posicion * 700);
});
// y cada 20 segundos llega uno nuevo
serviciosNuevos.forEach(function (servicio, posicion) {
    setTimeout(function () {
        agregarServicio(servicio);
        textoBusqueda.textContent = serviciosVisibles.length + " servicios de electricidad cerca de ti";
        mostrarAviso(" Nueva solicitud: " + servicio.problema + " en " + servicio.barrio);
    }, 20000 + posicion * 20000);
});
// Fin de aparecer servicios uno por uno
// Inicio de tarjeta del servicio
const tarjeta = document.getElementById("tarjetaServicio");
const precioPropuesto = document.getElementById("precioPropuesto");
const botonPostular = document.getElementById("botonPostular");
const textoPostulado = document.getElementById("textoPostulado");
let servicioAbierto = null;
function abrirTarjeta(servicio) {
    // quita la marca del anterior
    if (servicioAbierto) marcarPin(servicioAbierto, "seleccionado", false);
    servicioAbierto = servicio;
    marcarPin(servicio, "seleccionado", true);
    // llenar los datos
    document.getElementById("tarjetaIcono").className = "fa-solid " + servicio.icono;
    document.getElementById("tarjetaProblema").textContent = servicio.problema;
    const urgencia = document.getElementById("tarjetaUrgencia");
    urgencia.textContent = servicio.urgente ? " Urgente" : "Programado";
    urgencia.classList.toggle("urgente", servicio.urgente);
    document.getElementById("tarjetaFoto").src = servicio.foto;
    document.getElementById("tarjetaFoto").alt = "Foto de " + servicio.cliente;
    document.getElementById("tarjetaCliente").textContent = servicio.cliente;
    document.getElementById("tarjetaCalificacion").textContent = servicio.calificacion.toFixed(1);
    document.getElementById("tarjetaDescripcion").textContent = "“" + servicio.descripcion + "”";
    document.getElementById("tarjetaDistancia").textContent = servicio.distancia.toFixed(1) + " km";
    document.getElementById("tarjetaMinutos").textContent = servicio.minutos + " min";
    document.getElementById("tarjetaCuando").textContent = servicio.cuando;
    document.getElementById("tarjetaFotos").textContent = servicio.fotos === 0 ? "Sin fotos" : servicio.fotos + (servicio.fotos === 1 ? " foto" : " fotos");
    document.getElementById("tarjetaBarrio").textContent = servicio.barrio;
    document.getElementById("tarjetaPago").textContent = formatoPrecio(servicio.pago);
    precioPropuesto.value = servicio.precioPropuesto || servicio.pago;
    // si ya te postulaste, se esconde el boton
    botonPostular.hidden = servicio.postulado;
    textoPostulado.hidden = !servicio.postulado;
    precioPropuesto.disabled = servicio.postulado;
    tarjeta.hidden = false;
    document.querySelector(".contenedor-mapa").classList.add("con-tarjeta");
    // linea punteada desde el tecnico
    if (lineaRuta) mapa.removeLayer(lineaRuta);
    lineaRuta = L.polyline([[tecnico.lat, tecnico.lng], [servicio.lat, servicio.lng]], { color: "#14b8a6", weight: 3, dashArray: "8 8" }).addTo(mapa);
    mapa.flyToBounds(lineaRuta.getBounds(), { paddingTopLeft: window.innerWidth > 800 ? [380, 60] : [40, 60], paddingBottomRight: [40, window.innerWidth > 800 ? 60 : 380], duration: 0.6, maxZoom: 15 });
    // marca la tarjetita de la lista
    document.querySelectorAll(".mini-tarjeta").forEach(function (mini) {
        mini.classList.toggle("seleccionada", Number(mini.dataset.id) === servicio.id);
    });
}
function cerrarTarjeta() {
    tarjeta.hidden = true;
    document.querySelector(".contenedor-mapa").classList.remove("con-tarjeta");
    if (servicioAbierto) marcarPin(servicioAbierto, "seleccionado", false);
    servicioAbierto = null;
    if (lineaRuta) mapa.removeLayer(lineaRuta);
    lineaRuta = null;
    document.querySelectorAll(".mini-tarjeta").forEach(function (mini) { mini.classList.remove("seleccionada"); });
}
document.getElementById("cerrarTarjeta").addEventListener("click", cerrarTarjeta);
// Fin de tarjeta del servicio
// Inicio de postularse
let yaAcepto = false;
botonPostular.addEventListener("click", function () {
    const servicio = servicioAbierto;
    const precio = Number(precioPropuesto.value);
    // el precio no puede estar vacio ni ser muy bajo
    if (!precio || precio < 20000) {
        mostrarAviso("Pon un precio de mínimo $20.000");
        precioPropuesto.focus();
        return;
    }
    servicio.postulado = true;
    servicio.precioPropuesto = precio;
    botonPostular.hidden = true;
    textoPostulado.hidden = false;
    precioPropuesto.disabled = true;
    marcarPin(servicio, "postulado", true);
    dibujarLista();
    mostrarAviso("📨 Te postulaste por " + formatoPrecio(precio) + ". Esperando a " + servicio.cliente.split(" ")[0] + "...");
    // simulacion: el cliente del primer servicio al que te postulas te acepta a los 6 segundos
    if (!yaAcepto) {
        yaAcepto = true;
        setTimeout(function () {
            clienteAcepto(servicio);
        }, 6000);
    }
});
// Fin de postularse
// Inicio de ventana cliente acepto
const ventanaAceptado = document.getElementById("ventanaAceptado");
const botonIrServicio = document.getElementById("botonIrServicio");
function clienteAcepto(servicio) {
    document.getElementById("aceptadoCliente").textContent = servicio.cliente.split(" ")[0];
    document.getElementById("aceptadoProblema").textContent = servicio.problema;
    document.getElementById("aceptadoBarrio").textContent = servicio.barrio;
    document.getElementById("aceptadoPrecio").textContent = formatoPrecio(servicio.precioPropuesto);
    document.getElementById("aceptadoMinutos").textContent = servicio.minutos + " min";
    // los datos viajan a la siguiente pagina por la URL (como en el cliente)
    const datos = new URLSearchParams({
        problema: servicio.problema,
        cliente: servicio.cliente,
        foto: servicio.foto,
        barrio: servicio.barrio,
        precio: servicio.precioPropuesto,
        distancia: servicio.distancia.toFixed(1),
        minutos: servicio.minutos,
        lat: servicio.lat,
        lng: servicio.lng
    });
    botonIrServicio.href = paginaServicio !== "" ? paginaServicio + (paginaServicio.includes("?") ? "&" : "?") + datos.toString() : "#";
    ventanaAceptado.hidden = false;
}
botonIrServicio.addEventListener("click", function (evento) {
    if (paginaServicio === "") {
        evento.preventDefault();
        mostrarAviso("Falta poner el link en paginaServicio (en el JS)");
    }
});
document.getElementById("botonSeguirViendo").addEventListener("click", function () {
    ventanaAceptado.hidden = true;
});
// Fin de ventana cliente acepto
// Inicio de panel de servicios
const panel = document.getElementById("panelServicios");
const listaServicios = document.getElementById("listaServicios");
let filtroActual = "todos";
function dibujarLista() {
    listaServicios.innerHTML = "";
    let lista = serviciosVisibles.slice();
    // filtrar u ordenar segun el boton
    if (filtroActual === "urgentes") lista = lista.filter(function (s) { return s.urgente; });
    if (filtroActual === "cerca") lista.sort(function (a, b) { return a.distancia - b.distancia; });
    if (filtroActual === "pago") lista.sort(function (a, b) { return b.pago - a.pago; });
    document.getElementById("totalPanel").textContent = lista.length;
    if (lista.length === 0) {
        listaServicios.appendChild(crear("p", "lista-vacia", "No hay servicios con este filtro"));
        return;
    }
    lista.forEach(function (servicio) {
        const mini = crear("button", "mini-tarjeta");
        mini.dataset.id = servicio.id;
        if (servicioAbierto && servicioAbierto.id === servicio.id) mini.classList.add("seleccionada");
        // arriba: icono, problema y barrio
        const arriba = crear("div", "mini-arriba");
        const icono = crear("span", "mini-icono" + (servicio.urgente ? " urgente" : ""));
        icono.appendChild(crear("i", "fa-solid " + servicio.icono));
        const textos = crear("div");
        textos.appendChild(crear("strong", "", servicio.problema));
        textos.appendChild(crear("span", "", servicio.barrio + " · " + servicio.distancia.toFixed(1) + " km · " + servicio.minutos + " min"));
        arriba.appendChild(icono);
        arriba.appendChild(textos);
        // abajo: precio y etiqueta
        const abajo = crear("div", "mini-abajo");
        abajo.appendChild(crear("span", "mini-precio", formatoPrecio(servicio.pago)));
        if (servicio.postulado) abajo.appendChild(crear("span", "mini-etiqueta postulado", "✓ Postulado"));
        else if (servicio.urgente) abajo.appendChild(crear("span", "mini-etiqueta urgente", "Urgente"));
        else abajo.appendChild(crear("span", "mini-etiqueta", servicio.cuando));
        mini.appendChild(arriba);
        mini.appendChild(abajo);
        mini.addEventListener("click", function () {
            abrirTarjeta(servicio);
            // en celular cerramos la lista para ver la tarjeta
            if (window.innerWidth <= 800) panel.classList.remove("abierto");
        });
        listaServicios.appendChild(mini);
    });
}
document.querySelectorAll(".filtro").forEach(function (boton) {
    boton.addEventListener("click", function () {
        document.querySelectorAll(".filtro").forEach(function (otro) { otro.classList.remove("activo"); });
        boton.classList.add("activo");
        filtroActual = boton.dataset.filtro;
        dibujarLista();
    });
});
document.getElementById("botonVerServicios").addEventListener("click", function () {
    panel.classList.add("abierto");
});
document.getElementById("cerrarPanel").addEventListener("click", function () {
    panel.classList.remove("abierto");
});
// Fin de panel de servicios
// Inicio de tiempo conectado
let segundos = 0;
setInterval(function () {
    segundos++;
    const m = String(Math.floor(segundos / 60)).padStart(2, "0");
    const s = String(segundos % 60).padStart(2, "0");
    document.getElementById("tiempoConectado").textContent = m + ":" + s;
}, 1000);
// Fin de tiempo conectado
// Inicio de tecla Escape
document.addEventListener("keydown", function (evento) {
    if (evento.key !== "Escape") return;
    if (!ventanaAceptado.hidden) ventanaAceptado.hidden = true;
    else if (panel.classList.contains("abierto")) panel.classList.remove("abierto");
    else cerrarTarjeta();
});
// Fin de tecla Escape