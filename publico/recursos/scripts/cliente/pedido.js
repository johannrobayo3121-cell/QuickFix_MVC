// Inicio de pedido del cliente
// El pedido son las problematicas y los problemas concretos que el cliente elige.
// Se guarda en el navegador (sessionStorage) mientras avanza por las paginas, asi el link no se vuelve gigante.
// Forma del pedido: [{ categoria: "Plomería", icono: "fa-faucet-drip", problemas: [{ nombre: "Fuga de agua", icono: "fa-droplet" }] }]
const Pedido = (function () {
    const clave = "qf_pedido";
    function iconoValido(nombre, porDefecto) {
        return /^fa-[a-z0-9-]+$/.test(nombre || "") ? nombre : porDefecto;
    }
    // deja solo datos validos (por si alguien cambia el sessionStorage a mano)
    function limpiar(grupos) {
        if (!Array.isArray(grupos)) return [];
        return grupos.map(function (grupo) {
            return {
                categoria: String(grupo.categoria || "").slice(0, 60),
                icono: iconoValido(grupo.icono, "fa-screwdriver-wrench"),
                problemas: (Array.isArray(grupo.problemas) ? grupo.problemas : []).map(function (problema) {
                    return { nombre: String(problema.nombre || "").slice(0, 80), icono: iconoValido(problema.icono, "fa-wrench") };
                }).filter(function (problema) { return problema.nombre !== ""; })
            };
        }).filter(function (grupo) { return grupo.categoria !== "" && grupo.problemas.length > 0; });
    }
    function guardar(grupos) {
        try { sessionStorage.setItem(clave, JSON.stringify(limpiar(grupos))); } catch (error) {}
    }
    function borrar() {
        try { sessionStorage.removeItem(clave); } catch (error) {}
    }
    function leer() {
        let grupos = [];
        try { grupos = limpiar(JSON.parse(sessionStorage.getItem(clave) || "[]")); } catch (error) { grupos = []; }
        if (grupos.length > 0) return grupos;
        // si no hay pedido guardado, se arma con un solo problema que venga en el link (forma antigua)
        const parametros = new URLSearchParams(window.location.search);
        const categoria = parametros.get("categoria");
        const problema = parametros.get("problema");
        if (categoria && problema) {
            return limpiar([{ categoria: categoria, icono: parametros.get("iconoCategoria"), problemas: [{ nombre: problema, icono: parametros.get("icono") }] }]);
        }
        return [];
    }
    function categorias(grupos) {
        return grupos.map(function (grupo) { return grupo.categoria; });
    }
    function todosLosProblemas(grupos) {
        return grupos.reduce(function (lista, grupo) { return lista.concat(grupo.problemas); }, []);
    }
    // "Plomería + Electricidad"
    function textoCategorias(grupos) {
        return categorias(grupos).join(" + ");
    }
    // "Fuga de agua" o "Fuga de agua y 2 más"
    function textoCorto(grupos) {
        const problemas = todosLosProblemas(grupos);
        if (problemas.length === 0) return "Sin problema";
        if (problemas.length === 1) return problemas[0].nombre;
        return problemas[0].nombre + " y " + (problemas.length - 1) + " más";
    }
    // "3 problemas en 2 problemáticas"
    function textoCantidad(grupos) {
        const total = todosLosProblemas(grupos).length;
        return total + (total === 1 ? " problema" : " problemas") + " en " + grupos.length + (grupos.length === 1 ? " problemática" : " problemáticas");
    }
    // dibuja la lista agrupada por problematica dentro de un contenedor
    function dibujarLista(contenedor, grupos) {
        contenedor.innerHTML = "";
        grupos.forEach(function (grupo) {
            const bloque = document.createElement("div");
            bloque.className = "grupo-pedido";
            const titulo = document.createElement("div");
            titulo.className = "grupo-pedido-titulo";
            const icono = document.createElement("i");
            icono.className = "fa-solid " + grupo.icono;
            const nombre = document.createElement("strong");
            nombre.textContent = grupo.categoria;
            const cantidad = document.createElement("span");
            cantidad.textContent = grupo.problemas.length + (grupo.problemas.length === 1 ? " problema" : " problemas");
            titulo.append(icono, nombre, cantidad);
            const lista = document.createElement("ul");
            lista.className = "grupo-pedido-lista";
            grupo.problemas.forEach(function (problema) {
                const elementoLista = document.createElement("li");
                const iconoProblema = document.createElement("i");
                iconoProblema.className = "fa-solid " + problema.icono;
                elementoLista.append(iconoProblema, " " + problema.nombre);
                lista.appendChild(elementoLista);
            });
            bloque.append(titulo, lista);
            contenedor.appendChild(bloque);
        });
    }
    return {
        guardar: guardar,
        borrar: borrar,
        leer: leer,
        categorias: categorias,
        todosLosProblemas: todosLosProblemas,
        textoCategorias: textoCategorias,
        textoCorto: textoCorto,
        textoCantidad: textoCantidad,
        dibujarLista: dibujarLista
    };
})();
// Fin de pedido del cliente
