// Inicio de aviso flotante
// Muestra un mensajito abajo que se va solo (ej: "Cambios guardados")
const avisoFlotante = document.getElementById("avisoFlotante");
let relojAviso = null;

function mostrarAviso(texto) {
    avisoFlotante.textContent = texto;
    avisoFlotante.classList.add("visible");
    clearTimeout(relojAviso);
    relojAviso = setTimeout(function () {
        avisoFlotante.classList.remove("visible");
    }, 2000);
}
// Fin de aviso flotante


// Inicio de menu del perfil
// Igual que en la pagina de inicio: se abre y se cierra
const perfil = document.getElementById("perfil");
document.getElementById("perfilBoton").addEventListener("click", function (evento) {
    evento.stopPropagation();
    perfil.classList.toggle("abierto");
});
document.addEventListener("click", function (evento) {
    if (!perfil.contains(evento.target)) {
        perfil.classList.remove("abierto");
    }
});
// Fin de menu del perfil


// Inicio de menu lateral en celular
const menuLateral = document.getElementById("menuLateral");
const fondoOscuro = document.getElementById("fondoOscuro");

document.getElementById("botonHamburguesa").addEventListener("click", function () {
    menuLateral.classList.add("abierto");
    fondoOscuro.classList.add("visible");
});
fondoOscuro.addEventListener("click", function () {
    menuLateral.classList.remove("abierto");
    fondoOscuro.classList.remove("visible");
});

document.getElementById("botonSoporte").addEventListener("click", function () {
    mostrarAviso("📞 Te estamos conectando con soporte...");
});
// Fin de menu lateral en celular


// Inicio de pestañas
// Al tocar una pestaña se muestra su panel y se esconden los demas
const pestanas = document.querySelectorAll(".pestana");
const paneles = document.querySelectorAll(".panel");

function abrirPanel(idPanel) {
    pestanas.forEach(function (pestana) {
        pestana.classList.toggle("activa", pestana.dataset.panel === idPanel);
    });
    paneles.forEach(function (panel) {
        panel.classList.toggle("activo", panel.id === idPanel);
    });
}

pestanas.forEach(function (pestana) {
    pestana.addEventListener("click", function () {
        abrirPanel(pestana.dataset.panel);
    });
});

// "Datos de ubicacion" lleva a la pestaña de privacidad
document.querySelectorAll("[data-ir]").forEach(function (boton) {
    boton.addEventListener("click", function () {
        abrirPanel(boton.dataset.ir);
    });
});
// Fin de pestañas
// Inicio de abrir pestaña desde el link
// Si el link trae #panelCuenta, #panelAyuda, etc. abre esa pestaña
function abrirPanelDelLink() {
    const idPanel = window.location.hash.replace("#", "");
    if (idPanel && document.getElementById(idPanel)) {
        abrirPanel(idPanel);
    }
}
abrirPanelDelLink();
window.addEventListener("hashchange", abrirPanelDelLink);
// Fin de abrir pestaña desde el link


// Inicio de tema claro u oscuro
// Solo cambia la seleccion, NO cambia los colores de la pagina
const opcionesTema = document.querySelectorAll(".opcion-tema");
opcionesTema.forEach(function (opcion) {
    opcion.addEventListener("click", function () {
        opcionesTema.forEach(function (otra) {
            otra.classList.remove("elegida");
        });
        opcion.classList.add("elegida");
        mostrarAviso("Tema " + opcion.dataset.tema + " seleccionado");
    });
});
// Fin de tema claro u oscuro


// Inicio de interruptores y selectores
// Todo lo que tiene la clase "guardar" muestra "Cambios guardados" al cambiar
document.querySelectorAll(".guardar").forEach(function (control) {
    if (control.type === "range") return; // la barra tiene su propio codigo abajo
    control.addEventListener("change", function () {
        mostrarAviso("✅ Cambios guardados");
    });
});
// Fin de interruptores y selectores


// Inicio de tamaño del texto
// Solo cambia el texto de al lado, no el tamaño real de la letra
const rangoTamano = document.getElementById("rangoTamano");
const textoTamano = document.getElementById("textoTamano");
const nombresTamano = ["", "Muy pequeño", "Pequeño", "Mediano", "Grande", "Muy grande"];

rangoTamano.addEventListener("input", function () {
    textoTamano.textContent = nombresTamano[rangoTamano.value];
});
rangoTamano.addEventListener("change", function () {
    mostrarAviso("✅ Tamaño: " + nombresTamano[rangoTamano.value]);
});
// Fin de tamaño del texto


// Inicio de restablecer
// Devuelve los interruptores a como estaban al principio (data-defecto)
document.getElementById("botonRestablecer").addEventListener("click", function () {
    document.querySelectorAll("[data-defecto]").forEach(function (control) {
        if (control.type === "checkbox") {
            control.checked = control.dataset.defecto === "true";
        } else {
            control.value = control.dataset.defecto;
        }
    });
    textoTamano.textContent = nombresTamano[rangoTamano.value];

    // el tema vuelve a claro
    opcionesTema.forEach(function (opcion) {
        opcion.classList.toggle("elegida", opcion.dataset.tema === "claro");
    });

    mostrarAviso("🔄 Configuraciones restablecidas");
});
// Fin de restablecer


// Inicio de cerrar sesion
// Pregunta antes de salir. El boton "Sí" cierra la sesion de verdad (formulario POST)
const ventanaCerrar = document.getElementById("ventanaCerrar");

document.getElementById("botonCerrarSesion").addEventListener("click", function () {
    ventanaCerrar.hidden = false;
});
document.getElementById("botonQuedarme").addEventListener("click", function () {
    ventanaCerrar.hidden = true;
});
ventanaCerrar.addEventListener("click", function (evento) {
    if (evento.target === ventanaCerrar) ventanaCerrar.hidden = true;
});
// Fin de cerrar sesion


// Inicio de otros botones
document.getElementById("botonGuardarCuenta").addEventListener("click", function () {
    mostrarAviso(" Datos de la cuenta guardados");
});
document.getElementById("botonDescargarDatos").addEventListener("click", function () {
    mostrarAviso(" Te enviaremos tus datos al correo");
});
document.getElementById("botonContactar").addEventListener("click", function () {
    mostrarAviso(" Te estamos conectando con soporte...");
});
// Fin de otros botones


// Inicio de tecla Escape
document.addEventListener("keydown", function (evento) {
    if (evento.key === "Escape") {
        ventanaCerrar.hidden = true;
        perfil.classList.remove("abierto");
    }
});
// Fin de tecla Escape