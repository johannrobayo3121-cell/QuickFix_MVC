// Inicio de links
// LINK: aqui pones la pagina a la que te manda al deslizar el boton para conectarte
// Ejemplo: const paginaConectado = "solicitudes.html";
const paginaConectado = "index.php?r=tecnico.mapa";
// Fin de links
// Inicio de fecha de hoy
// Muestra algo como "Viernes, 16 de octubre"
const fechaHoy = new Date().toLocaleDateString("es-CO", { weekday: "long", day: "numeric", month: "long" });
document.getElementById("fechaHoy").textContent = fechaHoy.charAt(0).toUpperCase() + fechaHoy.slice(1);
// Fin de fecha de hoy
// Inicio de aviso flotante
const avisoFlotante = document.getElementById("avisoFlotante");
let relojAviso = null;
function mostrarAviso(texto) {
    avisoFlotante.textContent = texto;
    avisoFlotante.classList.add("visible");
    clearTimeout(relojAviso);
    relojAviso = setTimeout(function () {
        avisoFlotante.classList.remove("visible");
    }, 2500);
}
// Fin de aviso flotante
// Inicio de enlaces sin pagina todavia
// Los enlaces con data-pronto aun no tienen pagina: muestran un aviso en vez de no hacer nada
document.querySelectorAll("[data-pronto]").forEach(function (enlace) {
    enlace.addEventListener("click", function (evento) {
        evento.preventDefault();
        const texto = (enlace.textContent || enlace.getAttribute("aria-label") || "Esta sección").trim().replace(/\s+/g, " ");
        mostrarAviso(texto + ": esta sección estará disponible pronto");
    });
});
// Fin de enlaces sin pagina todavia
// Inicio de boton deslizable
const tarjetaConexion = document.getElementById("tarjetaConexion");
const pista = document.getElementById("pistaDeslizar");
const bolita = document.getElementById("bolitaDeslizar");
const relleno = document.getElementById("rellenoDeslizar");
const textoDeslizar = document.getElementById("textoDeslizar");
const iconoBolita = document.getElementById("iconoBolita");
const botonDesconectar = document.getElementById("botonDesconectar");
let arrastrando = false;
let inicioX = 0;
let recorrido = 0;
let conectado = false;
// cuanto puede avanzar la bolita (ancho de la pista menos la bolita y el borde)
function maximo() {
    return pista.clientWidth - bolita.offsetWidth - 12;
}
// mueve la bolita y el relleno de color a la posicion "recorrido"
function moverBolita() {
    bolita.style.transform = "translateX(" + recorrido + "px)";
    relleno.style.width = (recorrido + bolita.offsetWidth + 12) + "px";
    // el texto se va desvaneciendo mientras mas lo deslizas
    if (!conectado) textoDeslizar.style.opacity = 1 - (recorrido / maximo());
}
// cuando pones el dedo o el mouse sobre la bolita
bolita.addEventListener("pointerdown", function (evento) {
    if (conectado) return;
    arrastrando = true;
    inicioX = evento.clientX - recorrido;
    bolita.setPointerCapture(evento.pointerId);
    pista.classList.add("arrastrando");
});
// mientras lo mueves
bolita.addEventListener("pointermove", function (evento) {
    if (!arrastrando) return;
    recorrido = Math.min(Math.max(evento.clientX - inicioX, 0), maximo());
    moverBolita();
});
// cuando lo sueltas: si llego casi al final se conecta, si no vuelve al inicio
function soltar() {
    if (!arrastrando) return;
    arrastrando = false;
    pista.classList.remove("arrastrando");
    if (recorrido >= maximo() * 0.85) {
        conectar();
    } else {
        recorrido = 0;
        moverBolita();
    }
}
bolita.addEventListener("pointerup", soltar);
bolita.addEventListener("pointercancel", soltar);
// con el teclado tambien se puede (Enter o espacio)
bolita.addEventListener("keydown", function (evento) {
    if ((evento.key === "Enter" || evento.key === " ") && !conectado) {
        evento.preventDefault();
        conectar();
    }
});
// Fin de boton deslizable
// Inicio de conectarse
let relojConectado = null;
let segundosConectado = 0;
function conectar() {
    conectado = true;
    recorrido = maximo();
    moverBolita();
    tarjetaConexion.classList.add("conectado");
    iconoBolita.className = "fa-solid fa-check";
    textoDeslizar.style.opacity = 1;
    textoDeslizar.textContent = "¡Conectado! Buscando solicitudes...";
    document.getElementById("textoEstado").textContent = "Conectado";
    document.getElementById("tituloConexion").textContent = "¡Estás en línea!";
    document.getElementById("textoConexion").textContent = "Los clientes cerca de ti ya pueden enviarte solicitudes.";
    // contador del tiempo conectado
    relojConectado = setInterval(function () {
        segundosConectado++;
        const h = String(Math.floor(segundosConectado / 3600)).padStart(2, "0");
        const m = String(Math.floor((segundosConectado % 3600) / 60)).padStart(2, "0");
        const s = String(segundosConectado % 60).padStart(2, "0");
        document.getElementById("tiempoConectado").textContent = h + ":" + m + ":" + s;
    }, 1000);
    // si pusiste el link, te manda a esa pagina despues de 1.5 segundos
    if (paginaConectado !== "") {
        setTimeout(function () {
            window.location.href = paginaConectado;
        }, 1500);
    } else {
        botonDesconectar.hidden = false;
        mostrarAviso("Te conectaste. El módulo de solicitudes se habilitará en la siguiente etapa.");
    }
}
// Fin de conectarse
// Inicio de desconectarse
botonDesconectar.addEventListener("click", function () {
    conectado = false;
    clearInterval(relojConectado);
    recorrido = 0;
    moverBolita();
    tarjetaConexion.classList.remove("conectado");
    iconoBolita.className = "fa-solid fa-power-off";
    textoDeslizar.innerHTML = 'Desliza para conectarte <i class="fa-solid fa-angles-right"></i>';
    document.getElementById("textoEstado").textContent = "Desconectado";
    document.getElementById("tituloConexion").textContent = "¿Listo para trabajar hoy?";
    document.getElementById("textoConexion").textContent = "Conéctate para empezar a recibir solicitudes de clientes cerca de ti.";
    botonDesconectar.hidden = true;
    mostrarAviso("Te desconectaste. ¡Buen trabajo hoy!");
});
// si cambian el tamaño de la ventana estando conectado, la bolita se queda al final
window.addEventListener("resize", function () {
    if (conectado) {
        recorrido = maximo();
        moverBolita();
    }
});
// Fin de desconectarse
// Inicio de carrusel de anuncios
const carruselPista = document.getElementById("carruselPista");
const anuncios = document.querySelectorAll(".anuncio");
const puntosCarrusel = document.getElementById("puntosCarrusel");
const flechaIzquierda = document.getElementById("flechaIzquierda");
const flechaDerecha = document.getElementById("flechaDerecha");
let anuncioActual = 0;
let relojCarrusel = null;
// un puntito por cada anuncio
anuncios.forEach(function (anuncio, posicion) {
    const punto = document.createElement("button");
    punto.className = "punto-carrusel";
    punto.setAttribute("aria-label", "Anuncio " + (posicion + 1));
    punto.addEventListener("click", function () {
        irAnuncio(posicion);
        reiniciarCarrusel();
    });
    puntosCarrusel.appendChild(punto);
});
function irAnuncio(posicion) {
    anuncioActual = (posicion + anuncios.length) % anuncios.length;
    carruselPista.style.transform = "translateX(-" + (anuncioActual * 100) + "%)";
    puntosCarrusel.querySelectorAll(".punto-carrusel").forEach(function (punto, i) {
        punto.classList.toggle("activo", i === anuncioActual);
    });
    // la flecha izquierda solo se ve si no estas en el primero
    flechaIzquierda.style.display = anuncioActual === 0 ? "none" : "block";
}
// cambia solo cada 5 segundos
function reiniciarCarrusel() {
    clearInterval(relojCarrusel);
    relojCarrusel = setInterval(function () {
        irAnuncio(anuncioActual + 1);
    }, 5000);
}
flechaDerecha.addEventListener("click", function () {
    irAnuncio(anuncioActual + 1);
    reiniciarCarrusel();
});
flechaIzquierda.addEventListener("click", function () {
    irAnuncio(anuncioActual - 1);
    reiniciarCarrusel();
});
irAnuncio(0);
reiniciarCarrusel();
// Fin de carrusel de anuncios
// Inicio de menu lateral
// Solo cambia el activo si el link todavia es "#". Si ya tiene pagina, navega normal
const enlacesMenu = document.querySelectorAll(".menu-enlace");
enlacesMenu.forEach(function (enlace) {
    enlace.addEventListener("click", function (evento) {
        if (enlace.getAttribute("href") !== "#") return;
        evento.preventDefault();
        enlacesMenu.forEach(function (otro) { otro.classList.remove("activo"); });
        enlace.classList.add("activo");
        cerrarMenuLateral();
    });
});
// Fin de menu lateral
// Inicio de menu del perfil y menu en celular
const perfil = document.getElementById("perfil");
document.getElementById("perfilBoton").addEventListener("click", function (evento) {
    evento.stopPropagation();
    perfil.classList.toggle("abierto");
});
document.addEventListener("click", function (evento) {
    if (!perfil.contains(evento.target)) perfil.classList.remove("abierto");
});
document.addEventListener("keydown", function (evento) {
    if (evento.key === "Escape") perfil.classList.remove("abierto");
});
const menuLateral = document.getElementById("menuLateral");
const fondoOscuro = document.getElementById("fondoOscuro");
function cerrarMenuLateral() {
    menuLateral.classList.remove("abierto");
    fondoOscuro.classList.remove("visible");
}
document.getElementById("botonHamburguesa").addEventListener("click", function () {
    menuLateral.classList.add("abierto");
    fondoOscuro.classList.add("visible");
});
fondoOscuro.addEventListener("click", cerrarMenuLateral);
// Fin de menu del perfil y menu en celular
