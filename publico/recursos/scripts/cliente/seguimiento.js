// Inicio de seleccionar elementos
// Guardamos en variables las partes del HTML que vamos a usar
const tituloEstado = document.getElementById("tituloEstado");
const subtituloEstado = document.getElementById("subtituloEstado");
const tiempoGrande = document.getElementById("tiempoGrande");
const distanciaTexto = document.getElementById("distanciaTexto");
const codigoTexto = document.getElementById("codigoTexto");
const estados = document.querySelectorAll(".estado");
const lineasEstado = document.querySelectorAll(".estado-linea");
const cajaEstados = document.querySelector(".estados");
const rutaFalta = document.getElementById("rutaFalta");
const carro = document.getElementById("carro");
const globoNombre = document.getElementById("globoNombre");
const globoDatos = document.getElementById("globoDatos");
const llegadaTexto = document.getElementById("llegadaTexto");
const llegadaKm = document.getElementById("llegadaKm");
const botonesAccion = document.getElementById("botonesAccion");
const panelChat = document.getElementById("panelChat");
const chatMensajes = document.getElementById("chatMensajes");
const formularioChat = document.getElementById("formularioChat");
const campoMensaje = document.getElementById("campoMensaje");
const entradaFoto = document.getElementById("entradaFoto");
const ventanaLlamada = document.getElementById("ventanaLlamada");
const llamadaEstado = document.getElementById("llamadaEstado");
const ventanaCancelar = document.getElementById("ventanaCancelar");
// Fin de seleccionar elementos
// Inicio de leer lo que viene en el link
// La pagina de confirmacion manda todo despues del ?
const parametros = new URLSearchParams(window.location.search);
parametros.delete("r"); // quitamos la ruta de esta pagina para no mandarla repetida a la siguiente
// trae un dato del link, y si no viene usa el de por defecto
function dato(nombre, porDefecto) {
    const valor = parametros.get(nombre);
    return valor && valor.trim() !== "" ? valor : porDefecto;
}
const categoria = dato("categoria", "Plomería");
const problemasDelLink = dato("problema", "Sin problema");
// si eligio varios problemas ("Fuga de agua, Tubería rota") se muestra "Fuga de agua y 1 más"
const listaProblemas = problemasDelLink.split(", ");
const problema = listaProblemas.length > 1 ? listaProblemas[0] + " y " + (listaProblemas.length - 1) + " más" : problemasDelLink;
const tecnico = {
    nombre: dato("tecnico", "Carlos M."),
    foto: dato("foto", "https://i.pravatar.cc/150?img=11"),
    especialidad: dato("especialidad", "Especialista en " + categoria.toLowerCase()),
    calificacion: dato("calificacion", "4.9"),
    servicios: dato("servicios", "128"),
    experiencia: dato("experiencia", "3"),
    minutos: Number(dato("minutos", "4")),
    distancia: Number(dato("distancia", "0")) || Number(dato("minutos", "4")) * 0.25
};
const codigo = dato("codigo", "QF-" + Math.floor(1000 + Math.random() * 9000));
// Fin de leer lo que viene en el link
// Inicio de vehiculo del tecnico
// Cada tecnico tiene un carro segun la primera letra de su nombre (ejemplo)
const vehiculos = [
    { modelo: "Renault Kangoo", placa: "NGP 123" },
    { modelo: "Chevrolet N300", placa: "KLM 482" },
    { modelo: "Suzuki Carry", placa: "TRX 905" },
    { modelo: "Renault Duster", placa: "HJD 317" },
    { modelo: "Kia Picanto", placa: "BQW 650" }
];
const vehiculo = vehiculos[tecnico.nombre.charCodeAt(0) % vehiculos.length];
// Fin de vehiculo del tecnico
// Inicio de mostrar el tecnico
// solo aceptamos fotos de internet (https) o de nuestra carpeta (/)
const fotoSegura = tecnico.foto.startsWith("https://") || tecnico.foto.startsWith("/");
const primerNombre = tecnico.nombre.split(" ")[0];
["fotoTecnico", "chatFoto", "llamadaFoto"].forEach(function (id) {
    if (fotoSegura) document.getElementById(id).src = tecnico.foto;
});
document.getElementById("nombreCorto").textContent = primerNombre;
document.getElementById("nombreTecnico").textContent = tecnico.nombre;
document.getElementById("especialidadTecnico").textContent = tecnico.especialidad;
document.getElementById("calificacionTecnico").textContent = tecnico.calificacion;
document.getElementById("serviciosTecnico").textContent = tecnico.servicios;
document.getElementById("experienciaTecnico").textContent = "+" + tecnico.experiencia + " años exp.";
document.getElementById("vehiculoTexto").textContent = vehiculo.modelo;
document.getElementById("placaTexto").textContent = vehiculo.placa;
document.getElementById("chatNombre").textContent = tecnico.nombre;
document.getElementById("llamadaNombre").textContent = tecnico.nombre;
globoNombre.textContent = tecnico.nombre;
codigoTexto.textContent = codigo;
// Fin de mostrar el tecnico
// Inicio de cambiar estado
// 0 = confirmada, 1 = en camino, 2 = llegando, 3 = en proceso
function cambiarEstado(numero) {
    estados.forEach(function (estado, posicion) {
        estado.classList.toggle("hecho", posicion < numero);
        estado.classList.toggle("activo", posicion === numero);
    });
    lineasEstado.forEach(function (linea, posicion) {
        linea.classList.toggle("hecha", posicion < numero);
    });
}
// Fin de cambiar estado
// Inicio de mover el carro por la ruta
// La ruta del SVG mide 1000 x 400. Pasamos cada punto a % para el carro
const largoRuta = rutaFalta.getTotalLength();
function ponerCarro(avance) {
    // avance va de 0 (salida) a 1 (llego)
    const recorrido = largoRuta * avance;
    const punto = rutaFalta.getPointAtLength(recorrido);
    carro.style.left = (punto.x / 1000) * 100 + "%";
    carro.style.top = (punto.y / 400) * 100 + "%";
    // la linea azul solo muestra lo que falta:
    // una raya del largo que falta, que empieza donde va el carro
    rutaFalta.style.strokeDasharray = (largoRuta - recorrido) + " " + largoRuta;
    rutaFalta.style.strokeDashoffset = -recorrido;
}
// Fin de mover el carro por la ruta
// Inicio de simulacion del viaje
// Para que se vea, cada minuto de verdad dura 8 segundos aqui
const segundosPorMinuto = 8;
const duracionTotal = tecnico.minutos * segundosPorMinuto; // en segundos
let segundosPasados = 0;
let reloj = null;
function actualizarViaje() {
    const avance = Math.min(segundosPasados / duracionTotal, 1);
    const minutosFaltan = Math.ceil(tecnico.minutos * (1 - avance));
    const kmFaltan = (tecnico.distancia * (1 - avance)).toFixed(1);
    ponerCarro(avance);
    // textos con los minutos y km que faltan
    tiempoGrande.textContent = minutosFaltan + " min";
    distanciaTexto.textContent = "(" + kmFaltan + " km de distancia)";
    llegadaTexto.textContent = minutosFaltan + " min";
    llegadaKm.textContent = "(" + kmFaltan + " km)";
    globoDatos.textContent = minutosFaltan + " min · " + kmFaltan + " km";
    // estados segun cuanto lleva
    if (avance >= 1) {
        llego();
    } else if (minutosFaltan <= 1) {
        cambiarEstado(2);
        subtituloEstado.textContent = "¡Ya casi llega! Prepárate para recibirlo:";
    } else {
        cambiarEstado(1);
    }
}
function llego() {
    clearInterval(reloj);
    cambiarEstado(3);
    tituloEstado.innerHTML = "";
    tituloEstado.append("¡" + primerNombre + " ");
    const neon = document.createElement("span");
    neon.className = "texto-neon";
    neon.textContent = "ya llegó!";
    tituloEstado.appendChild(neon);
    subtituloEstado.textContent = "Tu servicio está en proceso:";
    tiempoGrande.textContent = categoria;
    distanciaTexto.textContent = problema;
    globoDatos.textContent = "Llegó a tu casa";
    llegadaTexto.textContent = "Llegó";
    llegadaKm.textContent = "(0 km)";
    agregarMensaje("¡Ya llegué! Estoy en la puerta ", "tecnico");
    // apenas llega, aparece el boton verde "Ya llegó mi técnico"
    servicioTerminado();
}
// Inicio de servicio terminado
// Cambia el boton de cancelar por uno verde que lleva a la pagina final (finalizado.html)
function servicioTerminado() {
    const botonCancelar = document.getElementById("botonCancelar");
    if (!botonCancelar) return; // si ya habia cancelado, no hacemos nada
    const botonTerminado = document.createElement("a");
    botonTerminado.className = "boton-terminado";
    const datos = new URLSearchParams(window.location.search);
    datos.delete("r"); // quitamos la ruta de esta pagina para no mandarla repetida a la siguiente
    datos.set("codigo", codigo);
    botonTerminado.href = "index.php?r=cliente.finservicio&" + datos.toString();
    botonTerminado.innerHTML = '<i class="fa-solid fa-circle-check"></i> Ya llegó mi técnico';
    botonCancelar.replaceWith(botonTerminado);
}
// Fin de servicio terminado
function arrancarViaje() {
    cambiarEstado(1);
    actualizarViaje();
    reloj = setInterval(function () {
        segundosPasados++;
        actualizarViaje();
    }, 1000);
}
// Fin de simulacion del viaje
// Inicio de chat
// Respuestas automaticas del tecnico (simulado)
const respuestas = [
    "¡Hola! Ya voy en camino ",
    "Perfecto, gracias por avisar.",
    "Listo, llevo todo lo necesario para el trabajo.",
    "Voy un poco de tráfico, pero ya casi llego.",
    "Entendido "
];
let numeroRespuesta = 0;
function horaAhora() {
    return new Date().toLocaleTimeString("es-CO", { hour: "numeric", minute: "2-digit" });
}
// agrega un mensaje de texto (quien = "mio" o "tecnico")
function agregarMensaje(texto, quien) {
    const mensaje = document.createElement("div");
    mensaje.className = "mensaje " + quien;
    mensaje.textContent = texto;
    const hora = document.createElement("span");
    hora.className = "mensaje-hora";
    hora.textContent = horaAhora();
    mensaje.appendChild(hora);
    chatMensajes.appendChild(mensaje);
    chatMensajes.scrollTop = chatMensajes.scrollHeight;
}
// el tecnico "escribe" y responde
function responderTecnico(texto) {
    const escribiendo = document.createElement("div");
    escribiendo.className = "escribiendo";
    escribiendo.innerHTML = "<span></span><span></span><span></span>";
    chatMensajes.appendChild(escribiendo);
    chatMensajes.scrollTop = chatMensajes.scrollHeight;
    setTimeout(function () {
        escribiendo.remove();
        agregarMensaje(texto || respuestas[numeroRespuesta % respuestas.length], "tecnico");
        numeroRespuesta++;
    }, 1500);
}
function abrirChat() {
    panelChat.classList.add("abierto");
    campoMensaje.focus();
}
function cerrarChat() {
    panelChat.classList.remove("abierto");
}
document.getElementById("botonChat").addEventListener("click", abrirChat);
document.getElementById("cerrarChat").addEventListener("click", cerrarChat);
// enviar un mensaje
formularioChat.addEventListener("submit", function (evento) {
    evento.preventDefault();
    const texto = campoMensaje.value.trim();
    if (!texto) return;
    agregarMensaje(texto, "mio");
    campoMensaje.value = "";
    responderTecnico();
});
// primer mensaje del tecnico
agregarMensaje("Hola, soy " + tecnico.nombre + ". Ya recibí tu solicitud de " + problema.toLowerCase() + ".", "tecnico");
// Fin de chat
// Inicio de enviar foto
// La foto se manda por el chat
document.getElementById("botonFoto").addEventListener("click", function () {
    entradaFoto.click();
});
document.getElementById("chatAdjuntar").addEventListener("click", function () {
    entradaFoto.click();
});
entradaFoto.addEventListener("change", function () {
    const archivo = entradaFoto.files[0];
    if (!archivo || !archivo.type.startsWith("image/")) return;
    const mensaje = document.createElement("div");
    mensaje.className = "mensaje mio";
    const imagen = document.createElement("img");
    imagen.src = URL.createObjectURL(archivo);
    imagen.alt = "Foto enviada";
    mensaje.appendChild(imagen);
    chatMensajes.appendChild(mensaje);
    entradaFoto.value = "";
    abrirChat();
    chatMensajes.scrollTop = chatMensajes.scrollHeight;
    responderTecnico("Recibí la foto, gracias. Así llevo lo que necesito 📷");
});
// Fin de enviar foto
// Inicio de llamar
let relojLlamada = null;
document.getElementById("botonLlamar").addEventListener("click", function () {
    ventanaLlamada.hidden = false;
    llamadaEstado.textContent = "Llamando...";
    // a los 2 segundos "contesta" y empieza a contar el tiempo
    let segundos = 0;
    relojLlamada = setTimeout(function () {
        relojLlamada = setInterval(function () {
            segundos++;
            const min = String(Math.floor(segundos / 60)).padStart(2, "0");
            const seg = String(segundos % 60).padStart(2, "0");
            llamadaEstado.textContent = "En llamada · " + min + ":" + seg;
        }, 1000);
    }, 2000);
});
function colgar() {
    clearTimeout(relojLlamada);
    clearInterval(relojLlamada);
    ventanaLlamada.hidden = true;
}
document.getElementById("botonColgar").addEventListener("click", colgar);
// Fin de llamar
// Inicio de cancelar servicio
document.getElementById("botonCancelar").addEventListener("click", function () {
    ventanaCancelar.hidden = false;
});
document.getElementById("botonNoCancelar").addEventListener("click", function () {
    ventanaCancelar.hidden = true;
});
document.getElementById("botonSiCancelar").addEventListener("click", function () {
    ventanaCancelar.hidden = true;
    clearInterval(reloj); // el carro se detiene
    // la pagina cambia a "cancelado"
    tituloEstado.textContent = "Servicio cancelado";
    subtituloEstado.textContent = "Le avisamos a " + tecnico.nombre + " que ya no necesitas el servicio.";
    tiempoGrande.textContent = "";
    distanciaTexto.textContent = "Código " + codigo;
    cajaEstados.classList.add("cancelado");
    globoDatos.textContent = "Servicio cancelado";
    // cambiamos los botones por uno para volver al inicio
    botonesAccion.innerHTML = "";
    const volver = document.createElement("a");
    volver.href = "index.php?r=panel";
    volver.className = "boton-principal";
    volver.innerHTML = '<i class="fa-solid fa-house"></i> Volver al inicio';
    botonesAccion.appendChild(volver);
    cerrarChat();
    // AQUI despues avisas al servidor (con fetch) con el codigo y el motivo:
    // document.getElementById("motivoCancelar").value
});
// Fin de cancelar servicio
// Inicio de botones del mapa
// Hacen brillar al carro o a la casa para encontrarlos rapido
function resaltar(elemento) {
    elemento.animate(
        [{ transform: "scale(1)" }, { transform: "scale(1.35)" }, { transform: "scale(1)" }],
        { duration: 600 }
    );
}
document.getElementById("botonCentrar").addEventListener("click", function () {
    resaltar(carro.querySelector(".circulo-carro"));
});
document.getElementById("botonMiCasa").addEventListener("click", function () {
    resaltar(document.querySelector(".icono-casa"));
});
// Fin de botones del mapa
// Inicio de cerrar con Escape
document.addEventListener("keydown", function (evento) {
    if (evento.key === "Escape") {
        cerrarChat();
        ventanaCancelar.hidden = true;
        if (!ventanaLlamada.hidden) colgar();
    }
});
// Fin de cerrar con Escape
// Inicio de arrancar la pagina
arrancarViaje();
// Fin de arrancar la pagina