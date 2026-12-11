// Inicio de leer lo que viene en el link
// La pagina de seguimiento manda todo despues del ?
const parametros = new URLSearchParams(window.location.search);
parametros.delete("r"); // quitamos la ruta de esta pagina para no mandarla repetida a la siguiente
// trae un dato del link, y si no viene usa el de por defecto
function dato(nombre, porDefecto) {
    const valor = parametros.get(nombre);
    return valor && valor.trim() !== "" ? valor : porDefecto;
}
const categoria = dato("categoria", "Plomería");
const problemasDelLink = dato("problema", "Fuga de agua");
// si eligio varios problemas ("Fuga de agua, Tubería rota") se muestra "Fuga de agua y 1 más"
const listaProblemas = problemasDelLink.split(", ");
const problema = listaProblemas.length > 1 ? listaProblemas[0] + " y " + (listaProblemas.length - 1) + " más" : problemasDelLink;
const direccion = dato("direccion", "Cra. 13 #72-45, Bogotá");
const codigo = dato("codigo", "QF-" + Math.floor(1000 + Math.random() * 9000));
const pago = dato("pago", "Efectivo");
const iconoRecibido = parametros.get("iconoCategoria") || "";
const iconoCat = /^fa-[a-z0-9-]+$/.test(iconoRecibido) ? iconoRecibido : "fa-screwdriver-wrench";
const tecnico = {
    nombre: dato("tecnico", "Carlos M."),
    foto: dato("foto", "https://i.pravatar.cc/150?img=11"),
    especialidad: dato("especialidad", "Especialista en " + categoria.toLowerCase()),
    precio: Number(dato("precio", "80000"))
};
// Fin de leer lo que viene en el link
// Inicio de ayudas
// Pone el precio con puntos: 80000 -> $80.000
function formatoPrecio(valor) {
    return "$" + valor.toLocaleString("es-CO");
}
// Agrega punto final solo si no lo tiene: "Carlos M." no queda "Carlos M.."
function conPunto(texto) {
    return texto.endsWith(".") ? texto : texto + ".";
}
// Muestra un mensajito abajo que se va solo
const avisoFlotante = document.getElementById("avisoFlotante");
let relojAviso = null;
function mostrarAviso(texto) {
    avisoFlotante.textContent = texto;
    avisoFlotante.classList.add("visible");
    clearTimeout(relojAviso);
    relojAviso = setTimeout(function () {
        avisoFlotante.classList.remove("visible");
    }, 2600);
}
// Fin de ayudas
// Inicio de mostrar el resumen
const servicio = categoria + " · " + problema;
const hoy = new Date();
if (tecnico.foto.startsWith("https://") || tecnico.foto.startsWith("/")) {
    document.getElementById("fotoTecnico").src = tecnico.foto;
}
document.getElementById("nombreArriba").textContent = tecnico.nombre;
document.getElementById("servicioArriba").textContent = servicio;
document.getElementById("nombreTecnico").textContent = tecnico.nombre;
document.getElementById("especialidadTecnico").textContent = tecnico.especialidad;
document.getElementById("nombreCalificar").textContent = tecnico.nombre.split(" ")[0];
document.getElementById("codigoTexto").textContent = codigo;
document.getElementById("iconoCategoria").className = "fa-solid " + iconoCat;
document.getElementById("servicioTexto").textContent = servicio;
document.getElementById("direccionTexto").textContent = direccion;
document.getElementById("fechaTexto").textContent =
    hoy.toLocaleDateString("es-CO", { weekday: "short", day: "numeric", month: "short" }) + " · " +
    hoy.toLocaleTimeString("es-CO", { hour: "numeric", minute: "2-digit" });
// duracion de ejemplo: entre 40 y 90 minutos
const minutosTrabajo = 40 + Math.floor(Math.random() * 51);
document.getElementById("duracionTexto").textContent =
    Math.floor(minutosTrabajo / 60) > 0
        ? "1 h " + (minutosTrabajo - 60) + " min"
        : minutosTrabajo + " min";
// garantia: hoy + 30 dias
const finGarantia = new Date();
finGarantia.setDate(finGarantia.getDate() + 30);
document.getElementById("garantiaFecha").textContent =
    finGarantia.toLocaleDateString("es-CO", { day: "numeric", month: "long", year: "numeric" });
// Fin de mostrar el resumen
// Inicio de detalle del pago
// Mano de obra = precio del tecnico. Materiales y tarifa son de ejemplo
const manoObra = tecnico.precio;
const materiales = Math.round((tecnico.precio * 0.15) / 1000) * 1000;
const tarifa = 3900;
let propina = 0;
function actualizarTotal() {
    const total = manoObra + materiales + tarifa + propina;
    document.getElementById("manoObra").textContent = formatoPrecio(manoObra);
    document.getElementById("materiales").textContent = formatoPrecio(materiales);
    document.getElementById("tarifa").textContent = formatoPrecio(tarifa);
    document.getElementById("propinaTexto").textContent = formatoPrecio(propina);
    document.getElementById("filaPropina").hidden = propina === 0;
    document.getElementById("totalTexto").textContent = formatoPrecio(total);
}
actualizarTotal();
// el cuadro del metodo cambia segun lo que eligio en la confirmacion
const metodos = {
    "Efectivo":     { icono: "fa-money-bill-wave",      texto: conPunto("Págale directamente a " + tecnico.nombre) },
    "Aplicaciones": { icono: "fa-mobile-screen-button", texto: "Nequi o Daviplata al 300 123 4567." },
    "Tarjeta":      { icono: "fa-credit-card",          texto: "Paga con el datáfono del técnico." }
};
const metodo = metodos[pago] || metodos["Efectivo"];
document.getElementById("metodoIcono").innerHTML = '<i class="fa-solid ' + metodo.icono + '"></i>';
document.getElementById("metodoTitulo").textContent = pago in metodos ? pago : "Efectivo";
document.getElementById("metodoTexto").textContent = metodo.texto;
// boton "Ya pague"
const botonPagar = document.getElementById("botonPagar");
botonPagar.addEventListener("click", function () {
    botonPagar.classList.add("pagado");
    botonPagar.disabled = true;
    botonPagar.innerHTML = '<i class="fa-solid fa-check-double"></i> Pago registrado';
    mostrarAviso(" Pago registrado. ¡Gracias!");
});
// Fin de detalle del pago
// Inicio de estrellas
const estrellas = document.querySelectorAll(".estrella");
const textoEstrellas = document.getElementById("textoEstrellas");
const botonEnviar = document.getElementById("botonEnviar");
const textos = ["", "Muy malo ", "Malo ", "Regular ", "Bueno ", "¡Excelente! "];
let calificacion = 0;
// prende las estrellas hasta el numero que le pasemos
function pintarEstrellas(numero) {
    estrellas.forEach(function (estrella) {
        estrella.classList.toggle("prendida", Number(estrella.dataset.valor) <= numero);
    });
    textoEstrellas.textContent = numero ? textos[numero] : "Toca una estrella para calificar";
}
estrellas.forEach(function (estrella) {
    const valor = Number(estrella.dataset.valor);
    // al pasar el mouse se ve como quedaria
    estrella.addEventListener("mouseenter", function () {
        pintarEstrellas(valor);
    });
    // al dar clic se queda
    estrella.addEventListener("click", function () {
        calificacion = valor;
        pintarEstrellas(valor);
        botonEnviar.disabled = false;
    });
});
// al sacar el mouse vuelve a la calificacion elegida
document.getElementById("estrellas").addEventListener("mouseleave", function () {
    pintarEstrellas(calificacion);
});
// Fin de estrellas
// Inicio de chips
// Se pueden elegir varios: cada clic prende o apaga
document.querySelectorAll(".chip").forEach(function (chip) {
    chip.addEventListener("click", function () {
        chip.classList.toggle("elegido");
    });
});
// Fin de chips
// Inicio de propina
// Solo se puede elegir una
const opcionesPropina = document.querySelectorAll(".opcion-propina");
opcionesPropina.forEach(function (opcion) {
    opcion.addEventListener("click", function () {
        opcionesPropina.forEach(function (otra) {
            otra.classList.remove("elegida");
        });
        opcion.classList.add("elegida");
        propina = Number(opcion.dataset.valor);
        actualizarTotal(); // el total de la derecha cambia
    });
});
// Fin de propina
// Inicio de enviar calificacion
botonEnviar.addEventListener("click", function () {
    if (!calificacion) return;
    const etiquetas = [];
    document.querySelectorAll(".chip.elegido").forEach(function (chip) {
        etiquetas.push(chip.textContent.trim());
    });
    const comentario = document.getElementById("comentario").value.trim();
    // cambiamos el cuadro de calificar por el de gracias
    document.getElementById("tarjetaCalificar").hidden = true;
    document.getElementById("tarjetaGracias").hidden = false;
    document.getElementById("estrellasFijas").textContent = "★".repeat(calificacion) + "☆".repeat(5 - calificacion);
    document.getElementById("textoGracias").textContent =
        propina > 0
            ? conPunto("Le enviamos tus comentarios y tu propina de " + formatoPrecio(propina) + " a " + tecnico.nombre)
            : conPunto("Le enviamos tus comentarios a " + tecnico.nombre);
    mostrarAviso(" ¡Calificación enviada!");
    // AQUI despues mandas al servidor (con fetch):
    // codigo, calificacion, etiquetas, comentario y propina
    console.log({ codigo, calificacion, etiquetas, comentario, propina });
});
// Fin de enviar calificacion
// Inicio de botones finales
// Descargar comprobante: abre la ventana de imprimir (ahi se puede "Guardar como PDF")
document.getElementById("botonComprobante").addEventListener("click", function () {
    window.print();
});
document.getElementById("enlaceReportar").addEventListener("click", function (evento) {
    evento.preventDefault();
    mostrarAviso(" Te contactaremos para revisar tu caso " + codigo);
});
// Fin de botones finales