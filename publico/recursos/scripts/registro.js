// Inicio de localidades y barrios desde la base de datos
const selectorDeLocalidad = document.getElementById('localidad');
const selectorDeBarrio = document.getElementById('barrio');
fetch('index.php?r=api.localidades')
    .then(respuesta => respuesta.json())
    .then(r => r.datos.forEach(l => selectorDeLocalidad.add(new Option(l.nombre, l.id))));
// Al cambiar la localidad se cargan sus barrios
selectorDeLocalidad.addEventListener('change', () => {
    selectorDeBarrio.innerHTML = '<option value="" selected disabled>Selecciona tu barrio</option>';
    fetch('index.php?r=api.barrios&localidad=' + encodeURIComponent(selectorDeLocalidad.value))
        .then(respuesta => respuesta.json())
        .then(r => r.datos.forEach(b => selectorDeBarrio.add(new Option(b.nombre, b.id))));
});
// Fin de localidades y barrios desde la base de datos
/* VER / OCULTAR CONTRASEÑA */
const ojoAbierto = `<i class="bx bx-eye"></i>`;
const ojoCerrado = `<i class="bx bx-eye-slash"></i>`;

document.querySelectorAll('.ver-clave').forEach(boton => {
    boton.innerHTML = ojoAbierto;
    boton.addEventListener('click', () => {
        const campoEntrada = boton.parentElement.querySelector('input');
        const oculta = campoEntrada.type === 'password';
        campoEntrada.type = oculta ? 'text' : 'password';
        boton.innerHTML = oculta ? ojoCerrado : ojoAbierto;
        boton.setAttribute('aria-label', oculta ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
});

/* SOLO NÚMEROS Y FORMATO DEL TELÉFONO */
['documento', 'edad'].forEach(id => {
    document.getElementById(id).addEventListener('input', e => {
        e.target.value = e.target.value.replace(/\D/g, '');
    });
});

const telefono = document.getElementById('telefono');
telefono.addEventListener('input', () => {
    const n = telefono.value.replace(/\D/g, '').slice(0, 10);
    telefono.value = [n.slice(0, 3), n.slice(3, 6), n.slice(6)].filter(Boolean).join(' ');
});

/* BOTÓN DE UBICACIÓN ACTUAL */
const botonUbicacion = document.getElementById('boton-ubicacion');
const direccion = document.getElementById('direccion');

botonUbicacion.addEventListener('click', () => {
    if (!navigator.geolocation) {
        mostrarAviso('Tu navegador no permite obtener la ubicación');
        return;
    }
    botonUbicacion.classList.add('cargando');
    navigator.geolocation.getCurrentPosition(
        pos => {
            botonUbicacion.classList.remove('cargando');
            const { latitude, longitude } = pos.coords;
            direccion.value = `Mi ubicación (${latitude.toFixed(5)}, ${longitude.toFixed(5)})`;
            limpiarError(direccion);
        },
        () => {
            botonUbicacion.classList.remove('cargando');
            mostrarAviso('No se pudo obtener tu ubicación');
        }
    );
});

/* VALIDACIÓN */
const formularioRegistro = document.getElementById('formulario-registro');
const terminos = document.getElementById('terminos');
const errorTerminos = document.getElementById('error-terminos');

function ponerError(campoEntrada, mensaje) {
    const campo = campoEntrada.closest('.campo');
    campo.classList.add('error');
    campo.dataset.error = mensaje;
}
function limpiarError(campoEntrada) {
    const campo = campoEntrada.closest('.campo');
    campo.classList.remove('error');
    delete campo.dataset.error;
}

// Al escribir o cambiar un campo, se quita su error
formularioRegistro.querySelectorAll('input, select').forEach(elemento => {
    if (elemento.closest('.campo')) {
        elemento.addEventListener('input', () => limpiarError(elemento));
        elemento.addEventListener('change', () => limpiarError(elemento));
    }
});
terminos.addEventListener('change', () => errorTerminos.textContent = '');

const reglas = [
    { id: 'nombre',    ok: v => v.trim().split(/\s+/).length >= 2, msg: 'Nombre y apellido' },
    { id: 'edad',      ok: v => +v >= 18 && +v <= 100,              msg: 'Debes ser mayor de 18' },
    { id: 'documento', ok: v => v.length >= 6,                      msg: 'Documento no válido' },
    { id: 'correo',    ok: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v), msg: 'Correo no válido' },
    { id: 'telefono',  ok: v => v.replace(/\D/g, '').length === 10, msg: 'Deben ser 10 dígitos' },
    { id: 'genero',    ok: v => v !== '',                           msg: 'Selecciona uno' },
    { id: 'direccion', ok: v => v.trim().length >= 5,               msg: 'Escribe tu dirección' },
    { id: 'localidad', ok: v => v !== '',                           msg: 'Selecciona tu localidad' },
    { id: 'barrio',    ok: v => v !== '',                           msg: 'Selecciona tu barrio' },
    { id: 'clave',     ok: v => v.length >= 8,                      msg: 'Mínimo 8 caracteres' },
    { id: 'clave2',    ok: v => v === document.getElementById('clave').value && v !== '', msg: 'No coinciden' }
];

formularioRegistro.addEventListener('submit', e => {
    e.preventDefault();
    let primero = null;

    reglas.forEach(r => {
        const elemento = document.getElementById(r.id);
        if (!r.ok(elemento.value || '')) {
            ponerError(elemento, r.msg);
            if (!primero) primero = elemento;
        } else {
            limpiarError(elemento);
        }
    });

    if (!terminos.checked) {
        errorTerminos.textContent = 'Debes aceptar los términos para continuar';
        if (!primero) primero = terminos;
    }

    if (primero) {
        primero.focus();
        mostrarAviso('Revisa los campos marcados en rojo');
        return;
    }

    // Inicio de enviar a la base de datos
    const botonEnviar = formularioRegistro.querySelector('[type="submit"]');
    if (botonEnviar) botonEnviar.disabled = true;
    const datos = new FormData();
    ['nombre', 'documento', 'correo', 'telefono', 'direccion', 'barrio', 'clave'].forEach(id => {
        datos.append(id, document.getElementById(id).value);
    });
    datos.append('_csrf', document.querySelector('meta[name="csrf"]').content);
    fetch('index.php?r=api.registro', { method: 'POST', body: datos })
        .then(respuesta => respuesta.json())
        .then(r => {
            mostrarAviso(r.mensaje);
            // si el servidor dice que campo esta mal (correo repetido, etc.) se marca en rojo
            if (!r.ok && r.campo && document.getElementById(r.campo)) {
                ponerError(document.getElementById(r.campo), r.mensaje);
                document.getElementById(r.campo).focus();
            }
            if (r.ok) {
                formularioRegistro.reset();
                setTimeout(() => window.location.href = 'index.php?r=ingreso', 1500);
            }
        })
        .catch(() => mostrarAviso('No se pudo conectar con el servidor'))
        .finally(() => { if (botonEnviar) botonEnviar.disabled = false; });
    // Fin de enviar a la base de datos
});
/* AVISO FLOTANTE */
const aviso = document.getElementById('aviso');
let tiempoAviso;
function mostrarAviso(texto) {
    aviso.textContent = texto;
    aviso.classList.add('visible');
    clearTimeout(tiempoAviso);
    tiempoAviso = setTimeout(() => aviso.classList.remove('visible'), 3000);
}