// INICIO: SELECCIONAR LOS ELEMENTOS DEL HTML
// (guardamos en variables las partes que vamos a usar)
const perfil = document.getElementById("perfil");
const perfilBoton = document.getElementById("perfilBoton");
const menuLateral = document.getElementById("menuLateral");
const botonHamburguesa = document.getElementById("botonHamburguesa");
const fondoOscuro = document.getElementById("fondoOscuro");
const enlacesMenu = document.querySelectorAll(".menu-enlace");
const campoBuscar = document.getElementById("campoBuscar");
const tarjetas = document.querySelectorAll(".tarjeta-categoria");
const sinResultados = document.getElementById("sinResultados");
const botonUbicar = document.getElementById("botonUbicar");
const textoUbicacion = document.getElementById("textoUbicacion");
const botonSoporte = document.getElementById("botonSoporte");
// FIN: SELECCIONAR LOS ELEMENTOS
// INICIO: MENÚ DESPLEGABLE DEL PERFIL
// Al hacer clic en el usuario se abre / cierra el menú
perfilBoton.addEventListener("click", function (evento) {
  evento.stopPropagation(); // evita que el clic llegue al documento
  perfil.classList.toggle("abierto");
});
// Si hace clic en cualquier otra parte, el menú se cierra
document.addEventListener("click", function (evento) {
  if (!perfil.contains(evento.target)) {
    perfil.classList.remove("abierto");
  }
});
// Con la tecla Escape también se cierra
document.addEventListener("keydown", function (evento) {
  if (evento.key === "Escape") {
    perfil.classList.remove("abierto");
    cerrarMenuLateral();
  }
});
// FIN: MENÚ DESPLEGABLE DEL PERFIL
// INICIO: MENÚ LATERAL EN CELULAR (botón hamburguesa)
function abrirMenuLateral() {
  menuLateral.classList.add("abierto");
  fondoOscuro.classList.add("visible");
}
function cerrarMenuLateral() {
  menuLateral.classList.remove("abierto");
  fondoOscuro.classList.remove("visible");
}
botonHamburguesa.addEventListener("click", abrirMenuLateral);
fondoOscuro.addEventListener("click", cerrarMenuLateral);
// FIN: MENÚ LATERAL EN CELULAR
// Al hacer clic en una opción, esa queda resaltada
// INICIO: OPCIÓN ACTIVA DEL MENÚ LATERAL
// Si el link tiene una pagina, deja que vaya. Si es "#", solo lo resalta
enlacesMenu.forEach(function (enlace) {
  enlace.addEventListener("click", function (evento) {
    if (enlace.getAttribute("href") !== "#") return;
    evento.preventDefault();
    enlacesMenu.forEach(function (otro) {
      otro.classList.remove("activo");
    });
    enlace.classList.add("activo");
    cerrarMenuLateral();
  });
});
// FIN: OPCIÓN ACTIVA DEL MENÚ LATERAL
// Mientras escribe, se esconden las tarjetas que no coinciden
campoBuscar.addEventListener("input", function () {
  const textoBuscado = campoBuscar.value.toLowerCase().trim();
  let encontradas = 0;
  tarjetas.forEach(function (tarjeta) {
    // juntamos el nombre y la descripción de la tarjeta
    const contenido = tarjeta.dataset.nombre + " " + tarjeta.innerText.toLowerCase();
    if (contenido.includes(textoBuscado)) {
      tarjeta.classList.remove("oculto");
      encontradas++;
    } else {
      tarjeta.classList.add("oculto");
    }
  });
  // si no hay ninguna, mostramos el mensaje
  sinResultados.style.display = encontradas === 0 ? "block" : "none";
});
// FIN: BUSCADOR DE CATEGORÍAS
// Inicio de elegir varias problematicas
// Cada clic en una tarjeta la marca o la desmarca. La barra de abajo muestra las elegidas
const barraEleccion = document.getElementById("barraEleccion");
const eleccionNumero = document.getElementById("eleccionNumero");
const eleccionTexto = document.getElementById("eleccionTexto");
const eleccionChips = document.getElementById("eleccionChips");
const botonLimpiar = document.getElementById("botonLimpiar");
const botonContinuarEleccion = document.getElementById("botonContinuarEleccion");
function tarjetasElegidas() {
  return Array.from(tarjetas).filter(function (tarjeta) { return tarjeta.classList.contains("seleccionada"); });
}
function actualizarBarra() {
  const elegidas = tarjetasElegidas();
  eleccionNumero.textContent = elegidas.length;
  eleccionTexto.textContent = elegidas.length === 1 ? "problemática elegida" : "problemáticas elegidas";
  eleccionChips.innerHTML = "";
  elegidas.forEach(function (tarjeta) {
    const chip = document.createElement("button");
    chip.type = "button";
    chip.className = "eleccion-chip";
    chip.setAttribute("aria-label", "Quitar " + tarjeta.dataset.categoria);
    const icono = document.createElement("i");
    icono.className = "fa-solid " + tarjeta.dataset.icono;
    const quitar = document.createElement("i");
    quitar.className = "fa-solid fa-xmark";
    chip.append(icono, " " + tarjeta.dataset.categoria + " ", quitar);
    chip.addEventListener("click", function () { cambiarTarjeta(tarjeta); });
    eleccionChips.appendChild(chip);
  });
  barraEleccion.classList.toggle("visible", elegidas.length > 0);
}
function cambiarTarjeta(tarjeta) {
  const elegida = tarjeta.classList.toggle("seleccionada");
  tarjeta.setAttribute("aria-pressed", elegida ? "true" : "false");
  actualizarBarra();
}
tarjetas.forEach(function (tarjeta) {
  tarjeta.addEventListener("click", function () { cambiarTarjeta(tarjeta); });
  tarjeta.addEventListener("keydown", function (evento) {
    if (evento.key === "Enter" || evento.key === " ") {
      evento.preventDefault();
      cambiarTarjeta(tarjeta);
    }
  });
});
botonLimpiar.addEventListener("click", function () {
  tarjetas.forEach(function (tarjeta) {
    tarjeta.classList.remove("seleccionada");
    tarjeta.setAttribute("aria-pressed", "false");
  });
  actualizarBarra();
});
// Continuar lleva a la pagina de problemas con todas las problematicas elegidas
botonContinuarEleccion.addEventListener("click", function () {
  const nombres = tarjetasElegidas().map(function (tarjeta) { return tarjeta.dataset.categoria; });
  if (nombres.length === 0) return;
  Pedido.borrar(); // empieza un pedido nuevo
  window.location.href = botonContinuarEleccion.dataset.enlace + "&categorias=" + encodeURIComponent(nombres.join(","));
});
// Fin de elegir varias problematicas
// INICIO: BOTÓN DE UBICACIÓN ACTUAL
// Pide permiso al navegador para saber dónde está la persona
botonUbicar.addEventListener("click", function () {
  if (!navigator.geolocation) {
    alert("Tu navegador no permite obtener la ubicación.");
    return;
  }
  textoUbicacion.innerText = "Buscando tu ubicación...";
  navigator.geolocation.getCurrentPosition(
    // Si la encuentra:
    function (posicion) {
      const latitud = posicion.coords.latitude.toFixed(4);
      const longitud = posicion.coords.longitude.toFixed(4);
      textoUbicacion.innerText = "Lat " + latitud + ", Lon " + longitud + " · Bogotá";
    },
    // Si hay un error o no da permiso:
    function () {
      textoUbicacion.innerText = "Cra. 13 #72-45, Bogotá";
      alert("No pudimos obtener tu ubicación. Revisa los permisos.");
    }
  );
});
// FIN: BOTÓN DE UBICACIÓN ACTUAL
// INICIO: BOTÓN DE CONTACTAR SOPORTE
botonSoporte.addEventListener("click", function () {
  alert("Te estamos conectando con un agente de soporte...");
});
// FIN: BOTÓN DE CONTACTAR SOPORTE
