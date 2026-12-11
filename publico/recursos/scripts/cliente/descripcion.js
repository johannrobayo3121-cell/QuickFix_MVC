// Inicio de seleccionar elementos
// Guardamos en variables las partes del HTML que vamos a usar
const iconoProblema = document.getElementById("iconoProblema");
const iconoCategoria = document.getElementById("iconoCategoria");
const textoCategoria = document.getElementById("textoCategoria");
const textoProblema = document.getElementById("textoProblema");
const campoDescripcion = document.getElementById("campoDescripcion");
const contadorLetras = document.getElementById("contadorLetras");
const botonCamara = document.getElementById("botonCamara");
const botonSubir = document.getElementById("botonSubir");
const botonAgregar = document.getElementById("botonAgregar");
const entradaCamara = document.getElementById("entradaCamara");
const entradaGaleria = document.getElementById("entradaGaleria");
const galeriaFotos = document.getElementById("galeriaFotos");
const opcionesUrgencia = document.querySelectorAll(".opcion-urgencia");
const opcionesCuando = document.querySelectorAll(".opcion-cuando");
const camposFecha = document.getElementById("camposFecha");
const campoFecha = document.getElementById("campoFecha");
const campoHora = document.getElementById("campoHora");
const textoDireccion = document.getElementById("textoDireccion");
const botonUbicar = document.getElementById("botonUbicar");
const resumenCategoria = document.getElementById("resumenCategoria");
const resumenProblema = document.getElementById("resumenProblema");
const resumenDireccion = document.getElementById("resumenDireccion");
const resumenFecha = document.getElementById("resumenFecha");
const resumenUrgencia = document.getElementById("resumenUrgencia");
const resumenFotos = document.getElementById("resumenFotos");
const botonBuscar = document.getElementById("botonBuscar");
const botonContinuar = document.getElementById("botonContinuar");
const mensajeError = document.getElementById("mensajeError");
const botonVolver = document.getElementById("botonVolver");
// Fin de seleccionar elementos
// AQUI pones la pagina a la que va cuando todo esta lleno
const paginaSiguiente = "index.php?r=cliente.encotec";
// Inicio de leer lo que eligio antes
// La pagina de problemas manda los datos en el link, asi:
const parametros = new URLSearchParams(window.location.search);
parametros.delete("r"); // quitamos la ruta de esta pagina para no mandarla repetida a la siguiente
const categoria = parametros.get("categoria") || "Sin categoría";
const problema = parametros.get("problema") || "Sin problema";
// revisamos que el icono sea un nombre valido de Font Awesome
function iconoValido(nombre, porDefecto) {
    return /^fa-[a-z0-9-]+$/.test(nombre || "") ? nombre : porDefecto;
}
const icono = iconoValido(parametros.get("icono"), "fa-wrench");
const iconoCat = iconoValido(parametros.get("iconoCategoria"), "fa-screwdriver-wrench");
// lo mostramos arriba en la franja azul
textoCategoria.textContent = categoria;
textoProblema.textContent = problema;
iconoProblema.className = "fa-solid " + icono;
iconoCategoria.className = "fa-solid " + iconoCat;
// y en el resumen
resumenCategoria.textContent = categoria;
resumenProblema.textContent = problema;
// Inicio de pedido con varias problematicas
// Si eligio varias problematicas o varios problemas, se muestran agrupados
const pedido = Pedido.leer();
if (pedido.length > 0) {
    Pedido.dibujarLista(document.getElementById("listaPedido"), pedido);
    document.getElementById("cantidadPedido").textContent = Pedido.textoCantidad(pedido);
    textoCategoria.textContent = Pedido.textoCategorias(pedido);
    textoProblema.textContent = Pedido.textoCorto(pedido);
    resumenCategoria.textContent = Pedido.textoCategorias(pedido);
    resumenProblema.textContent = Pedido.textoCorto(pedido);
} else {
    document.querySelector(".bloque-pedido").hidden = true;
}
// Fin de pedido con varias problematicas
// Fin de leer lo que eligio antes
// Inicio de brillo en el resumen
// Hace que el valor que cambio brille un momento
function brillar(elemento) {
    elemento.classList.add("cambio");
    setTimeout(function () {
        elemento.classList.remove("cambio");
    }, 600);
}
// Fin de brillo en el resumen
// Inicio de contador de letras
campoDescripcion.addEventListener("input", function () {
    contadorLetras.textContent = campoDescripcion.value.length + "/500";
});
// Fin de contador de letras
// Inicio de agregar fotos
// Guardamos las fotos en una lista. Maximo 6
const fotos = [];
const maximoFotos = 6;
// los botones abren los inputs escondidos
botonCamara.addEventListener("click", function () {
    entradaCamara.click(); // en celular abre la camara
});
botonSubir.addEventListener("click", function () {
    entradaGaleria.click(); // abre la galeria o las carpetas
});
botonAgregar.addEventListener("click", function () {
    entradaGaleria.click();
});
// cuando el usuario elige fotos
function recibirFotos(campoEntrada) {
    const archivos = Array.from(campoEntrada.files);
    archivos.forEach(function (archivo) {
        if (fotos.length >= maximoFotos) return;           // ya tiene 6
        if (!archivo.type.startsWith("image/")) return;     // no es imagen
        fotos.push(archivo);
    });
    if (archivos.length > 0 && fotos.length >= maximoFotos) {
        mostrarError("Puedes agregar máximo " + maximoFotos + " fotos.");
    }
    campoEntrada.value = ""; // limpiamos para poder elegir la misma foto otra vez
    dibujarFotos();
}
entradaCamara.addEventListener("change", function () {
    recibirFotos(entradaCamara);
});
entradaGaleria.addEventListener("change", function () {
    recibirFotos(entradaGaleria);
});
// pinta las miniaturas en la galeria
function dibujarFotos() {
    // borramos las miniaturas viejas (el cuadro + se queda)
    galeriaFotos.querySelectorAll(".foto-miniatura").forEach(function (miniatura) {
        URL.revokeObjectURL(miniatura.querySelector("img").src);
        miniatura.remove();
    });
    fotos.forEach(function (archivo, posicion) {
        const miniatura = document.createElement("div");
        miniatura.className = "foto-miniatura";
        const imagen = document.createElement("img");
        imagen.src = URL.createObjectURL(archivo);
        imagen.alt = "Foto del problema";
        const botonQuitar = document.createElement("button");
        botonQuitar.className = "quitar-foto";
        botonQuitar.setAttribute("aria-label", "Quitar foto");
        botonQuitar.innerHTML = '<i class="fa-solid fa-xmark"></i>';
        // al tocar la X se quita esa foto
        botonQuitar.addEventListener("click", function () {
            fotos.splice(posicion, 1);
            dibujarFotos();
        });
        miniatura.appendChild(imagen);
        miniatura.appendChild(botonQuitar);
        galeriaFotos.insertBefore(miniatura, botonAgregar);
    });
    // si ya tiene 6, se esconde el cuadro +
    botonAgregar.style.display = fotos.length >= maximoFotos ? "none" : "block";
    // actualizamos el resumen
    resumenFotos.textContent = fotos.length + (fotos.length === 1 ? " foto" : " fotos");
    brillar(resumenFotos);
}
// Fin de agregar fotos
// Inicio de nivel de urgencia
let urgenciaElegida = "";
opcionesUrgencia.forEach(function (opcion) {
    opcion.addEventListener("click", function () {
        // quitamos la seleccion a todas y se la ponemos a la que se toco
        opcionesUrgencia.forEach(function (otra) {
            otra.classList.remove("elegida");
        });
        opcion.classList.add("elegida");
        urgenciaElegida = opcion.dataset.urgencia;
        // en el resumen se ve con su puntico de color
        resumenUrgencia.innerHTML = '<span class="punto ' + opcion.dataset.color + '"></span>';
        resumenUrgencia.append(urgenciaElegida);
        brillar(resumenUrgencia);
    });
});
// Fin de nivel de urgencia
// Inicio de cuando necesita el servicio
let cuandoElegido = "";
// la fecha minima es hoy y por defecto ponemos mañana
const hoy = new Date();
const manana = new Date();
manana.setDate(hoy.getDate() + 1);
function fechaParaInput(fecha) {
    const mes = String(fecha.getMonth() + 1).padStart(2, "0");
    const dia = String(fecha.getDate()).padStart(2, "0");
    return fecha.getFullYear() + "-" + mes + "-" + dia;
}
campoFecha.min = fechaParaInput(hoy);
campoFecha.value = fechaParaInput(manana);
// convierte "2026-10-16" y "10:00" en "vie, 16 oct · 10:00 a. m."
function textoFechaProgramada() {
    const partes = campoFecha.value.split("-");
    const fecha = new Date(partes[0], partes[1] - 1, partes[2]);
    const textoDia = fecha.toLocaleDateString("es-CO", { weekday: "short", day: "numeric", month: "short" });
    const horaPartes = campoHora.value.split(":");
    const hora = new Date();
    hora.setHours(horaPartes[0], horaPartes[1]);
    const textoHora = hora.toLocaleTimeString("es-CO", { hour: "numeric", minute: "2-digit" });
    return textoDia + " · " + textoHora;
}
function actualizarFecha() {
    if (cuandoElegido === "ahora") {
        resumenFecha.textContent = "Ahora mismo";
    } else if (cuandoElegido === "hoy") {
        resumenFecha.textContent = "Hoy, " + hoy.toLocaleDateString("es-CO", { day: "numeric", month: "short" });
    } else if (cuandoElegido === "programar") {
        resumenFecha.textContent = campoFecha.value ? textoFechaProgramada() : "Elige una fecha";
    }
    brillar(resumenFecha);
}
opcionesCuando.forEach(function (opcion) {
    opcion.addEventListener("click", function () {
        opcionesCuando.forEach(function (otra) {
            otra.classList.remove("elegida");
        });
        opcion.classList.add("elegida");
        cuandoElegido = opcion.dataset.cuando;
        // la fecha y la hora solo se muestran con "Programar fecha"
        camposFecha.classList.toggle("visible", cuandoElegido === "programar");
        actualizarFecha();
    });
});
// si cambia la fecha o la hora, se actualiza el resumen
campoFecha.addEventListener("change", actualizarFecha);
campoHora.addEventListener("change", actualizarFecha);
// Fin de cuando necesita el servicio
// Inicio de ajustar ubicacion
botonUbicar.addEventListener("click", function () {
    if (!navigator.geolocation) {
        mostrarError("Tu navegador no permite obtener la ubicación.");
        return;
    }
    textoDireccion.textContent = "Buscando tu ubicación...";
    navigator.geolocation.getCurrentPosition(
        // Si la encuentra:
        function (posicion) {
            const latitud = posicion.coords.latitude.toFixed(4);
            const longitud = posicion.coords.longitude.toFixed(4);
            textoDireccion.textContent = "Lat " + latitud + ", Lon " + longitud;
            resumenDireccion.textContent = textoDireccion.textContent + ", Bogotá";
            brillar(resumenDireccion);
        },
        // Si hay un error o no da permiso:
        function () {
            textoDireccion.textContent = "Cra. 13 #72-45";
            mostrarError("No pudimos obtener tu ubicación. Revisa los permisos.");
        }
    );
});
// Fin de ajustar ubicacion
// Inicio de mensaje de error
function mostrarError(texto) {
    mensajeError.textContent = texto;
    mensajeError.classList.add("visible");
}
function ocultarError() {
    mensajeError.classList.remove("visible");
}
// Fin de mensaje de error
// Inicio de enviar solicitud
// Revisa que lo obligatorio este lleno antes de seguir
function enviarSolicitud() {
    if (campoDescripcion.value.trim().length < 10) {
        mostrarError("Describe el problema con al menos 10 letras.");
        campoDescripcion.focus();
        return;
    }
    if (!urgenciaElegida) {
        mostrarError("Elige el nivel de urgencia.");
        return;
    }
    if (!cuandoElegido) {
        mostrarError("Elige cuándo necesitas el servicio.");
        return;
    }
    ocultarError();
    // Inicio de pasar los datos a la siguiente pagina
    // "ahora" y "hoy" usan la fecha y hora actual; "programar" usa lo que eligio
    const ahora = new Date();
    const horaActual = String(ahora.getHours()).padStart(2, "0") + ":" + String(ahora.getMinutes()).padStart(2, "0");
    parametros.set("descripcion", campoDescripcion.value.trim());
    parametros.set("urgencia", urgenciaElegida);
    parametros.set("fecha", resumenFecha.textContent);
    parametros.set("direccion", textoDireccion.textContent);
    parametros.set("fechaPreferida", cuandoElegido === "programar" ? campoFecha.value : fechaParaInput(ahora));
    parametros.set("horaPreferida", cuandoElegido === "programar" && campoHora.value ? campoHora.value : horaActual);
    // Fin de pasar los datos a la siguiente pagina
    if (paginaSiguiente) {
        window.location.href = paginaSiguiente + "&" + parametros.toString();
    } else {
        alert("¡Listo! Buscando técnicos de " + categoria + " para: " + problema);
    }
}
botonBuscar.addEventListener("click", enviarSolicitud);
botonContinuar.addEventListener("click", enviarSolicitud);
// Fin de enviar solicitud
// Inicio de boton volver
// Regresa a la pagina de problemas
botonVolver.addEventListener("click", function () {
    history.back();
});
// Fin de boton volver
// Inicio de direccion del cliente
// Pone la direccion principal que el cliente guardo al registrarse
fetch("index.php?r=api.sesion&rol=1")
    .then(function (respuesta) { return respuesta.json(); })
    .then(function (r) {
        if (!r.ok) {
            window.location.href = "index.php?r=ingreso";
            return;
        }
        if (r.direccion) {
            textoDireccion.textContent = r.direccion;
            resumenDireccion.textContent = r.direccion + ", Bogotá";
        }
    });
// Fin de direccion del cliente
