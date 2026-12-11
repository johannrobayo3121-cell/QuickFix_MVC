// Inicio de mostrar campos segun el tipo de cuenta
// Cliente pide direccion, tecnico pide especialidad y administrador pide cargo
const opcionesTipo = document.querySelectorAll('input[name="rol"]');
const gruposRol = document.querySelectorAll(".datos-rol");
function mostrarGrupo() {
    const elegido = document.querySelector('input[name="rol"]:checked');
    const rol = elegido ? elegido.value : "1";
    gruposRol.forEach(function (grupo) {
        const visible = grupo.dataset.rol === rol;
        grupo.hidden = !visible;
        // los campos ocultos no se validan ni se envian como obligatorios
        grupo.querySelectorAll("input, select").forEach(function (campo) {
            campo.disabled = !visible;
        });
    });
    document.querySelector('[data-rol="1"] [name="direccion"]').required = rol === "1";
    document.getElementById("selectorBarrio").required = rol === "1";
    document.querySelector('[data-rol="2"] [name="categoria"]').required = rol === "2";
}
opcionesTipo.forEach(function (opcion) {
    opcion.addEventListener("change", mostrarGrupo);
});
mostrarGrupo();
// Fin de mostrar campos segun el tipo de cuenta
// Inicio de barrios segun la localidad (vienen de la base de datos)
const selectorLocalidad = document.getElementById("selectorLocalidad");
const selectorBarrio = document.getElementById("selectorBarrio");
function cargarBarrios(barrioElegido) {
    selectorBarrio.innerHTML = '<option value="">Cargando barrios...</option>';
    if (!selectorLocalidad.value) {
        selectorBarrio.innerHTML = '<option value="">Primero elige la localidad</option>';
        return;
    }
    fetch("index.php?r=api.barrios&localidad=" + encodeURIComponent(selectorLocalidad.value))
        .then(function (respuesta) { return respuesta.json(); })
        .then(function (r) {
            selectorBarrio.innerHTML = '<option value="">Selecciona el barrio</option>';
            r.datos.forEach(function (barrio) {
                const opcion = new Option(barrio.nombre, barrio.id);
                if (String(barrio.id) === String(barrioElegido)) opcion.selected = true;
                selectorBarrio.add(opcion);
            });
        })
        .catch(function () {
            selectorBarrio.innerHTML = '<option value="">No se pudieron cargar los barrios</option>';
        });
}
selectorLocalidad.addEventListener("change", function () { cargarBarrios(""); });
// si el formulario volvio con error, se recupera el barrio que habia elegido
if (selectorLocalidad.value) cargarBarrios(selectorBarrio.dataset.viejo);
// Fin de barrios segun la localidad
// Inicio de solo numeros en documento y telefono
document.querySelectorAll('[name="documento"], [name="telefono"]').forEach(function (campo) {
    campo.addEventListener("input", function () {
        campo.value = campo.value.replace(/\D/g, "");
    });
});
// Fin de solo numeros en documento y telefono
// Inicio de ocultar el mensaje despues de un rato
const mensaje = document.querySelector(".mensaje-resultado");
if (mensaje) {
    setTimeout(function () { mensaje.classList.add("mensaje-oculto"); }, 7000);
}
// Fin de ocultar el mensaje despues de un rato
