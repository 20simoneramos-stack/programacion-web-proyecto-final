/** Utilidades pequeñas compartidas por todas las páginas. */
(function () {
  'use strict';

  /** Confirmación antes de enviar formularios de borrado (admin). */
  window.confirmarAccion = function (formulario, mensaje) {
    return window.confirm(mensaje);
  };

  /** Los mensajes flash se ocultan solos después de unos segundos. */
  document.addEventListener('DOMContentLoaded', function () {
    var alertas = document.querySelectorAll('.alert-dismissible');
    alertas.forEach(function (alerta) {
      window.setTimeout(function () {
        if (alerta.classList.contains('show')) {
          var boton = alerta.querySelector('.btn-close');
          if (boton) boton.click();
        }
      }, 7000);
    });
  });
})();
