// Inicio de seleccionar elementos
// Guardamos en variables las partes del HTML que vamos a usar
const formulario = document.getElementById("formulario");
const secciones = document.querySelectorAll(".seccion");
const pasos = document.querySelectorAll(".paso");
const itemsProgreso = document.querySelectorAll("#listaProgreso li");
const barraRelleno = document.getElementById("barraRelleno");
const porcentaje = document.getElementById("porcentaje");
const mensajeError = document.getElementById("mensajeError");

const cajasArchivo = document.querySelectorAll(".caja-archivo");
const clave = document.getElementById("clave");
const confirmarClave = document.getElementById("confirmarClave");
const terminos = document.getElementById("terminos");

const pantallaFormulario = document.getElementById("pantallaFormulario");
const pantallaRevision = document.getElementById("pantallaRevision");
const nombreRevision = document.getElementById("nombreRevision");
const botonActualizar = document.getElementById("botonActualizar");
// Fin de seleccionar elementos


// Inicio de ver u ocultar contraseña
// El ojito cambia el campo entre puntos y texto normal
document.querySelectorAll(".ver-clave").forEach(function (boton) {
    boton.addEventListener("click", function () {
        const campo = boton.parentElement.querySelector("input");
        const icono = boton.querySelector("i");
        const estaOculta = campo.type === "password";

        campo.type = estaOculta ? "text" : "password";
        icono.className = estaOculta ? "fa-regular fa-eye-slash" : "fa-regular fa-eye";
    });
});
// Fin de ver u ocultar contraseña


// Inicio de revisar que las contraseñas sean iguales
function revisarClaves() {
    if (confirmarClave.value && confirmarClave.value !== clave.value) {
        confirmarClave.setCustomValidity("Las contraseñas no coinciden");
    } else {
        confirmarClave.setCustomValidity(""); // vacio = todo bien
    }
}
clave.addEventListener("input", revisarClaves);
confirmarClave.addEventListener("input", revisarClaves);
// Fin de revisar que las contraseñas sean iguales


// Inicio de adjuntar archivos
// Cada caja tiene un input escondido. Al tocar la caja se abre para elegir el archivo
const tiposPermitidos = {
    imagen: ["image/jpeg", "image/png"],
    pdf: ["application/pdf"]
};

cajasArchivo.forEach(function (caja) {
    const campoEntrada = caja.querySelector("input[type=file]");
    const vista = caja.querySelector(".archivo-vista");
    const informacion = caja.querySelector(".archivo-info");
    const boton = caja.querySelector(".archivo-boton");

    // guardamos como se veia al principio para poder volver a dejarla igual
    const vistaOriginal = vista.innerHTML;
    const infoOriginal = informacion.textContent;
    const botonOriginal = boton.innerHTML;

    // leemos de data-tipos y data-max que acepta esta caja
    const tipos = caja.dataset.tipos.split(",");
    const maximoMB = Number(caja.dataset.max);

    campoEntrada.addEventListener("change", function () {
        const archivo = campoEntrada.files[0];
        if (!archivo) return;

        // 1. revisamos el tipo de archivo
        const aceptados = [];
        tipos.forEach(function (tipo) {
            aceptados.push.apply(aceptados, tiposPermitidos[tipo]);
        });
        if (!aceptados.includes(archivo.type)) {
            marcarFalta(caja, "Formato no permitido");
            campoEntrada.value = "";
            return;
        }

        // 2. revisamos el peso (1 MB = 1024 x 1024 bytes)
        if (archivo.size > maximoMB * 1024 * 1024) {
            marcarFalta(caja, "Pesa más de " + maximoMB + " MB");
            campoEntrada.value = "";
            return;
        }

        // 3. todo bien: mostramos el archivo
        caja.classList.remove("falta");
        caja.classList.add("cargado");

        if (archivo.type.startsWith("image/")) {
            // si es foto, mostramos la miniatura
            const imagen = document.createElement("img");
            imagen.src = URL.createObjectURL(archivo);
            imagen.alt = "Vista previa";
            vista.innerHTML = "";
            vista.appendChild(imagen);
        } else {
            // si es PDF, mostramos el icono de PDF
            vista.innerHTML = '<i class="fa-solid fa-file-pdf"></i>';
        }

        informacion.textContent = acortarNombre(archivo.name) + " · " + pesoBonito(archivo.size);
        boton.innerHTML = '<i class="fa-solid fa-check"></i> Cargado';

        // 4. ponemos la X para quitarlo (si no existe ya)
        if (!caja.querySelector(".quitar-archivo")) {
            const quitar = document.createElement("button");
            quitar.type = "button";
            quitar.className = "quitar-archivo";
            quitar.setAttribute("aria-label", "Quitar archivo");
            quitar.innerHTML = '<i class="fa-solid fa-xmark"></i>';

            quitar.addEventListener("click", function (evento) {
                evento.preventDefault();   // que no abra la ventana de elegir archivo
                evento.stopPropagation();
                campoEntrada.value = "";
                caja.classList.remove("cargado");
                vista.innerHTML = vistaOriginal;
                informacion.textContent = infoOriginal;
                boton.innerHTML = botonOriginal;
                quitar.remove();
                actualizarProgreso();
            });

            caja.appendChild(quitar);
        }

        actualizarProgreso();
    });

    // marca la caja en rojo con un mensaje
    function marcarFalta(cajaMala, texto) {
        cajaMala.classList.add("falta");
        informacion.textContent = texto;
        setTimeout(function () {
            if (!cajaMala.classList.contains("cargado")) {
                informacion.textContent = infoOriginal;
            }
        }, 3000);
    }
});

// "foto_de_mi_cedula_por_delante.jpg" -> "foto_de_mi_ce...jpg"
function acortarNombre(nombre) {
    if (nombre.length <= 22) return nombre;
    return nombre.slice(0, 14) + "..." + nombre.slice(-6);
}

// 1536000 -> "1.5 MB"
function pesoBonito(bytes) {
    if (bytes < 1024 * 1024) return Math.round(bytes / 1024) + " KB";
    return (bytes / (1024 * 1024)).toFixed(1) + " MB";
}
// Fin de adjuntar archivos


// Inicio de revisar si una seccion esta completa
// Una seccion esta completa si todos sus campos obligatorios estan bien
// y todas sus cajas obligatorias tienen archivo
function seccionCompleta(seccion) {
    const campos = seccion.querySelectorAll("input:not([type=file]), select, textarea");
    for (const campo of campos) {
        if (!campo.checkValidity()) return false;
    }

    const cajas = seccion.querySelectorAll(".caja-archivo[data-obligatorio]");
    for (const caja of cajas) {
        if (!caja.classList.contains("cargado")) return false;
    }

    return true;
}
// Fin de revisar si una seccion esta completa


// Inicio de actualizar progreso
// Marca las secciones, los pasos de arriba, la lista y la barra
function actualizarProgreso() {
    let completas = 0;
    let primeraIncompleta = null;

    secciones.forEach(function (seccion) {
        const numero = seccion.dataset.seccion;
        const completa = seccionCompleta(seccion);

        seccion.classList.toggle("completa", completa);
        if (completa) {
            seccion.classList.remove("incompleta");
            completas++;
        } else if (!primeraIncompleta) {
            primeraIncompleta = numero;
        }

        // paso de arriba y lista de la derecha con el mismo numero
        document.querySelector('.paso[data-paso="' + numero + '"]').classList.toggle("hecho", completa);
        const elementoLista = document.querySelector('#listaProgreso li[data-paso="' + numero + '"]');
        elementoLista.classList.toggle("hecho", completa);
        elementoLista.querySelector("i").className = completa ? "fa-solid fa-circle-check" : "fa-regular fa-circle";
    });

    // el paso "activo" es el primero que falta
    pasos.forEach(function (paso) {
        paso.classList.toggle("activo", paso.dataset.paso === primeraIncompleta);
    });

    // barra de progreso
    const total = Math.round((completas / secciones.length) * 100);
    barraRelleno.style.width = total + "%";
    porcentaje.textContent = total + "% completado";

    return completas === secciones.length;
}

// cada vez que escribe o cambia algo, revisamos
formulario.addEventListener("input", actualizarProgreso);
formulario.addEventListener("change", actualizarProgreso);

// al salir de un campo, si esta mal se pone rojo
formulario.querySelectorAll("input:not([type=file]), select").forEach(function (campo) {
    campo.addEventListener("blur", function () {
        const caja = campo.closest(".caja-input");
        if (caja) caja.classList.toggle("error", campo.value !== "" && !campo.checkValidity());
    });
});
// Fin de actualizar progreso


// Inicio de enviar formulario
formulario.addEventListener("submit", function (evento) {
    evento.preventDefault(); // que no recargue la pagina
    revisarClaves();

    if (!actualizarProgreso()) {
        // marcamos en rojo todo lo que falta
        secciones.forEach(function (seccion) {
            seccion.classList.toggle("incompleta", !seccionCompleta(seccion));
        });

        formulario.querySelectorAll("input:not([type=file]), select").forEach(function (campo) {
            const caja = campo.closest(".caja-input");
            if (caja) caja.classList.toggle("error", !campo.checkValidity());
        });

        document.querySelectorAll(".caja-archivo[data-obligatorio]").forEach(function (caja) {
            caja.classList.toggle("falta", !caja.classList.contains("cargado"));
        });

        terminos.closest(".aceptar-terminos").classList.toggle("error", !terminos.checked);

        // mensaje y bajamos a la primera seccion que falta
        mensajeError.textContent = "Te falta completar algunas partes. Revisa lo que está en rojo.";
        mensajeError.classList.add("visible");
        document.querySelector(".seccion.incompleta").scrollIntoView({ behavior: "smooth", block: "center" });
        return;
    }

    // Inicio de enviar a la base de datos
    // todo lleno: lo guardamos y despues mostramos la pantalla de revision
    mensajeError.classList.remove("visible");
    const datos = new FormData();
    ["nombres", "apellidos", "tipoDocumento", "numeroDocumento", "telefono", "correo", "clave", "especialidad", "experiencia", "radio", "descripcion"].forEach(function (id) {
        datos.append(id, document.getElementById(id).value);
    });
    datos.append("_csrf", document.querySelector('meta[name="csrf"]').content);
    fetch("index.php?r=api.registro.tecnico", { method: "POST", body: datos })
        .then(function (respuesta) { return respuesta.json(); })
        .then(function (r) {
            if (!r.ok) {
                mensajeError.textContent = r.mensaje;
                mensajeError.classList.add("visible");
                // si el servidor dice que campo esta mal (correo repetido, etc.) se marca en rojo
                const campoMalo = r.campo ? document.getElementById(r.campo) : null;
                if (campoMalo) {
                    const caja = campoMalo.closest(".caja-input");
                    if (caja) caja.classList.add("error");
                    campoMalo.scrollIntoView({ behavior: "smooth", block: "center" });
                    campoMalo.focus();
                }
                return;
            }
            nombreRevision.textContent = document.getElementById("nombres").value.trim().split(" ")[0];
            pantallaFormulario.hidden = true;
            pantallaRevision.hidden = false;
            window.scrollTo({ top: 0, behavior: "smooth" });
        })
        .catch(function () {
            mensajeError.textContent = "No se pudo conectar con el servidor";
            mensajeError.classList.add("visible");
        });
    // Fin de enviar a la base de datos
});
// Fin de enviar formulario


// Inicio de boton actualizar documentos
// Vuelve al formulario sin borrar lo que ya lleno
botonActualizar.addEventListener("click", function () {
    pantallaRevision.hidden = true;
    pantallaFormulario.hidden = false;
    window.scrollTo({ top: 0, behavior: "smooth" });
});
// Fin de boton actualizar documentos
// Inicio de arrancar la pagina
actualizarProgreso();
// Fin de arrancar la pagina