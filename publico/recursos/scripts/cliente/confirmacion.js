// Inicio de seleccionar elementos
// Guardamos en variables las partes del HTML que vamos a usar
const fotoTecnico = document.getElementById("fotoTecnico");
const nombreTecnico = document.getElementById("nombreTecnico");
const especialidadTecnico = document.getElementById("especialidadTecnico");
const calificacionTecnico = document.getElementById("calificacionTecnico");
const serviciosTecnico = document.getElementById("serviciosTecnico");
const llegadaTecnico = document.getElementById("llegadaTecnico");
const iconoCategoriaGrande = document.getElementById("iconoCategoriaGrande");
const iconoCategoria = document.getElementById("iconoCategoria");
const textoCategoria = document.getElementById("textoCategoria");
const textoProblema = document.getElementById("textoProblema");
const textoDescripcion = document.getElementById("textoDescripcion");
const textoDireccion = document.getElementById("textoDireccion");
const textoFecha = document.getElementById("textoFecha");
const textoUrgencia = document.getElementById("textoUrgencia");
const campoIndicaciones = document.getElementById("campoIndicaciones");
const precioEstimado = document.getElementById("precioEstimado");
const botonConfirmar = document.getElementById("botonConfirmar");
const confirmarDetalle = document.getElementById("confirmarDetalle");
const pasoConfirmacion = document.getElementById("pasoConfirmacion");
const ventanaConfirmada = document.getElementById("ventanaConfirmada");
const botonVolver = document.getElementById("botonVolver");
// Fin de seleccionar elementos
// Inicio de leer lo que viene en el link
// La pagina del mapa manda todo despues del ?
const parametros = new URLSearchParams(window.location.search);
parametros.delete("r"); // quitamos la ruta de esta pagina para no mandarla repetida a la siguiente
// trae un dato del link, y si no viene usa el de por defecto
function dato(nombre, porDefecto) {
    const valor = parametros.get(nombre);
    return valor && valor.trim() !== "" ? valor : porDefecto;
}
// revisa que un icono sea un nombre valido de Font Awesome
function iconoValido(nombre, porDefecto) {
    return /^fa-[a-z0-9-]+$/.test(nombre || "") ? nombre : porDefecto;
}
// datos del servicio (vienen desde la pagina de problemas y detalles)
const categoria = dato("categoria", "Plomería");
const problema = dato("problema", "Sin problema");
const iconoCat = iconoValido(parametros.get("iconoCategoria"), "fa-screwdriver-wrench");
const descripcion = dato("descripcion", "Sin descripción");
const direccion = dato("direccion", "Cra. 13 #72-45, Bogotá");
const fecha = dato("fecha", "Lo antes posible");
const urgencia = dato("urgencia", "");
// datos del tecnico (vienen desde el mapa)
const tecnico = {
    nombre: dato("tecnico", "Carlos M."),
    foto: dato("foto", "https://i.pravatar.cc/150?img=11"),
    especialidad: dato("especialidad", "Especialista en " + categoria.toLowerCase()),
    calificacion: dato("calificacion", "4.9"),
    servicios: dato("servicios", "128"),
    minutos: Number(dato("minutos", "4")),
    precio: Number(dato("precio", "80000"))
};
// Fin de leer lo que viene en el link
// Inicio de mostrar el tecnico
// solo aceptamos fotos de internet (https) o de nuestra carpeta (/)
if (tecnico.foto.startsWith("https://") || tecnico.foto.startsWith("/")) {
    fotoTecnico.src = tecnico.foto;
}
fotoTecnico.alt = "Foto de " + tecnico.nombre;
nombreTecnico.textContent = tecnico.nombre;
especialidadTecnico.textContent = tecnico.especialidad;
calificacionTecnico.textContent = tecnico.calificacion;
serviciosTecnico.textContent = tecnico.servicios + " servicios completados";
// llegada: de los minutos que dijo el mapa a 3 minutos mas
llegadaTecnico.textContent = tecnico.minutos + " - " + (tecnico.minutos + 3) + " min";
iconoCategoriaGrande.className = "fa-solid " + iconoCat;
// Fin de mostrar el tecnico
// Inicio de mostrar el servicio
iconoCategoria.className = "fa-solid " + iconoCat;
textoCategoria.textContent = categoria;
textoProblema.textContent = problema;
textoDescripcion.textContent = descripcion;
// Inicio de pedido con varias problematicas
const pedido = Pedido.leer();
if (pedido.length > 0) {
    textoCategoria.textContent = Pedido.textoCategorias(pedido);
    textoProblema.textContent = Pedido.textoCantidad(pedido);
    const listaPedido = document.getElementById("listaPedido");
    Pedido.dibujarLista(listaPedido, pedido);
    listaPedido.hidden = false;
}
// Fin de pedido con varias problematicas
textoDireccion.textContent = direccion;
textoFecha.textContent = fecha;
// el texto de abajo cambia segun la urgencia
if (urgencia === "Emergencia") {
    textoUrgencia.textContent = "Urgencia: Emergencia · El técnico llegará lo más pronto posible";
} else if (urgencia) {
    textoUrgencia.textContent = "Urgencia: " + urgencia;
}
// Fin de mostrar el servicio
// Inicio de precio estimado
// Pone el precio con puntos: 80000 -> $80.000
function formatoPrecio(valor) {
    return "$" + valor.toLocaleString("es-CO");
}
// el maximo es un 25% mas, redondeado a miles de 5.000
const precioMaximo = Math.round((tecnico.precio * 1.25) / 5000) * 5000;
precioEstimado.textContent = formatoPrecio(tecnico.precio) + " – " + formatoPrecio(precioMaximo);
confirmarDetalle.textContent = "Te conectaremos con " + tecnico.nombre;
// Fin de precio estimado
// Inicio de botones editar
// Cada boton tiene data-atras: cuantas paginas vuelve
// 2 = detalles, 3 = problemas
document.querySelectorAll(".boton-editar").forEach(function (boton) {
    boton.addEventListener("click", function () {
        history.go(-Number(boton.dataset.atras));
    });
});
botonVolver.addEventListener("click", function () {
    history.back(); // vuelve al mapa
});
// Fin de botones editar
// Inicio de confirmar solicitud
botonConfirmar.addEventListener("click", function () {
    const pagoElegido = document.querySelector('input[name="pago"]:checked').value;
    // el boton se ve cargando un momento, como si enviara
    botonConfirmar.classList.add("cargando");
    botonConfirmar.querySelector(".confirmar-icono i").className = "fa-solid fa-spinner";
    botonConfirmar.querySelector(".confirmar-titulo").textContent = "Confirmando...";
    // Inicio de guardar en la base de datos
    // Manda todo a guardar_solicitud.php y el servidor devuelve el codigo real (QF-0001)
    const datosEnvio = new FormData();
    ["categoria", "problema", "descripcion", "urgencia", "fechaPreferida", "horaPreferida", "idTecnico", "precio"].forEach(function (nombre) {
        datosEnvio.append(nombre, parametros.get(nombre) || "");
    });
    datosEnvio.append("indicaciones", campoIndicaciones.value.trim());
    datosEnvio.append("pago", pagoElegido);
    // el pedido completo: el servidor guarda una solicitud por cada problematica
    if (pedido.length > 0) datosEnvio.append("seleccion", JSON.stringify(pedido));
    datosEnvio.append("_csrf", document.querySelector('meta[name="csrf"]').content);
    fetch("index.php?r=api.solicitud", { method: "POST", body: datosEnvio })
        .then(function (respuesta) { return respuesta.json(); })
        .then(function (r) {
            if (r.ok) {
                mostrarConfirmada(r.codigo, pagoElegido, r.pendientes || []);
            } else {
                errorAlConfirmar(r.mensaje);
            }
        })
        .catch(function () {
            errorAlConfirmar("No se pudo conectar con el servidor");
        });
    // Fin de guardar en la base de datos
});
// Inicio de error al confirmar
// Deja el boton como estaba para que pueda intentar otra vez
function errorAlConfirmar(mensaje) {
    alert(mensaje);
    botonConfirmar.classList.remove("cargando");
    botonConfirmar.querySelector(".confirmar-icono i").className = "fa-solid fa-shield-halved";
    botonConfirmar.querySelector(".confirmar-titulo").textContent = "Confirmar solicitud";
}
// Fin de error al confirmar
// Inicio de mostrar solicitud confirmada
function mostrarConfirmada(codigo, pagoElegido, pendientes) {
    // llenamos la ventana
    document.getElementById("ventanaTecnico").textContent = tecnico.nombre;
    document.getElementById("codigoSolicitud").textContent = codigo;
    document.getElementById("ventanaServicio").textContent = pedido.length > 0 ? Pedido.textoCategorias(pedido) + " · " + Pedido.textoCantidad(pedido) : categoria + " · " + problema;
    // problematicas que el tecnico no atiende: quedan publicadas para otro tecnico
    const filaPendientes = document.getElementById("filaPendientes");
    filaPendientes.hidden = pendientes.length === 0;
    document.getElementById("ventanaPendientes").textContent = pendientes.join(", ");
    document.getElementById("ventanaLlegada").textContent = llegadaTecnico.textContent;
    document.getElementById("ventanaPago").textContent = pagoElegido;
    // el boton vuelve a la normalidad
    botonConfirmar.classList.remove("cargando");
    botonConfirmar.querySelector(".confirmar-icono i").className = "fa-solid fa-shield-halved";
    botonConfirmar.querySelector(".confirmar-titulo").textContent = "Solicitud confirmada";
    // el ultimo paso queda hecho
    pasoConfirmacion.classList.remove("activo");
    pasoConfirmacion.classList.add("hecho");
    pasoConfirmacion.querySelector("i").className = "fa-solid fa-check";
    // el boton "Seguir mi servicio" lleva todo a la pagina de seguimiento
    const datos = new URLSearchParams(window.location.search);
    datos.delete("r"); // quitamos la ruta de esta pagina para no mandarla repetida a la siguiente
    datos.set("codigo", codigo);
    datos.set("pago", pagoElegido);
    datos.set("indicaciones", campoIndicaciones.value.trim());
    document.getElementById("botonSeguir").href = "index.php?r=cliente.seguimiento&" + datos.toString();
    // mostramos la ventana
    ventanaConfirmada.hidden = false;
}
// Fin de mostrar solicitud confirmada
// Fin de confirmar solicitud
// Inicio de cerrar ventana
// Si toca afuera de la ventana o presiona Escape, se cierra
ventanaConfirmada.addEventListener("click", function (evento) {
    if (evento.target === ventanaConfirmada) {
        ventanaConfirmada.hidden = true;
    }
});
document.addEventListener("keydown", function (evento) {
    if (evento.key === "Escape") {
        ventanaConfirmada.hidden = true;
    }
});
// Fin de cerrar ventana