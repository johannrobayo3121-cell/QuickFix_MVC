// Inicio de datos que llegan de la pagina anterior
// Vienen en la URL desde servicio-en-camino.html. Si abres la pagina sola, usa los de ejemplo
const parametros = new URLSearchParams(window.location.search);
const servicio = {
    codigo: parametros.get("codigo") || "#QF-5128",
    problema: parametros.get("problema") || "Cortocircuito en la cocina",
    cliente: parametros.get("cliente") || "Laura Gómez",
    foto: parametros.get("foto") || "https://i.pravatar.cc/100?img=47",
    direccion: parametros.get("direccion") || "Carrera 9 # 69-24",
    barrio: parametros.get("barrio") || "Quinta Camacho",
    precio: Number(parametros.get("precio")) || 85000
};
const primerNombre = servicio.cliente.split(" ")[0];
// Fin de datos que llegan de la pagina anterior
// Inicio de ayudas
// 85000 -> $85.000
function formatoPrecio(valor) {
    return "$" + Math.round(valor).toLocaleString("es-CO");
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
document.getElementById("codigoServicio").textContent = servicio.codigo;
document.getElementById("problemaBanner").textContent = servicio.problema.toLowerCase();
document.getElementById("clienteBanner").textContent = primerNombre;
document.getElementById("problemaServicio").textContent = servicio.problema;
document.getElementById("fotoCliente").src = servicio.foto;
document.getElementById("fotoCliente").alt = "Foto de " + servicio.cliente;
document.getElementById("nombreCliente").textContent = servicio.cliente;
document.getElementById("direccionCliente").textContent = servicio.direccion + " · " + servicio.barrio;
document.getElementById("clienteCalificar").textContent = primerNombre;
// Fin de llenar la pagina
// Inicio de chips
// Al tocar un chip se prende o se apaga
document.querySelectorAll(".chip").forEach(function (chip) {
    chip.addEventListener("click", function () {
        chip.classList.toggle("activo");
    });
});
// contador de letras de las notas
const notasTrabajo = document.getElementById("notasTrabajo");
notasTrabajo.addEventListener("input", function () {
    document.getElementById("contadorNotas").textContent = notasTrabajo.value.length;
});
// Fin de chips
// Inicio de fotos del trabajo
const entradaFotos = document.getElementById("entradaFotos");
const contenedorFotos = document.getElementById("contenedorFotos");
const agregarFoto = document.getElementById("agregarFoto");
const maximoFotos = 4;
let cantidadFotos = 0;
entradaFotos.addEventListener("change", function () {
    Array.from(entradaFotos.files).forEach(function (archivo) {
        if (cantidadFotos >= maximoFotos) {
            mostrarAviso("Máximo " + maximoFotos + " fotos");
            return;
        }
        if (!archivo.type.startsWith("image/")) return;
        cantidadFotos++;
        // caja con la foto y el boton de quitar
        const caja = document.createElement("div");
        caja.className = "caja-foto";
        const imagen = document.createElement("img");
        imagen.src = URL.createObjectURL(archivo);
        imagen.alt = "Foto del trabajo";
        const quitar = document.createElement("button");
        quitar.className = "quitar-foto";
        quitar.setAttribute("aria-label", "Quitar foto");
        quitar.innerHTML = '<i class="fa-solid fa-xmark"></i>';
        quitar.addEventListener("click", function () {
            URL.revokeObjectURL(imagen.src);
            caja.remove();
            cantidadFotos--;
            agregarFoto.hidden = false;
        });
        caja.appendChild(imagen);
        caja.appendChild(quitar);
        contenedorFotos.insertBefore(caja, agregarFoto);
    });
    // si ya hay 4 se esconde el boton de agregar
    agregarFoto.hidden = cantidadFotos >= maximoFotos;
    entradaFotos.value = "";
});
// Fin de fotos del trabajo
// Inicio de materiales
const listaMateriales = document.getElementById("listaMateriales");
const sinMateriales = document.getElementById("sinMateriales");
// agrega una fila con nombre y precio
function agregarMaterial(nombre, precio) {
    sinMateriales.hidden = true;
    const fila = document.createElement("div");
    fila.className = "fila-material";
    const campoNombre = document.createElement("input");
    campoNombre.type = "text";
    campoNombre.placeholder = "Nombre del material";
    campoNombre.value = nombre;
    const campoPrecio = document.createElement("input");
    campoPrecio.type = "number";
    campoPrecio.placeholder = "Precio";
    campoPrecio.min = "0";
    campoPrecio.step = "500";
    campoPrecio.className = "precio-material";
    campoPrecio.value = precio;
    campoPrecio.addEventListener("input", calcularCobro);
    const quitar = document.createElement("button");
    quitar.className = "quitar-material";
    quitar.setAttribute("aria-label", "Quitar material");
    quitar.innerHTML = '<i class="fa-solid fa-trash-can"></i>';
    quitar.addEventListener("click", function () {
        fila.remove();
        sinMateriales.hidden = listaMateriales.querySelectorAll(".fila-material").length > 0;
        calcularCobro();
    });
    fila.appendChild(campoNombre);
    fila.appendChild(campoPrecio);
    fila.appendChild(quitar);
    listaMateriales.appendChild(fila);
    calcularCobro();
    if (nombre === "") campoNombre.focus();
}
document.querySelectorAll(".sugerencia").forEach(function (boton) {
    boton.addEventListener("click", function () {
        agregarMaterial(boton.dataset.nombre, boton.dataset.precio);
    });
});
document.getElementById("botonAgregarMaterial").addEventListener("click", function () {
    agregarMaterial("", "");
});
// Fin de materiales
// Inicio de calcular cobro
// total = mano de obra + materiales. La comision (10%) solo es sobre la mano de obra
const porcentajeComision = 0.10;
let cobro = { manoObra: servicio.precio, materiales: 0, total: 0, comision: 0, ganancia: 0 };
function calcularCobro() {
    let materiales = 0;
    document.querySelectorAll(".precio-material").forEach(function (campo) {
        materiales += Number(campo.value) || 0;
    });
    cobro.materiales = materiales;
    cobro.total = cobro.manoObra + materiales;
    cobro.comision = Math.round(cobro.manoObra * porcentajeComision);
    cobro.ganancia = cobro.total - cobro.comision;
    document.getElementById("valorManoObra").textContent = formatoPrecio(cobro.manoObra);
    document.getElementById("valorMateriales").textContent = formatoPrecio(materiales);
    document.getElementById("valorTotal").textContent = formatoPrecio(cobro.total);
    document.getElementById("valorComision").textContent = "-" + formatoPrecio(cobro.comision);
    document.getElementById("valorGanancia").textContent = formatoPrecio(cobro.ganancia);
    document.getElementById("valorRecibido").textContent = formatoPrecio(cobro.total);
}
calcularCobro();
// Fin de calcular cobro
// Inicio de calificar al cliente
const botonesEstrella = document.querySelectorAll("#estrellas button");
const textosEstrellas = ["", "Mala experiencia", "Regular", "Buena", "Muy buena", "¡Excelente cliente!"];
let calificacion = 0;
botonesEstrella.forEach(function (boton) {
    boton.addEventListener("click", function () {
        calificacion = Number(boton.dataset.valor);
        botonesEstrella.forEach(function (otro) {
            otro.classList.toggle("encendida", Number(otro.dataset.valor) <= calificacion);
        });
        document.getElementById("textoEstrellas").textContent = textosEstrellas[calificacion];
    });
});
// Fin de calificar al cliente
// Inicio de metodo de pago
// Efectivo: tu confirmas con el check. Digital: se simula que el pago llega a los 3 segundos
const confirmarEfectivo = document.getElementById("confirmarEfectivo");
const casillaEfectivo = document.getElementById("casillaEfectivo");
const esperandoPago = document.getElementById("esperandoPago");
const textoEsperando = document.getElementById("textoEsperando");
const botonFinalizar = document.getElementById("botonFinalizar");
let metodo = "efectivo";
let relojPago = null;
const nombresMetodo = { efectivo: "Efectivo", transferencia: "Nequi / Daviplata", tarjeta: "Tarjeta (app)" };
document.querySelectorAll('input[name="metodo"]').forEach(function (opcion) {
    opcion.addEventListener("change", function () {
        metodo = opcion.value;
        clearTimeout(relojPago);
        if (metodo === "efectivo") {
            confirmarEfectivo.hidden = false;
            esperandoPago.hidden = true;
            botonFinalizar.disabled = !casillaEfectivo.checked;
        } else {
            confirmarEfectivo.hidden = true;
            esperandoPago.hidden = false;
            esperandoPago.classList.remove("recibido");
            textoEsperando.textContent = "Esperando el pago de " + primerNombre + "...";
            botonFinalizar.disabled = true;
            relojPago = setTimeout(function () {
                esperandoPago.classList.add("recibido");
                textoEsperando.textContent = " Pago de " + formatoPrecio(cobro.total) + " recibido";
                botonFinalizar.disabled = false;
                mostrarAviso("💸 " + primerNombre + " te pagó por " + nombresMetodo[metodo]);
            }, 3000);
        }
    });
});
casillaEfectivo.addEventListener("change", function () {
    botonFinalizar.disabled = !casillaEfectivo.checked;
});
// Fin de metodo de pago
// Inicio de finalizar
const ventanaFinal = document.getElementById("ventanaFinal");
botonFinalizar.addEventListener("click", function () {
    // tiene que marcar al menos un trabajo o escribir una nota
    const trabajos = document.querySelectorAll("#chipsTrabajos .chip.activo");
    if (trabajos.length === 0 && notasTrabajo.value.trim().length < 10) {
        mostrarAviso(" Marca qué hiciste o escribe una nota para el cliente");
        document.getElementById("chipsTrabajos").scrollIntoView({ behavior: "smooth", block: "center" });
        return;
    }
    // materiales sin nombre
    const sinNombre = Array.from(document.querySelectorAll(".fila-material input[type='text']")).some(function (campo) {
        return campo.value.trim() === "";
    });
    if (sinNombre) {
        mostrarAviso(" Hay un material sin nombre");
        return;
    }
    // estado pagado
    const pastilla = document.getElementById("estadoPastilla");
    pastilla.classList.add("pagado");
    pastilla.innerHTML = '<i class="fa-solid fa-circle-check"></i> Pagado';
    // el bono sube un servicio
    const serviciosBono = Number(document.getElementById("serviciosBono").textContent) + 1;
    document.getElementById("serviciosBono").textContent = serviciosBono;
    document.getElementById("barraBono").style.width = Math.min(serviciosBono * 10, 100) + "%";
    // llenar la ventana final
    document.getElementById("finalGanancia").textContent = formatoPrecio(cobro.ganancia);
    document.getElementById("finalTotal").textContent = formatoPrecio(cobro.total);
    document.getElementById("finalMetodo").textContent = nombresMetodo[metodo];
    document.getElementById("finalEstrellas").textContent = calificacion > 0 ? "★".repeat(calificacion) : "Sin calificar";
    document.getElementById("finalBono").textContent = serviciosBono >= 10 ? "¡Bono ganado! 🎁" : serviciosBono + " de 10";
    ventanaFinal.hidden = false;
});
// Descargar comprobante: abre imprimir (ahi se puede "Guardar como PDF")
document.getElementById("botonImprimir").addEventListener("click", function () {
    window.print();
});
// Fin de finalizar