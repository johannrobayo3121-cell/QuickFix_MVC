(() => {
  'use strict';
  const encabezado = document.querySelector('.encabezado');
  const formularioCliente = document.getElementById('formulario-ingreso-cliente');
  const formularioTecnico = document.getElementById('formulario-ingreso-tecnico');
  const rolCliente = document.getElementById('rol-cliente');
  const rolTecnico = document.getElementById('rol-tecnico');
  const inicio = Number(document.body.dataset.rolInicial || 1);

  function seleccionarRol(rol) {
    const esTecnico = rol === 2;
    encabezado.classList.toggle('modo-tecnico', esTecnico);
    // modo administrador: formulario en el centro y un video a cada lado
    encabezado.classList.toggle('modo-administrador', rol === 3);
    rolCliente.value = '1';
    rolTecnico.value = '2';
    document.querySelectorAll('[data-rol]').forEach((boton) => {
      const seleccionado = Number(boton.dataset.rol) === rol;
      boton.classList.toggle('seleccionado', seleccionado);
      boton.setAttribute('aria-pressed', seleccionado ? 'true' : 'false');
    });
    const subtituloCliente = document.querySelector('.cuadro-formulario.parte-cliente .subtitulo');
    if (subtituloCliente) {
      subtituloCliente.textContent = 'Acceso exclusivo para clientes';
    }
  }

  document.querySelectorAll('[data-rol]').forEach((boton) => {
    boton.addEventListener('click', () => seleccionarRol(Number(boton.dataset.rol)));
  });

  document.querySelectorAll('.ver-clave').forEach((boton) => {
    boton.addEventListener('click', () => {
      const campoEntrada = boton.parentElement.querySelector('input');
      const visible = campoEntrada.type === 'password';
      campoEntrada.type = visible ? 'text' : 'password';
      boton.setAttribute('aria-label', visible ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
  });

  seleccionarRol([1, 2, 3].includes(inicio) ? inicio : 1);
})();
