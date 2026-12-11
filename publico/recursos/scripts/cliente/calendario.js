// Inicio de seleccionar elementos
const cuadriculaDias = document.getElementById("cuadriculaDias");
const tituloMes = document.getElementById("tituloMes");
const vistaMes = document.getElementById("vistaMes");
const vistaLista = document.getElementById("vistaLista");
const listaDia = document.getElementById("listaDia");
const tituloDia = document.getElementById("tituloDia");
const cantidadDia = document.getElementById("cantidadDia");
const totalDia = document.getElementById("totalDia");
const campoBuscar = document.getElementById("campoBuscar");
const ventanaDetalles = document.getElementById("ventanaDetalles");
const avisoFlotante = document.getElementById("avisoFlotante");
// Fin de seleccionar elementos
// Inicio de solicitudes de ejemplo
// "dias" es cuantos dias antes (-) o despues (+) de hoy fue la solicitud
// Asi el calendario siempre tiene datos sin importar la fecha
// Despues estos datos pueden venir de una base de datos
const datosEjemplo = [
    { dias: -24, hora: "09:00", categoria: "Plomería", icono: "fa-faucet-drip", problema: "Fuga de agua", tecnico: "Carlos M.", foto: 11, precio: 95900, calificacion: 5 },
    { dias: -21, hora: "14:00", categoria: "Electricidad", icono: "fa-bolt", problema: "Enchufes que no funcionan", tecnico: "Andrés R.", foto: 13, precio: 85000, calificacion: 4 },
    { dias: -17, hora: "10:30", categoria: "Cerrajería", icono: "fa-lock", problema: "Cerradura atascada", tecnico: "Juan P.", foto: 14, precio: 0, cancelado: true },
    { dias: -14, hora: "08:00", categoria: "Tecnología", icono: "fa-laptop", problema: "Fallas en redes WiFi", tecnico: "David L.", foto: 15, precio: 70000, calificacion: 5 },
    { dias: -14, hora: "16:00", categoria: "Plomería", icono: "fa-faucet-drip", problema: "Tubería tapada", tecnico: "Carlos M.", foto: 11, precio: 80000, calificacion: 5 },
    { dias: -10, hora: "11:00", categoria: "Electrodomésticos", icono: "fa-jug-detergent", problema: "Nevera que no enfría", tecnico: "Miguel A.", foto: 33, precio: 120000, calificacion: 4 },
    { dias: -6, hora: "15:30", categoria: "Carpintería", icono: "fa-hammer", problema: "Bisagras sueltas o rotas", tecnico: "Andrés R.", foto: 13, precio: 60000, calificacion: 5 },
    { dias: -3, hora: "09:00", categoria: "Infraestructura", icono: "fa-trowel-bricks", problema: "Humedades y filtraciones", tecnico: "David L.", foto: 15, precio: 0, cancelado: true },
    { dias: 0, hora: "09:00", categoria: "Electricidad", icono: "fa-bolt", problema: "Instalación de lámpara", tecnico: "Andrés R.", foto: 13, precio: 35000 },
    { dias: 0, hora: "14:00", categoria: "Plomería", icono: "fa-faucet-drip", problema: "Reparación de fuga de agua", tecnico: "Carlos M.", foto: 11, precio: 50000 },
    { dias: 0, hora: "17:00", categoria: "Servicio largo", icono: "fa-paint-roller", problema: "Pintura de habitación", tecnico: "Juan P.", foto: 14, precio: 70000 },
    { dias: 2, hora: "10:00", categoria: "Electricidad", icono: "fa-bolt", problema: "Revisión de tomacorriente", tecnico: "Andrés R.", foto: 13, precio: 40000 },
    { dias: 4, hora: "15:00", categoria: "Tecnología", icono: "fa-laptop", problema: "Computador lento", tecnico: "David L.", foto: 15, precio: 65000 },
    { dias: 9, hora: "09:00", categoria: "Carpintería", icono: "fa-hammer", problema: "Instalación de muebles", tecnico: "Miguel A.", foto: 33, precio: 150000 }
];
// Fin de solicitudes de ejemplo
// Inicio de armar las solicitudes
// Le ponemos a cada una su fecha real, su estado y su codigo
const hoy = new Date();
hoy.setHours(0, 0, 0, 0);
const horaActual = new Date().getHours();
let solicitudes = datosEjemplo.map(function (dato, posicion) {
    const fecha = new Date(hoy);
    fecha.setDate(hoy.getDate() + dato.dias);
    // el estado sale de la fecha: antes de hoy completado, hoy en curso o programado, despues programado
    let estado = "programado";
    if (dato.cancelado) estado = "cancelado";
    else if (dato.dias < 0) estado = "completado";
    else if (dato.dias === 0) {
        // hoy: si ya paso hace mas de 3 horas esta completado, si empezo hace poco esta en curso
        const horasPasadas = horaActual - Number(dato.hora.split(":")[0]);
        if (horasPasadas >= 3) estado = "completado";
        else if (horasPasadas >= 0) estado = "en-curso";
    }
    return Object.assign({}, dato, {
        fecha: fecha,
        estado: estado,
        codigo: "QF-" + (4800 + posicion * 7),
        pago: ["Efectivo", "Aplicaciones", "Tarjeta"][posicion % 3],
        direccion: "Cra. 13 #72-45, Bogotá"
    });
});
// Fin de armar las solicitudes
// Inicio de solicitudes reales
// El servidor manda las solicitudes del cliente en window.QF_SOLICITUDES.
// window.QF_MOSTRAR_EJEMPLOS es true para las personas de ejemplo (id 1 a 11): ven las reales + las de ejemplo.
// Las personas nuevas solo ven las reales (vacio si todavia no han pedido nada).
const iconosCategoria = { "Plomería": "fa-faucet-drip", "Electricidad": "fa-bolt", "Cerrajería": "fa-lock", "Infraestructura": "fa-trowel-bricks", "Electrodomésticos": "fa-jug-detergent", "Tecnología y redes": "fa-laptop", "Carpintería": "fa-hammer", "Servicio largo": "fa-paint-roller" };
if (Array.isArray(window.QF_SOLICITUDES)) {
    const solicitudesEjemplo = window.QF_MOSTRAR_EJEMPLOS ? solicitudes : [];
    solicitudes = window.QF_SOLICITUDES.map(function (real) {
        const partes = real.fecha.split("-");
        return Object.assign({}, real, {
            fecha: new Date(Number(partes[0]), Number(partes[1]) - 1, Number(partes[2])),
            icono: iconosCategoria[real.categoria] || "fa-screwdriver-wrench",
            pago: "Por confirmar"
        });
    }).concat(solicitudesEjemplo);
}
// Fin de solicitudes reales
// Inicio de ayudas
const nombresEstado = { completado: "Completado", programado: "Programado", "en-curso": "En curso", cancelado: "Cancelado" };
// 80000 -> $80.000
function formatoPrecio(valor) {
    return "$" + valor.toLocaleString("es-CO");
}
// "14:00" -> "2:00 p. m."
function horaBonita(hora) {
    const partes = hora.split(":");
    const fecha = new Date();
    fecha.setHours(partes[0], partes[1]);
    return fecha.toLocaleTimeString("es-CO", { hour: "numeric", minute: "2-digit" });
}
// revisa si dos fechas son el mismo dia
function mismoDia(a, b) {
    return a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
}
// crea una etiqueta HTML con clase y texto (sin innerHTML, mas seguro)
function crear(etiqueta, clase, texto) {
    const elemento = document.createElement(etiqueta);
    if (clase) elemento.className = clase;
    if (texto !== undefined) elemento.textContent = texto;
    return elemento;
}
// pone la primera letra en mayuscula: "octubre de 2026" -> "Octubre de 2026"
function mayuscula(texto) {
    return texto.charAt(0).toUpperCase() + texto.slice(1);
}
// mensajito de abajo que se va solo
let relojAviso = null;
function mostrarAviso(texto) {
    avisoFlotante.textContent = texto;
    avisoFlotante.classList.add("visible");
    clearTimeout(relojAviso);
    relojAviso = setTimeout(function () {
        avisoFlotante.classList.remove("visible");
    }, 2200);
}
// Fin de ayudas
// Inicio de filtros
// Devuelve solo las solicitudes que pasan los interruptores y el buscador
function solicitudesVisibles() {
    const estadosPrendidos = [];
    document.querySelectorAll(".filtro:checked").forEach(function (filtro) {
        estadosPrendidos.push(filtro.value);
    });
    estadosPrendidos.push("en-curso"); // "en curso" siempre se ve
    const texto = campoBuscar.value.toLowerCase().trim();
    return solicitudes.filter(function (s) {
        const coincideTexto = (s.categoria + " " + s.problema + " " + s.tecnico + " " + s.direccion).toLowerCase().includes(texto);
        return estadosPrendidos.includes(s.estado) && coincideTexto;
    });
}
// Fin de filtros
// Inicio de dibujar el calendario
let mesVisible = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
let diaElegido = new Date(hoy);
function dibujarCalendario() {
    cuadriculaDias.innerHTML = "";
    tituloMes.textContent = mayuscula(mesVisible.toLocaleDateString("es-CO", { month: "long", year: "numeric" }));
    // el calendario empieza el lunes de la semana del dia 1
    const inicio = new Date(mesVisible);
    const diaSemana = (inicio.getDay() + 6) % 7; // lunes = 0
    inicio.setDate(inicio.getDate() - diaSemana);
    const visibles = solicitudesVisibles();
    // 6 semanas x 7 dias = 42 cuadros
    for (let i = 0; i < 42; i++) {
        const fecha = new Date(inicio);
        fecha.setDate(inicio.getDate() + i);
        const dia = crear("button", "dia");
        if (fecha.getMonth() !== mesVisible.getMonth()) dia.classList.add("otro-mes");
        if (mismoDia(fecha, hoy)) dia.classList.add("hoy");
        if (mismoDia(fecha, diaElegido)) dia.classList.add("elegido");
        dia.appendChild(crear("span", "numero-dia", fecha.getDate()));
        // solicitudes de ese dia
        const delDia = visibles.filter(function (s) { return mismoDia(s.fecha, fecha); });
        if (delDia.length > 0) {
            // el color de la etiqueta es el estado mas importante del dia
            const orden = ["en-curso", "programado", "completado", "cancelado"];
            const estado = orden.find(function (e) { return delDia.some(function (s) { return s.estado === e; }); });
            const etiqueta = crear("span", "etiqueta-dia " + estado);
            etiqueta.appendChild(crear("i", "punto " + estado));
            etiqueta.append(delDia.length + (delDia.length === 1 ? " servicio" : " servicios"));
            dia.appendChild(etiqueta);
        }
        // al tocar un dia se muestra a la derecha
        dia.addEventListener("click", function () {
            diaElegido = fecha;
            if (fecha.getMonth() !== mesVisible.getMonth()) {
                mesVisible = new Date(fecha.getFullYear(), fecha.getMonth(), 1);
                actualizarTodo();
            } else {
                dibujarCalendario();
                dibujarPanelDia();
            }
        });
        cuadriculaDias.appendChild(dia);
    }
}
// Fin de dibujar el calendario
// Inicio de tarjeta de una solicitud
// Se usa en el panel del dia
function tarjetaSolicitud(s) {
    const tarjeta = crear("div", "solicitud " + s.estado);
    tarjeta.appendChild(crear("p", "solicitud-hora", horaBonita(s.hora)));
    const fila = crear("div", "solicitud-fila");
    const icono = crear("span", "solicitud-icono");
    icono.appendChild(crear("i", "fa-solid " + s.icono));
    const textos = crear("div", "solicitud-textos");
    const titulo = crear("div", "solicitud-titulo", s.problema + " ");
    titulo.appendChild(crear("span", "estado " + s.estado, nombresEstado[s.estado]));
    textos.appendChild(titulo);
    textos.appendChild(crear("span", "", s.categoria + " · " + s.tecnico));
    textos.appendChild(crear("span", "", s.direccion));
    fila.appendChild(icono);
    fila.appendChild(textos);
    fila.appendChild(crear("span", "solicitud-precio", s.estado === "cancelado" ? "--" : formatoPrecio(s.precio)));
    tarjeta.appendChild(fila);
    // botones
    const botones = crear("div", "solicitud-botones");
    const botonDetalles = crear("button", "boton-pequeno azul", "Ver detalles");
    botonDetalles.addEventListener("click", function () {
        abrirDetalles(s);
    });
    botones.appendChild(botonDetalles);
    // el segundo boton cambia segun el estado
    let segundo;
    if (s.estado === "en-curso") {
        segundo = crear("a", "boton-pequeno", "Seguir servicio");
        segundo.href = "index.php?r=cliente.seguimiento&" + new URLSearchParams({ categoria: s.categoria, problema: s.problema, tecnico: s.tecnico, codigo: s.codigo }).toString();
    } else if (s.estado === "programado") {
        segundo = crear("button", "boton-pequeno", "Recordarme");
        segundo.addEventListener("click", function () {
            mostrarAviso("🔔 Te avisaremos antes de las " + horaBonita(s.hora));
        });
    } else {
        segundo = crear("a", "boton-pequeno", "Volver a pedir");
        segundo.href = "index.php?r=panel";
    }
    botones.appendChild(segundo);
    tarjeta.appendChild(botones);
    return tarjeta;
}
// Fin de tarjeta de una solicitud
// Inicio de panel del dia
function dibujarPanelDia() {
    listaDia.innerHTML = "";
    tituloDia.textContent = mayuscula(diaElegido.toLocaleDateString("es-CO", { weekday: "long", day: "numeric", month: "long" }));
    const delDia = solicitudesVisibles().filter(function (s) { return mismoDia(s.fecha, diaElegido); });
    delDia.sort(function (a, b) { return a.hora.localeCompare(b.hora); });
    cantidadDia.textContent = delDia.length + (delDia.length === 1 ? " solicitud" : " solicitudes");
    const total = delDia.reduce(function (suma, s) { return s.estado === "cancelado" ? suma : suma + s.precio; }, 0);
    totalDia.textContent = formatoPrecio(total);
    if (delDia.length === 0) {
        const vacio = crear("div", "dia-vacio");
        vacio.appendChild(crear("i", "fa-regular fa-calendar"));
        vacio.append("No tienes solicitudes este día");
        listaDia.appendChild(vacio);
        return;
    }
    delDia.forEach(function (s) {
        listaDia.appendChild(tarjetaSolicitud(s));
    });
}
// Fin de panel del dia
// Inicio de vista lista
// Todas las solicitudes del mes en una lista
function dibujarLista() {
    vistaLista.innerHTML = "";
    const delMes = solicitudesVisibles().filter(function (s) {
        return s.fecha.getMonth() === mesVisible.getMonth() && s.fecha.getFullYear() === mesVisible.getFullYear();
    });
    delMes.sort(function (a, b) { return a.fecha - b.fecha || a.hora.localeCompare(b.hora); });
    if (delMes.length === 0) {
        vistaLista.appendChild(crear("p", "lista-vacia", "No hay solicitudes en este mes"));
        return;
    }
    delMes.forEach(function (s) {
        const fila = crear("button", "fila-lista");
        const fecha = crear("div", "fecha-lista");
        fecha.appendChild(crear("strong", "", s.fecha.getDate()));
        fecha.appendChild(crear("span", "", s.fecha.toLocaleDateString("es-CO", { month: "short" })));
        const textos = crear("div", "textos-lista");
        textos.appendChild(crear("strong", "", s.problema));
        textos.appendChild(crear("span", "", horaBonita(s.hora) + " · " + s.categoria + " · " + s.tecnico));
        fila.appendChild(fecha);
        fila.appendChild(textos);
        fila.appendChild(crear("span", "estado " + s.estado, nombresEstado[s.estado]));
        fila.addEventListener("click", function () {
            abrirDetalles(s);
        });
        vistaLista.appendChild(fila);
    });
}
// Fin de vista lista
// Inicio de numeros de resumen
// Cuenta todo lo del mes que se esta viendo
function actualizarResumen() {
    const delMes = solicitudes.filter(function (s) {
        return s.fecha.getMonth() === mesVisible.getMonth() && s.fecha.getFullYear() === mesVisible.getFullYear();
    });
    const noCancelados = delMes.filter(function (s) { return s.estado !== "cancelado"; });
    const completados = delMes.filter(function (s) { return s.estado === "completado"; });
    const calificados = delMes.filter(function (s) { return s.calificacion; });
    const gastado = completados.reduce(function (suma, s) { return suma + s.precio; }, 0);
    const promedio = calificados.length ? calificados.reduce(function (suma, s) { return suma + s.calificacion; }, 0) / calificados.length : 0;
    const tecnicos = new Set(noCancelados.map(function (s) { return s.tecnico; }));
    document.getElementById("totalServicios").textContent = noCancelados.length;
    document.getElementById("totalGastado").textContent = formatoPrecio(gastado);
    document.getElementById("promedioCalificacion").textContent = promedio ? promedio.toFixed(1) + " ★" : "--";
    document.getElementById("totalTecnicos").textContent = tecnicos.size;
    document.getElementById("nombreMesResumen").textContent = mayuscula(mesVisible.toLocaleDateString("es-CO", { month: "long", year: "numeric" }));
    document.getElementById("resumenCompletados").textContent = completados.length;
    document.getElementById("resumenCancelados").textContent = delMes.length - noCancelados.length;
    // la categoria que mas se repite
    const conteo = {};
    noCancelados.forEach(function (s) { conteo[s.categoria] = (conteo[s.categoria] || 0) + 1; });
    const masPedido = Object.keys(conteo).sort(function (a, b) { return conteo[b] - conteo[a]; })[0];
    document.getElementById("resumenMasPedido").textContent = masPedido || "--";
}
// Fin de numeros de resumen
// Inicio de proximos servicios
// Los 3 programados mas cercanos (sin importar el mes que se vea)
function dibujarProximos() {
    const lista = document.getElementById("listaProximos");
    lista.innerHTML = "";
    const proximos = solicitudes.filter(function (s) { return s.estado === "programado"; }).sort(function (a, b) { return a.fecha - b.fecha; }).slice(0, 3);
    if (proximos.length === 0) {
        lista.appendChild(crear("li", "", "No tienes servicios programados"));
        return;
    }
    proximos.forEach(function (s) {
        const fila = crear("li");
        fila.appendChild(crear("i", "punto programado"));
        fila.appendChild(crear("span", "", s.fecha.toLocaleDateString("es-CO", { day: "numeric", month: "short" }) + " · " + horaBonita(s.hora)));
        fila.appendChild(crear("strong", "", s.problema));
        lista.appendChild(fila);
    });
}
// Fin de proximos servicios
// Inicio de ventana de detalles
function abrirDetalles(s) {
    document.getElementById("detalleIcono").innerHTML = "";
    document.getElementById("detalleIcono").appendChild(crear("i", "fa-solid " + s.icono));
    document.getElementById("detalleProblema").textContent = s.problema;
    document.getElementById("detalleCategoria").textContent = s.categoria;
    const estado = document.getElementById("detalleEstado");
    estado.className = "estado " + s.estado;
    estado.textContent = nombresEstado[s.estado];
    document.getElementById("detalleFoto").src = "https://i.pravatar.cc/100?img=" + s.foto;
    document.getElementById("detalleTecnico").textContent = s.tecnico;
    document.getElementById("detalleCalificacion").textContent = s.calificacion ? "Le diste " + "★".repeat(s.calificacion) : "Sin calificar";
    document.getElementById("detalleCodigo").textContent = s.codigo;
    document.getElementById("detalleFecha").textContent = s.fecha.toLocaleDateString("es-CO", { weekday: "short", day: "numeric", month: "short" }) + " · " + horaBonita(s.hora);
    document.getElementById("detalleDireccion").textContent = s.direccion;
    document.getElementById("detallePago").textContent = s.pago;
    document.getElementById("detallePrecio").textContent = s.estado === "cancelado" ? "Cancelado" : formatoPrecio(s.precio);
    ventanaDetalles.hidden = false;
}
function cerrarDetalles() {
    ventanaDetalles.hidden = true;
}
document.getElementById("cerrarVentana").addEventListener("click", cerrarDetalles);
ventanaDetalles.addEventListener("click", function (evento) {
    if (evento.target === ventanaDetalles) cerrarDetalles();
});
document.getElementById("botonComprobante").addEventListener("click", function () {
    mostrarAviso("📄 Comprobante enviado a tu correo");
});
// Fin de ventana de detalles
// Inicio de botones del calendario
document.getElementById("mesAnterior").addEventListener("click", function () {
    mesVisible = new Date(mesVisible.getFullYear(), mesVisible.getMonth() - 1, 1);
    actualizarTodo();
});
document.getElementById("mesSiguiente").addEventListener("click", function () {
    mesVisible = new Date(mesVisible.getFullYear(), mesVisible.getMonth() + 1, 1);
    actualizarTodo();
});
document.getElementById("botonHoy").addEventListener("click", function () {
    mesVisible = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
    diaElegido = new Date(hoy);
    actualizarTodo();
});
// Mes o Lista
document.querySelectorAll(".vista").forEach(function (boton) {
    boton.addEventListener("click", function () {
        document.querySelectorAll(".vista").forEach(function (otro) { otro.classList.remove("activa"); });
        boton.classList.add("activa");
        const esLista = boton.dataset.vista === "lista";
        vistaMes.hidden = esLista;
        vistaLista.hidden = !esLista;
    });
});
// Interruptores de filtros y buscador
document.querySelectorAll(".filtro").forEach(function (filtro) {
    filtro.addEventListener("change", actualizarTodo);
});
campoBuscar.addEventListener("input", actualizarTodo);
// Fin de botones del calendario
// Inicio de menu del perfil y menu en celular
const perfil = document.getElementById("perfil");
document.getElementById("perfilBoton").addEventListener("click", function (evento) {
    evento.stopPropagation();
    perfil.classList.toggle("abierto");
});
document.addEventListener("click", function (evento) {
    if (!perfil.contains(evento.target)) perfil.classList.remove("abierto");
});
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
    mostrarAviso(" Te estamos conectando con soporte...");
});
document.addEventListener("keydown", function (evento) {
    if (evento.key === "Escape") {
        cerrarDetalles();
        perfil.classList.remove("abierto");
    }
});
// Fin de menu del perfil y menu en celular
// Inicio de arrancar la pagina
function actualizarTodo() {
    dibujarCalendario();
    dibujarPanelDia();
    dibujarLista();
    actualizarResumen();
}
actualizarTodo();
dibujarProximos();
// Fin de arrancar la pagina