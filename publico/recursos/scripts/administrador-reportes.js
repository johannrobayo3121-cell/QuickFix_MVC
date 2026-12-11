// Inicio de pestañas de reportes
// Al dar clic en una pestaña se muestra su tabla y se esconden las otras
const pestanas = document.querySelectorAll('.reporte-pestana');
const paneles = document.querySelectorAll('.reporte-panel');
pestanas.forEach((pestana) => {
  pestana.addEventListener('click', () => {
    pestanas.forEach((otra) => otra.classList.remove('activa'));
    paneles.forEach((panel) => panel.classList.remove('activo'));
    pestana.classList.add('activa');
    document.getElementById(pestana.dataset.panel).classList.add('activo');
  });
});
// Fin de pestañas de reportes
