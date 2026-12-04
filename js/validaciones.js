document.addEventListener('DOMContentLoaded', () => {
  const cajaAlerta = document.getElementById('caja-alerta');

  // pura calidad
  function mostrarAlerta(mensaje, tipo) {
    if (!cajaAlerta) return;
    cajaAlerta.textContent = mensaje;
    cajaAlerta.className = `alert ${tipo === 'error' ? 'alert-error' : 'alert-exito'}`;
  }

  // formulario de Login (index)
  const formLogin = document.getElementById('form-login');
  if (formLogin) {
    formLogin.addEventListener('submit', (e) => {
      const usuario = document.getElementById('usuario');
      const password = document.getElementById('password');

      usuario.classList.remove('campo-error');
      password.classList.remove('campo-error');

      if (usuario.value.trim() === '' || password.value.trim() === '') {
        e.preventDefault();
        if (usuario.value.trim() === '') usuario.classList.add('campo-error');
        if (password.value.trim() === '') password.classList.add('campo-error');
        mostrarAlerta('Por favor, completa tu usuario y contraseña.', 'error');
      }
    });
  }

  // formulario de encuesta (encuesta)
  const formEncuesta = document.getElementById('form-encuesta');
  if (formEncuesta) {
    formEncuesta.addEventListener('submit', (e) => {
      const edad = document.getElementById('edad');
      const genero = document.getElementById('genero');
      const inputsHoras = document.querySelectorAll('.input-horas');

      // campos básicos
      if (edad.value.trim() === '' || genero.value === '') {
        e.preventDefault();
        mostrarAlerta('Debes ingresar tu edad y seleccionar tu género.', 'error');
        return;
      }

      // Validad la edad (de 10-100 años)
      const valorEdad = Number(edad.value);
      if (valorEdad < 10 || valorEdad > 100) {
        e.preventDefault();
        edad.classList.add('campo-error');
        mostrarAlerta('Ingresa una edad válida entre 10 y 100 años.', 'error');
        return;
      }

      // Validar horas (0-24, mínimo 1)
      let totalHoras = 0;
      let errorHoras = false;

      inputsHoras.forEach(input => {
        input.classList.remove('campo-error');
        const hrs = Number(input.value);

        if (hrs < 0 || hrs > 24 || isNaN(hrs)) {
          input.classList.add('campo-error');
          errorHoras = true;
        }
        totalHoras += hrs;
      });

      if (errorHoras) {
        e.preventDefault();
        mostrarAlerta('Las horas por aplicación deben estar entre 0 y 24.', 'error');
        return;
      }

      if (totalHoras === 0) {
        e.preventDefault();
        mostrarAlerta('Registra al menos una aplicación con horas de uso mayores a 0.', 'error');
      }
    });
  }
});

// Los estilos vendran al final del proyecto.