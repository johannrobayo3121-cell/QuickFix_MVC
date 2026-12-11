// Inicio de categorias
// Cada categoria tiene su color fijo en las graficas (siempre el mismo, no importa el filtro)
const categorias = {
    "Plomería":          { icono: "fa-faucet-drip",   color: "#2a78d6" },
    "Cerrajería":        { icono: "fa-lock",          color: "#eb6834" },
    "Electricidad":      { icono: "fa-bolt",          color: "#1baf7a" },
    "Infraestructura":   { icono: "fa-trowel-bricks", color: "#eda100" },
    "Electrodomésticos": { icono: "fa-jug-detergent", color: "#e87ba4" },
    "Tecnología":        { icono: "fa-laptop",        color: "#008300" },
    "Carpintería":       { icono: "fa-hammer",        color: "#6250d6" },
    "Servicio largo":    { icono: "fa-paint-roller",  color: "#e34948" }
};
// Fin de categorias
// Inicio de gastos de ejemplo
// "dias" es cuantos dias antes de hoy se hizo el servicio
// Asi siempre hay datos sin importar la fecha. Despues pueden venir de una base de datos
const datosEjemplo = [
    { dias: 0, hora: "09:00", categoria: "Electricidad", problema: "Instalación de lámpara", tecnico: "Andrés R.", precio: 35000, pago: "Efectivo" },
    { dias: 1, hora: "14:00", categoria: "Plomería", problema: "Fuga de agua", tecnico: "Carlos M.", precio: 110000, pago: "Aplicaciones" },
    { dias: 2, hora: "15:15", categoria: "Cerrajería", problema: "Cambio de cerradura por seguridad", tecnico: "Juan P.", precio: 80000, pago: "Tarjeta" },
    { dias: 4, hora: "11:45", categoria: "Electricidad", problema: "Enchufes que no funcionan", tecnico: "Andrés R.", precio: 65000, pago: "Efectivo" },
    { dias: 6, hora: "09:10", categoria: "Plomería", problema: "Tubería tapada", tecnico: "Carlos M.", precio: 50000, pago: "Aplicaciones" },
    { dias: 9, hora: "16:00", categoria: "Tecnología", problema: "Fallas en redes WiFi", tecnico: "David L.", precio: 70000, pago: "Tarjeta" },
    { dias: 12, hora: "10:30", categoria: "Electrodomésticos", problema: "Nevera que no enfría", tecnico: "Miguel A.", precio: 120000, pago: "Efectivo" },
    { dias: 18, hora: "08:00", categoria: "Carpintería", problema: "Bisagras sueltas o rotas", tecnico: "Andrés R.", precio: 60000, pago: "Aplicaciones" },
    { dias: 25, hora: "13:00", categoria: "Plomería", problema: "Problema con sanitario", tecnico: "Luis G.", precio: 65000, pago: "Efectivo" },
    { dias: 33, hora: "10:00", categoria: "Infraestructura", problema: "Humedades y filtraciones", tecnico: "Jorge B.", precio: 150000, pago: "Tarjeta" },
    { dias: 41, hora: "17:00", categoria: "Tecnología", problema: "Computador que no enciende", tecnico: "David L.", precio: 90000, pago: "Aplicaciones" },
    { dias: 55, hora: "09:30", categoria: "Electricidad", problema: "Luces parpadeantes", tecnico: "Felipe C.", precio: 60000, pago: "Efectivo" },
    { dias: 70, hora: "15:00", categoria: "Cerrajería", problema: "Pérdida de llaves", tecnico: "Juan P.", precio: 45000, pago: "Efectivo" },
    { dias: 96, hora: "11:00", categoria: "Electrodomésticos", problema: "Lavadora que no enciende", tecnico: "Miguel A.", precio: 95000, pago: "Tarjeta" },
    { dias: 130, hora: "08:30", categoria: "Infraestructura", problema: "Grietas en paredes o techos", tecnico: "Jorge B.", precio: 150000, pago: "Aplicaciones" },
    { dias: 170, hora: "10:00", categoria: "Servicio largo", problema: "Pintura integral de vivienda", tecnico: "Juan P.", precio: 850000, pago: "Tarjeta" },
    { dias: 220, hora: "14:30", categoria: "Plomería", problema: "Baja presión de agua", tecnico: "Carlos M.", precio: 70000, pago: "Efectivo" },
    { dias: 380, hora: "12:00", categoria: "Carpintería", problema: "Instalación de muebles a medida", tecnico: "Miguel A.", precio: 300000, pago: "Tarjeta" }
];
// Fin de gastos de ejemplo
// Inicio de armar los gastos
// Le ponemos a cada uno su fecha real y como se dividio el cobro
const hoy = new Date();
hoy.setHours(0, 0, 0, 0);
// El servidor manda en window.QF_GASTOS los servicios finalizados de este cliente.
// Personas de ejemplo (id 1 a 11): ven los reales + los de ejemplo. Personas nuevas: solo los reales.
const datosGastos = Array.isArray(window.QF_GASTOS)
    ? window.QF_GASTOS.concat(window.QF_MOSTRAR_EJEMPLOS ? datosEjemplo : [])
    : datosEjemplo;
const gastos = datosGastos.map(function (dato, posicion) {
    let fecha = new Date(hoy);
    if (dato.fecha) {
        const partesFecha = dato.fecha.split("-");
        fecha = new Date(Number(partesFecha[0]), Number(partesFecha[1]) - 1, Number(partesFecha[2]));
    } else {
        fecha.setDate(hoy.getDate() - dato.dias);
    }
    const partes = dato.hora.split(":");
    fecha.setHours(partes[0], partes[1]);
    // division de ejemplo: 75% mano de obra, 20% materiales y el resto tarifa
    const tarifa = 3900;
    const materiales = Math.round((dato.precio - tarifa) * 0.2 / 1000) * 1000;
    return Object.assign({}, dato, {
        fecha: fecha,
        codigo: dato.codigo || "QF-" + (5100 + posicion * 13),
        tarifa: tarifa,
        materiales: materiales,
        manoObra: dato.precio - tarifa - materiales
    });
});
// Fin de armar los gastos
// Inicio de categorias que no estan en la lista
// (por ejemplo "Pintura y acabados"): se les pone un icono y un color general
gastos.forEach(function (gasto) {
    if (!categorias[gasto.categoria]) {
        categorias[gasto.categoria] = { icono: "fa-screwdriver-wrench", color: "#14b8a6" };
    }
});
// Fin de categorias que no estan en la lista
// Inicio de ayudas
// 80000 -> $80.000
function formatoPrecio(valor) {
    return "$" + Math.round(valor).toLocaleString("es-CO");
}
// 80000 -> $80K (para los numeros del eje)
function formatoCorto(valor) {
    if (valor >= 1000000) return "$" + (valor / 1000000).toFixed(1).replace(".0", "") + "M";
    if (valor >= 1000) return "$" + Math.round(valor / 1000) + "K";
    return "$" + valor;
}
function mayuscula(texto) {
    return texto.charAt(0).toUpperCase() + texto.slice(1);
}
// crea una etiqueta HTML con clase y texto
function crear(etiqueta, clase, texto) {
    const elemento = document.createElement(etiqueta);
    if (clase) elemento.className = clase;
    if (texto !== undefined) elemento.textContent = texto;
    return elemento;
}
// mensajito de abajo que se va solo
const avisoFlotante = document.getElementById("avisoFlotante");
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
// Inicio de periodos
// Para cada periodo: desde cuando, hasta cuando, el periodo anterior y como se dividen las barras
const nombresDias = ["Lun", "Mar", "Mié", "Jue", "Vie", "Sáb", "Dom"];
let periodo = "mes";
function calcularPeriodo(tipo) {
    let inicio, fin, inicioAnterior, barras = [];
    if (tipo === "semana") {
        // desde el lunes de esta semana
        inicio = new Date(hoy);
        inicio.setDate(hoy.getDate() - ((hoy.getDay() + 6) % 7));
        fin = new Date(inicio);
        fin.setDate(inicio.getDate() + 7);
        inicioAnterior = new Date(inicio);
        inicioAnterior.setDate(inicio.getDate() - 7);
        nombresDias.forEach(function (nombre, i) {
            const desde = new Date(inicio);
            desde.setDate(inicio.getDate() + i);
            const hasta = new Date(desde);
            hasta.setDate(desde.getDate() + 1);
            barras.push({ nombre: nombre, desde: desde, hasta: hasta, detalle: desde.toLocaleDateString("es-CO", { weekday: "long", day: "numeric", month: "short" }) });
        });
    } else if (tipo === "mes") {
        // del dia 1 al ultimo dia del mes, dividido por semanas
        inicio = new Date(hoy.getFullYear(), hoy.getMonth(), 1);
        fin = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 1);
        inicioAnterior = new Date(hoy.getFullYear(), hoy.getMonth() - 1, 1);
        let desde = new Date(inicio);
        let numero = 1;
        while (desde < fin) {
            let hasta = new Date(desde);
            hasta.setDate(desde.getDate() + 7);
            if (hasta > fin) hasta = new Date(fin);
            const ultimo = new Date(hasta);
            ultimo.setDate(hasta.getDate() - 1);
            barras.push({ nombre: "Sem " + numero, desde: new Date(desde), hasta: hasta, detalle: desde.getDate() + " al " + ultimo.getDate() + " de " + desde.toLocaleDateString("es-CO", { month: "long" }) });
            desde = hasta;
            numero++;
        }
    } else {
        // de enero a diciembre, una barra por mes
        inicio = new Date(hoy.getFullYear(), 0, 1);
        fin = new Date(hoy.getFullYear() + 1, 0, 1);
        inicioAnterior = new Date(hoy.getFullYear() - 1, 0, 1);
        for (let m = 0; m < 12; m++) {
            const desde = new Date(hoy.getFullYear(), m, 1);
            const hasta = new Date(hoy.getFullYear(), m + 1, 1);
            barras.push({ nombre: mayuscula(desde.toLocaleDateString("es-CO", { month: "short" }).replace(".", "")), desde: desde, hasta: hasta, detalle: mayuscula(desde.toLocaleDateString("es-CO", { month: "long", year: "numeric" })) });
        }
    }
    return { inicio: inicio, fin: fin, inicioAnterior: inicioAnterior, barras: barras };
}
// gastos entre dos fechas (sin contar los que todavia no pasan)
function gastosEntre(desde, hasta) {
    const ahora = new Date();
    return gastos.filter(function (g) {
        return g.fecha >= desde && g.fecha < hasta && g.fecha <= ahora;
    });
}
function sumar(lista) {
    return lista.reduce(function (suma, g) { return suma + g.precio; }, 0);
}
// Fin de periodos
// Inicio de tarjetas de resumen
const textosPeriodo = {
    semana: { este: "esta semana", anterior: "la semana pasada", barras: "Gastos por día" },
    mes: { este: "este mes", anterior: "el mes pasado", barras: "Gastos por semana" },
    anio: { este: "este año", anterior: "el año pasado", barras: "Gastos por mes" }
};
function dibujarResumen(lista, anterior) {
    const total = sumar(lista);
    const totalAnterior = sumar(anterior);
    document.getElementById("totalGastado").textContent = formatoPrecio(total);
    document.getElementById("totalServicios").textContent = lista.length;
    document.getElementById("promedio").textContent = formatoPrecio(lista.length ? total / lista.length : 0);
    const masCaro = lista.slice().sort(function (a, b) { return b.precio - a.precio; })[0];
    document.getElementById("masCaro").textContent = masCaro ? "El más alto: " + masCaro.problema : "Sin servicios";
    // comparacion con el periodo anterior
    const comparacion = document.getElementById("comparacion");
    comparacion.innerHTML = "";
    if (totalAnterior === 0) {
        comparacion.textContent = "No hay gastos en " + textosPeriodo[periodo].anterior + " para comparar";
    } else {
        const cambio = Math.round(((total - totalAnterior) / totalAnterior) * 100);
        const flecha = crear("b", cambio > 0 ? "subio" : "", (cambio > 0 ? "↑ " : "↓ ") + Math.abs(cambio) + "% " + (cambio > 0 ? "más" : "menos"));
        comparacion.appendChild(flecha);
        comparacion.append(" que " + textosPeriodo[periodo].anterior);
    }
    // mensaje de abajo
    const titulo = document.getElementById("bannerTitulo");
    const texto = document.getElementById("bannerTexto");
    if (totalAnterior > 0 && total <= totalAnterior) {
        titulo.textContent = "¡Vas por buen camino!";
        texto.textContent = "Gastaste " + formatoPrecio(totalAnterior - total) + " menos que " + textosPeriodo[periodo].anterior + ".";
    } else if (totalAnterior > 0) {
        titulo.textContent = "Tu hogar necesitó más arreglos";
        texto.textContent = "Gastaste " + formatoPrecio(total - totalAnterior) + " más que " + textosPeriodo[periodo].anterior + ". Todos tus servicios tienen 30 días de garantía.";
    } else {
        titulo.textContent = "Tus servicios están protegidos";
        texto.textContent = "Todos los servicios de Quick Fix tienen 30 días de garantía.";
    }
}
// Fin de tarjetas de resumen
// Inicio de grafica de barras
const zonaBarras = document.getElementById("zonaBarras");
const ejeValores = document.getElementById("ejeValores");
const globoDato = document.getElementById("globoDato");
function dibujarBarras(datosPeriodo) {
    zonaBarras.innerHTML = "";
    ejeValores.innerHTML = "";
    document.getElementById("tituloBarras").textContent = textosPeriodo[periodo].barras;
    // total de cada barra
    const valores = datosPeriodo.barras.map(function (b) {
        return { barra: b, lista: gastosEntre(b.desde, b.hasta) };
    });
    valores.forEach(function (v) { v.total = sumar(v.lista); });
    const maximo = Math.max.apply(null, valores.map(function (v) { return v.total; }));
    // el tope del eje redondeado hacia arriba (para que la barra mas alta no toque el techo)
    const paso = maximo > 0 ? Math.pow(10, Math.floor(Math.log10(maximo))) : 10000;
    const tope = Math.max(Math.ceil((maximo * 1.15) / paso) * paso, 40000);
    // 5 lineas de fondo con sus valores
    for (let i = 0; i <= 4; i++) {
        const linea = crear("div", "linea-eje");
        linea.appendChild(crear("span", "", formatoCorto((tope / 4) * i)));
        ejeValores.appendChild(linea);
    }
    valores.forEach(function (v) {
        const columna = crear("div", "columna-barra");
        // solo la barra mas alta lleva el valor encima (para no llenar todo de numeros)
        if (v.total > 0 && v.total === maximo) columna.appendChild(crear("span", "valor-barra", formatoCorto(v.total)));
        const barra = crear("div", "barra");
        barra.style.height = "0%";
        columna.appendChild(barra);
        columna.appendChild(crear("span", "nombre-barra", v.barra.nombre));
        // la barra crece con animacion
        requestAnimationFrame(function () {
            barra.style.height = "calc(" + (v.total / tope) * 100 + "% - " + (v.total === maximo && v.total > 0 ? 20 : 0) + "px)";
        });
        // cuadrito al pasar el mouse
        columna.addEventListener("mousemove", function (evento) {
            globoDato.innerHTML = "";
            globoDato.appendChild(crear("span", "", mayuscula(v.barra.detalle)));
            globoDato.appendChild(crear("strong", "", formatoPrecio(v.total)));
            globoDato.appendChild(crear("span", "", v.lista.length + (v.lista.length === 1 ? " servicio" : " servicios")));
            globoDato.style.left = evento.clientX + "px";
            globoDato.style.top = evento.clientY - 10 + "px";
            globoDato.classList.add("visible");
        });
        columna.addEventListener("mouseleave", function () {
            globoDato.classList.remove("visible");
        });
        zonaBarras.appendChild(columna);
    });
}
// Fin de grafica de barras
// Inicio de grafica de dona
// Se suma cuanto se gasto por categoria y se pinta un pedazo de dona por cada una
function dibujarDona(lista) {
    const dona = document.getElementById("dona");
    const leyenda = document.getElementById("leyendaDona");
    leyenda.innerHTML = "";
    const total = sumar(lista);
    document.getElementById("totalDona").textContent = formatoPrecio(total);
    if (total === 0) {
        dona.style.background = "#e2e8f0";
        leyenda.appendChild(crear("li", "sin-datos", "No hay gastos en este periodo"));
        return;
    }
    // las categorias van en su orden fijo, solo las que tienen gastos
    const porCategoria = Object.keys(categorias).map(function (nombre) {
        return { nombre: nombre, total: sumar(lista.filter(function (g) { return g.categoria === nombre; })) };
    }).filter(function (c) { return c.total > 0; });
    // conic-gradient: cada pedazo va de un porcentaje a otro, con 2px blancos de separacion
    let acumulado = 0;
    const pedazos = [];
    porCategoria.forEach(function (c) {
        const desde = (acumulado / total) * 360;
        acumulado += c.total;
        const hasta = (acumulado / total) * 360;
        const color = categorias[c.nombre].color;
        pedazos.push(color + " " + desde + "deg " + Math.max(desde, hasta - 1) + "deg");
        pedazos.push("#ffffff " + Math.max(desde, hasta - 1) + "deg " + hasta + "deg");
        // fila de la leyenda
        const fila = crear("li");
        const icono = crear("span", "leyenda-icono");
        icono.style.background = color;
        icono.appendChild(crear("i", "fa-solid " + categorias[c.nombre].icono));
        const textos = crear("div", "leyenda-textos");
        textos.appendChild(crear("span", "", c.nombre));
        textos.appendChild(crear("strong", "", formatoPrecio(c.total)));
        fila.appendChild(icono);
        fila.appendChild(textos);
        fila.appendChild(crear("span", "leyenda-porcentaje", Math.round((c.total / total) * 100) + "%"));
        leyenda.appendChild(fila);
    });
    // si solo hay una categoria, la dona va completa sin separacion
    dona.style.background = porCategoria.length === 1 ? categorias[porCategoria[0].nombre].color : "conic-gradient(" + pedazos.join(", ") + ")";
}
// Fin de grafica de dona
// Inicio de lista de servicios
// Cada fila muestra el problema, la fecha, el tecnico y el precio. Al tocarla se abre el detalle
function dibujarLista(lista) {
    const contenedor = document.getElementById("listaServicios");
    contenedor.innerHTML = "";
    document.getElementById("tituloLista").textContent = "Servicios de " + textosPeriodo[periodo].este;
    if (lista.length === 0) {
        contenedor.appendChild(crear("p", "lista-vacia", "No tienes servicios en este periodo"));
        return;
    }
    lista.slice().sort(function (a, b) { return b.fecha - a.fecha; }).forEach(function (g) {
        const fila = crear("button", "fila-servicio");
        // categoria y problema
        const principal = crear("div", "servicio-principal");
        const icono = crear("span", "servicio-icono");
        icono.style.background = categorias[g.categoria].color;
        icono.appendChild(crear("i", "fa-solid " + categorias[g.categoria].icono));
        const textos = crear("div");
        textos.appendChild(crear("strong", "", g.categoria));
        textos.appendChild(crear("span", "", g.problema));
        principal.appendChild(icono);
        principal.appendChild(textos);
        fila.appendChild(principal);
        // fecha, tecnico y metodo de pago
        const fecha = crear("span", "dato-fila");
        fecha.appendChild(crear("i", "fa-regular fa-calendar"));
        fecha.append(g.fecha.toLocaleDateString("es-CO", { day: "numeric", month: "short" }) + ", " + g.fecha.toLocaleTimeString("es-CO", { hour: "numeric", minute: "2-digit" }));
        fila.appendChild(fecha);
        const tecnico = crear("span", "dato-fila dato-tecnico");
        tecnico.appendChild(crear("i", "fa-regular fa-user"));
        tecnico.append(g.tecnico);
        fila.appendChild(tecnico);
        const pago = crear("span", "dato-fila");
        pago.appendChild(crear("i", "fa-regular fa-credit-card"));
        pago.append(g.pago);
        fila.appendChild(pago);
        // precio
        const precio = crear("div", "precio-fila");
        precio.appendChild(crear("strong", "", formatoPrecio(g.precio)));
        precio.appendChild(crear("span", "estado-pagado", "Pagado"));
        fila.appendChild(precio);
        fila.appendChild(crear("i", "fa-solid fa-chevron-right flecha-fila"));
        // detalle del cobro (escondido)
        const detalle = crear("div", "detalle-cobro");
        [["Código", g.codigo], ["Mano de obra", formatoPrecio(g.manoObra)], ["Materiales", formatoPrecio(g.materiales)], ["Tarifa Quick Fix", formatoPrecio(g.tarifa)]].forEach(function (par) {
            const caja = crear("div");
            caja.appendChild(crear("span", "", par[0]));
            caja.appendChild(crear("strong", "", par[1]));
            detalle.appendChild(caja);
        });
        // al tocar la fila se abre o se cierra el detalle
        fila.addEventListener("click", function () {
            fila.classList.toggle("abierta");
            detalle.classList.toggle("abierto");
        });
        contenedor.appendChild(fila);
        contenedor.appendChild(detalle);
    });
}
// Fin de lista de servicios
// Inicio de cambiar periodo
function actualizarTodo() {
    const datosPeriodo = calcularPeriodo(periodo);
    const lista = gastosEntre(datosPeriodo.inicio, datosPeriodo.fin);
    const anterior = gastosEntre(datosPeriodo.inicioAnterior, datosPeriodo.inicio);
    const ultimo = new Date(datosPeriodo.fin);
    ultimo.setDate(ultimo.getDate() - 1);
    document.getElementById("rangoFechas").textContent = datosPeriodo.inicio.toLocaleDateString("es-CO", { day: "numeric", month: "short" }) + " - " + ultimo.toLocaleDateString("es-CO", { day: "numeric", month: "short", year: "numeric" });
    dibujarResumen(lista, anterior);
    dibujarBarras(datosPeriodo);
    dibujarDona(lista);
    dibujarLista(lista);
}
document.querySelectorAll(".periodo").forEach(function (boton) {
    boton.addEventListener("click", function () {
        document.querySelectorAll(".periodo").forEach(function (otro) { otro.classList.remove("activo"); });
        boton.classList.add("activo");
        periodo = boton.dataset.periodo;
        actualizarTodo();
    });
});
// Descargar resumen: abre imprimir (ahi se puede "Guardar como PDF")
document.getElementById("botonDescargar").addEventListener("click", function () {
    window.print();
});
// Fin de cambiar periodo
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
    if (evento.key === "Escape") perfil.classList.remove("abierto");
});
// Fin de menu del perfil y menu en celular
// Inicio de arrancar la pagina
actualizarTodo();
// Fin de arrancar la pagina