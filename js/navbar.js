document.addEventListener('DOMContentLoaded', () => {
  const btnMenu = document.getElementById('btn-menu');
  const menu = document.getElementById('menu-principal');

  if (!menu) return;

  // 1. Menú desplegable en celulares
  if (btnMenu) {
    btnMenu.addEventListener('click', () => {
      const abierto = menu.classList.toggle('abierto');
      btnMenu.setAttribute('aria-expanded', abierto);
    });
  }

  // 2. Resaltar enlace de la página actual
  const paginaActual = window.location.pathname.split('/').pop() || 'index.html';
  const enlaces = menu.querySelectorAll('a');

  enlaces.forEach(enlace => {
    const destino = enlace.getAttribute('href');
    if (destino === paginaActual) {
      enlace.classList.add('activo');
    }
  });

  // 3. Mostrar u ocultar opciones según el rol
  const rolUsuario = menu.getAttribute('data-rol') || 'invitado';

  enlaces.forEach(enlace => {
    const rolRequerido = enlace.getAttribute('data-role');
    
    // Si no es para todos ("all") y no coincide con el rol actual, se oculta
    if (rolRequerido !== 'all' && rolRequerido !== rolUsuario) {
      enlace.parentElement.style.display = 'none';
    }
  });
});