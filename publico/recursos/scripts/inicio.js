// Inicio de elementos
const encabezado = document.getElementById("encabezado");
const botonMenu = document.getElementById("botonMenu");
const cerrarMenu = document.getElementById("cerrarMenu");
const menuLateral = document.getElementById("menuLateral");
const fondoMenu = document.getElementById("fondoMenu");
// Fin de elementos
// Inicio de abrir y cerrar menu
function abrirMenu() {
menuLateral.classList.add("abierto");
fondoMenu.classList.add("visible");
}
function cerrarMenuLateral() {
menuLateral.classList.remove("abierto");
fondoMenu.classList.remove("visible");
}
botonMenu.addEventListener("click", abrirMenu);
cerrarMenu.addEventListener("click", cerrarMenuLateral);
fondoMenu.addEventListener("click", cerrarMenuLateral);
document.querySelectorAll(".lista-menu a").forEach(function (enlace) {
enlace.addEventListener("click", cerrarMenuLateral);
});
// Fin de abrir y cerrar menu
// Inicio de fondo del encabezado al bajar
window.addEventListener("scroll", function () {
if (window.scrollY > 100) {
encabezado.classList.add("con-fondo");
} else {
encabezado.classList.remove("con-fondo");
}
});
// Fin de fondo del encabezado al bajar
// Inicio de animacion al aparecer
const elementosAnimados = document.querySelectorAll(".fila-servicio, .tarjeta-paso, .final-contenido, .banda-presentacion > *");
elementosAnimados.forEach(function (elemento) {
elemento.classList.add("oculto");
});
const observador = new IntersectionObserver(function (entradas) {
entradas.forEach(function (entrada) {
if (entrada.isIntersecting) {
entrada.target.classList.add("mostrar");
observador.unobserve(entrada.target);
}
});
}, { threshold: 0.2 });
elementosAnimados.forEach(function (elemento) {
observador.observe(elemento);
});
// Fin de animacion al aparecer