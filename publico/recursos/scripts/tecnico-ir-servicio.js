// Inicio de links
// LINK: pagina a la que va el tecnico al tocar "Terminar servicio"
// Ejemplo: const paginaTerminado = "servicio-terminado.html";
// En MVC las paginas se abren con index.php?r=nombre.de.ruta
const paginaTerminado = "index.php?r=tecnico.terminado";
// Fin de links
// Inicio de datos que llegan del mapa
// Vienen en la URL desde mapa.html. Si abres la pagina sola, usa los de ejemplo
const parametros = new URLSearchParams(window.location.search);
const servicio = {
    problema: parametros.get("problema") || "Cortocircuito en la cocina",
    cliente: parametros.get("cliente") || "Laura Gómez",
    foto: parametros.get("foto") || "https://i.pravatar.cc/100?img=47",
    barrio: parametros.get("barrio") || "Quinta Camacho",
    precio: Number(parametros.get("precio")) || 85000,
    distancia: Number(parametros.get("distancia")) || 1.0,
    minutos: Number(parametros.get("minutos")) || 6
};
// direccion de ejemplo segun el barrio (la real vendria de la base de datos)
const direcciones = {
    "Quinta Camacho": "Carrera 9 # 69-24",
    "Chapinero Central": "Calle 57 # 8-41",
    "Rosales": "Calle 71 # 4-15",
    "Teusaquillo": "Carrera 17 # 39-60",
    "El Nogal": "Calle 79 # 7-22",
    "Galerías": "Calle 53 # 25-18",
    "Palermo": "Calle 45 # 19-33",
    "Chicó": "Calle 94 # 11-40",
    "Marly": "Calle 49 # 13-27",
    "Antiguo Country": "Calle 84 # 13-09"
};
// si llega la direccion real (desde "Ver detalle" del panel) se usa esa
servicio.direccion = parametros.get("direccion") || direcciones[servicio.barrio] || "Calle 63 # 9-30";
// codigo del servicio inventado
// si llega el codigo real se usa ese; si no, uno de ejemplo
const codigo = parametros.get("codigo") || "#QF-" + (4000 + Math.floor(Math.random() * 5000));
// Fin de datos que llegan del mapa
// Inicio de ayudas
// 85000 -> $85.000
function formatoPrecio(valor) {
    return "$" + Math.round(valor).toLocaleString("es-CO");
}
// 125 segundos -> 02:05
function formatoReloj(segundos) {
    return String(Math.floor(segundos / 60)).padStart(2, "0") + ":" + String(segundos % 60).padStart(2, "0");
}
// hora en formato 3:45 p. m.
function formatoHora(fecha) {
    return fecha.toLocaleTimeString("es-CO", { hour: "numeric", minute: "2-digit" });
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
// Fin de ayudas
// Inicio de llenar la pagina
document.getElementById("codigoServicio").textContent = codigo;
document.querySelectorAll("#fotoCliente, #fotoChat, #fotoLlamada").forEach(function (imagen) {
    imagen.src = servicio.foto;
    imagen.alt = "Foto de " + servicio.cliente;
});
document.querySelectorAll("#nombreCliente, #nombreChat, #nombreLlamada").forEach(function (texto) {
    texto.textContent = servicio.cliente;
});
document.getElementById("direccionCliente").textContent = servicio.direccion;
document.getElementById("barrioCliente").textContent = servicio.barrio + ", Bogotá";
document.getElementById("problemaServicio").textContent = servicio.problema;
document.getElementById("precioServicio").textContent = formatoPrecio(servicio.precio);
const horaLlegada = new Date(Date.now() + servicio.minutos * 60000);
document.getElementById("horaLlegada").textContent = formatoHora(horaLlegada);
// Fin de llenar la pagina
// Inicio de pasos y estados
const pasos = document.querySelectorAll(".paso");
const avisoMapa = document.getElementById("avisoMapa");
// numero: 0 aceptado, 1 en camino, 2 llegaste, 3 trabajando
function marcarPaso(numero) {
    pasos.forEach(function (paso, i) {
        paso.classList.toggle("hecho", i < numero);
        paso.classList.toggle("actual", i === numero);
    });
}
function cambiarEstado(titulo, pastilla, aviso) {
    document.getElementById("tituloPagina").textContent = titulo;
    document.getElementById("textoPastilla").textContent = pastilla;
    avisoMapa.textContent = aviso;
}
// Fin de pasos y estados
// Inicio de mover la moto por la ruta
// Cada minuto del servicio dura 4 segundos en la simulacion
const moto = document.getElementById("moto");
const rutaFalta = document.getElementById("rutaFalta");
const largoRuta = rutaFalta.getTotalLength();
const duracion = Math.max(servicio.minutos * 4000, 15000);
const inicio = Date.now();
let yaAviso = false;
rutaFalta.style.strokeDasharray = largoRuta + " " + largoRuta;
const relojRuta = setInterval(function () {
    // avance de 0 a 1
    const avance = Math.min((Date.now() - inicio) / duracion, 1);
    const recorrido = largoRuta * avance;
    // la moto se pone en el punto de la ruta que toca
    const punto = rutaFalta.getPointAtLength(recorrido);
    moto.setAttribute("transform", "translate(" + punto.x + " " + punto.y + ")");
    // la linea fuerte solo muestra lo que falta
    rutaFalta.style.strokeDasharray = (largoRuta - recorrido) + " " + largoRuta;
    rutaFalta.style.strokeDashoffset = -recorrido;
    // tiempo y distancia que faltan
    document.getElementById("minutosFaltan").textContent = Math.ceil(servicio.minutos * (1 - avance));
    document.getElementById("kmFaltan").textContent = (servicio.distancia * (1 - avance)).toFixed(1);
    // casi llegando
    if (avance >= 0.85 && !yaAviso) {
        yaAviso = true;
        cambiarEstado("Estás llegando", "Llegando", "¡Estás a menos de 1 minuto!");
        mostrarAviso(" Ya casi llegas a la casa de " + servicio.cliente.split(" ")[0]);
    }
    // llego
    if (avance >= 1) {
        clearInterval(relojRuta);
        llegaste();
    }
}, 50);
// Fin de mover la moto por la ruta
// Inicio de llegaste y trabajando
const botonPrincipal = document.getElementById("botonPrincipal");
const textoPrincipal = document.getElementById("textoPrincipal");
const botonTerminar = document.getElementById("botonTerminar");
let estado = "camino";
let relojTrabajo = null;
function llegaste() {
    estado = "llegaste";
    marcarPaso(2);
    cambiarEstado("Llegaste al servicio", "Llegaste", "Avísale al cliente que ya estás afuera");
    avisoMapa.classList.add("importante");
    botonPrincipal.disabled = false;
    textoPrincipal.textContent = "Ya llegué, avisar al cliente";
}
botonPrincipal.addEventListener("click", function () {
    if (estado === "llegaste") {
        // primer clic: avisa al cliente
        estado = "avisado";
        textoPrincipal.textContent = "Empezar servicio";
        botonPrincipal.querySelector("i").className = "fa-solid fa-screwdriver-wrench";
        mostrarAviso("🔔 Le avisamos a " + servicio.cliente.split(" ")[0] + " que llegaste");
        agregarMensaje("¡Hola! Ya estoy afuera de tu casa ", "mio");
        setTimeout(function () {
            agregarMensaje("¡Perfecto! Ya te abro ", "cliente");
        }, 1800);
    } else if (estado === "avisado") {
        // segundo clic: empieza a trabajar
        estado = "trabajando";
        marcarPaso(3);
        cambiarEstado("Trabajando en el servicio", "Trabajando", "Servicio en curso");
        botonPrincipal.hidden = true;
        botonTerminar.hidden = false;
        document.getElementById("botonCancelar").hidden = true;
        document.getElementById("tiempoTrabajo").hidden = false;
        let segundos = 0;
        relojTrabajo = setInterval(function () {
            segundos++;
            document.getElementById("relojTrabajo").textContent = formatoReloj(segundos);
        }, 1000);
    }
});
// el link de terminar lleva los datos a la siguiente pagina
const datos = new URLSearchParams({
    codigo: codigo,
    problema: servicio.problema,
    cliente: servicio.cliente,
    foto: servicio.foto,
    direccion: servicio.direccion,
    barrio: servicio.barrio,
    precio: servicio.precio
});
botonTerminar.href = paginaTerminado !== "" ? paginaTerminado + (paginaTerminado.includes("?") ? "&" : "?") + datos.toString() : "#";
botonTerminar.addEventListener("click", function (evento) {
    if (paginaTerminado === "") {
        evento.preventDefault();
        mostrarAviso("Falta poner el link en paginaTerminado (en el JS)");
    }
});
// Fin de llegaste y trabajando
// Inicio de chat
const chat = document.getElementById("chat");
const chatMensajes = document.getElementById("chatMensajes");
const puntoChat = document.getElementById("puntoChat");
// respuestas automaticas del cliente
const respuestasCliente = [
    "¡Listo, te espero! ",
    "Perfecto, gracias por avisar",
    "Ok, el portero ya sabe que vienes",
    "Dale, aquí estoy"
];
let numeroRespuesta = 0;
function agregarMensaje(texto, quien) {
    const mensaje = document.createElement("div");
    mensaje.className = "mensaje mensaje-" + quien;
    mensaje.textContent = texto;
    const hora = document.createElement("small");
    hora.textContent = formatoHora(new Date());
    mensaje.appendChild(hora);
    chatMensajes.appendChild(mensaje);
    chatMensajes.scrollTop = chatMensajes.scrollHeight;
    // si el chat esta cerrado y escribe el cliente, sale el puntico rojo
    if (quien === "cliente" && chat.hidden) puntoChat.hidden = false;
}
function enviarMensaje(texto) {
    if (texto.trim() === "") return;
    agregarMensaje(texto, "mio");
    setTimeout(function () {
        agregarMensaje(respuestasCliente[numeroRespuesta % respuestasCliente.length], "cliente");
        numeroRespuesta++;
    }, 1500);
}
// mensaje inicial del cliente
setTimeout(function () {
    agregarMensaje("Hola, gracias por aceptar. ¿Cuánto te demoras? ", "cliente");
}, 2500);
document.getElementById("botonChat").addEventListener("click", function () {
    chat.hidden = !chat.hidden;
    puntoChat.hidden = true;
});
document.getElementById("cerrarChat").addEventListener("click", function () {
    chat.hidden = true;
});
document.getElementById("formularioChat").addEventListener("submit", function (evento) {
    evento.preventDefault();
    const campo = document.getElementById("textoChat");
    enviarMensaje(campo.value);
    campo.value = "";
});
document.querySelectorAll(".rapida").forEach(function (boton) {
    boton.addEventListener("click", function () {
        enviarMensaje(boton.textContent);
    });
});
// Fin de chat
// Inicio de llamada
const ventanaLlamada = document.getElementById("ventanaLlamada");
const estadoLlamada = document.getElementById("estadoLlamada");
let relojLlamada = null;
let esperaLlamada = null;
document.getElementById("botonLlamar").addEventListener("click", function () {
    ventanaLlamada.hidden = false;
    estadoLlamada.textContent = "Llamando...";
    // a los 2 segundos "contesta" y empieza a contar
    esperaLlamada = setTimeout(function () {
        let segundos = 0;
        estadoLlamada.textContent = "00:00";
        relojLlamada = setInterval(function () {
            segundos++;
            estadoLlamada.textContent = formatoReloj(segundos);
        }, 1000);
    }, 2000);
});
document.getElementById("botonColgar").addEventListener("click", function () {
    clearTimeout(esperaLlamada);
    clearInterval(relojLlamada);
    ventanaLlamada.hidden = true;
    mostrarAviso(" Llamada terminada");
});
// Fin de llamada
// Inicio de cancelar
const ventanaCancelar = document.getElementById("ventanaCancelar");
document.getElementById("botonCancelar").addEventListener("click", function () {
    ventanaCancelar.hidden = false;
});
document.getElementById("botonNoCancelar").addEventListener("click", function () {
    ventanaCancelar.hidden = true;
});
// Fin de cancelar
// Inicio de tecla Escape
document.addEventListener("keydown", function (evento) {
    if (evento.key !== "Escape") return;
    ventanaCancelar.hidden = true;
    chat.hidden = true;
});
// Fin de tecla Escape