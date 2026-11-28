/**
 * Carrito de compras en el navegador (localStorage).
 * Agregar, quitar, cambiar cantidad y calcular total sin recargar la página.
 * El servidor vuelve a validar todo antes de guardar el pedido.
 */
(function () {
  'use strict';

  var CLAVE = 'estilo_leon_carrito';

  function leer() {
    try {
      var datos = JSON.parse(localStorage.getItem(CLAVE) || '[]');
      return Array.isArray(datos) ? datos : [];
    } catch (e) {
      return [];
    }
  }

  function guardar(items) {
    localStorage.setItem(CLAVE, JSON.stringify(items));
    actualizarContador();
  }

  function actualizarContador() {
    var contador = document.getElementById('carrito-contador');
    if (!contador) return;
    var total = leer().reduce(function (suma, item) { return suma + item.cantidad; }, 0);
    contador.textContent = String(total);
    contador.classList.toggle('visible', total > 0);
  }

  function dinero(valor) {
    return '$' + Number(valor).toFixed(2);
  }

  // Select de cantidades: del 1 al stock, con tope de 10 opciones.
  function opcionesCantidad(select, stock, actual) {
    if (!select) return;
    var tope = Math.max(0, Math.min(10, parseInt(stock, 10) || 0));
    var valor = parseInt(actual, 10);
    if (!valor || valor < 1) valor = 1;
    if (valor > tope) valor = tope;
    select.replaceChildren();
    if (tope < 1) {
      var agotado = document.createElement('option');
      agotado.value = '0';
      agotado.textContent = 'Agotado';
      select.appendChild(agotado);
      select.disabled = true;
      return;
    }
    select.disabled = false;
    for (var n = 1; n <= tope; n++) {
      var opcion = document.createElement('option');
      opcion.value = String(n);
      opcion.textContent = String(n);
      opcion.selected = n === valor;
      select.appendChild(opcion);
    }
  }

  function aviso(texto) {
    var caja = document.createElement('div');
    caja.className = 'aviso-carrito';
    caja.textContent = texto;
    document.body.appendChild(caja);
    window.setTimeout(function () { caja.remove(); }, 2600);
  }

  function agregar(datos) {
    var id = Number(datos.id);
    var talla = String(datos.talla || '').trim().toUpperCase();
    var max = Math.min(10, Number(datos.max) || 0);
    var cantidad = parseInt(datos.cantidad, 10);
    if (!cantidad || cantidad < 1) cantidad = 1;
    if (cantidad > max) cantidad = max;

    if (!id || !talla) {
      aviso('Elige una talla antes de agregar.');
      return false;
    }
    if (!max || max < 1) {
      aviso('Esa talla está agotada.');
      return false;
    }

    var items = leer();
    var existente = items.find(function (item) { return item.id === id && item.talla === talla; });
    if (existente) {
      if (existente.cantidad + cantidad > max) {
        aviso('No hay más unidades disponibles de esa talla.');
        return false;
      }
      existente.cantidad += cantidad;
    } else {
      items.push({
        id: id,
        talla: talla,
        nombre: String(datos.nombre || 'Producto'),
        precio: Number(datos.precio) || 0,
        cantidad: cantidad,
        max: max
      });
    }
    guardar(items);
    aviso('Agregado al carrito');
    return true;
  }

  function quitar(id, talla) {
    guardar(leer().filter(function (item) {
      return !(item.id === Number(id) && item.talla === String(talla));
    }));
    pintarCarrito();
  }

  function cambiar(id, talla, cantidad) {
    var items = leer();
    var item = items.find(function (i) { return i.id === Number(id) && i.talla === String(talla); });
    if (!item) return;
    var nueva = parseInt(cantidad, 10);
    if (!nueva || nueva < 1) nueva = 1;
    var tope = Math.min(10, parseInt(item.max, 10) || 0);
    if (nueva > tope) nueva = tope > 0 ? tope : 1;
    item.cantidad = nueva;
    guardar(items);
    pintarCarrito();
  }

  function pintarCarrito() {
    var tbody = document.getElementById('carrito-filas');
    if (!tbody) return;

    var items = leer();
    var vacio = document.getElementById('carrito-vacio');
    var contenido = document.getElementById('carrito-contenido');
    vacio.classList.toggle('d-none', items.length > 0);
    contenido.classList.toggle('d-none', items.length === 0);
    tbody.replaceChildren();

    var suma = 0;
    var unidades = 0;

    items.forEach(function (item) {
      var subtotal = item.precio * item.cantidad;
      suma += subtotal;
      unidades += item.cantidad;

      var fila = document.createElement('tr');

      var celdaProducto = document.createElement('td');
      var fuerte = document.createElement('strong');
      fuerte.textContent = item.nombre;
      var peque = document.createElement('div');
      peque.className = 'small text-muted';
      peque.textContent = dinero(item.precio) + ' c/u';
      celdaProducto.append(fuerte, peque);

      var celdaTalla = document.createElement('td');
      celdaTalla.textContent = item.talla;

      var celdaPrecio = document.createElement('td');
      celdaPrecio.textContent = dinero(item.precio);

      var celdaCantidad = document.createElement('td');
      var selector = document.createElement('select');
      selector.className = 'form-select form-select-sm input-cantidad';
      selector.setAttribute('aria-label', 'Cantidad de ' + item.nombre);
      selector.dataset.id = String(item.id);
      selector.dataset.talla = item.talla;
      opcionesCantidad(selector, item.max, item.cantidad);
      celdaCantidad.appendChild(selector);

      var celdaSubtotal = document.createElement('td');
      celdaSubtotal.textContent = dinero(subtotal);

      var celdaBorrar = document.createElement('td');
      var botonBorrar = document.createElement('button');
      botonBorrar.type = 'button';
      botonBorrar.className = 'btn btn-sm btn-outline-danger';
      botonBorrar.textContent = 'Quitar';
      botonBorrar.dataset.quitar = '';
      botonBorrar.dataset.id = String(item.id);
      botonBorrar.dataset.talla = item.talla;
      celdaBorrar.appendChild(botonBorrar);

      fila.append(celdaProducto, celdaTalla, celdaPrecio, celdaCantidad, celdaSubtotal, celdaBorrar);
      tbody.appendChild(fila);
    });

    document.getElementById('carrito-total').textContent = dinero(suma);
    document.getElementById('carrito-articulos').textContent = String(unidades);
    document.getElementById('carrito-items').value = JSON.stringify(items);
    var botonConfirmar = document.getElementById('btn-confirmar');
    if (botonConfirmar) botonConfirmar.disabled = items.length === 0;
  }

  // Utilidad pública para el carrusel y las tarjetas.
  window.opcionesCantidad = opcionesCantidad;

  // API pública para otros scripts.
  window.carrito = {
    items: leer,
    agregar: agregar,
    quitar: quitar,
    cambiar: cambiar,
    vaciar: function () { guardar([]); pintarCarrito(); },
    total: function () {
      return leer().reduce(function (suma, item) { return suma + item.precio * item.cantidad; }, 0);
    }
  };

  // Eventos delegados: funcionan también con elementos creados dinámicamente.
  document.addEventListener('click', function (evento) {
    var agregarBoton = evento.target.closest('[data-agregar]');
    if (agregarBoton) {
      // En el carrusel el botón ya trae talla/max; en las tarjetas se toman
      // del botón de talla seleccionado dentro de la misma tarjeta.
      var tarjeta = agregarBoton.closest('.card-producto');
      var tallaSeleccionada = !agregarBoton.dataset.talla && tarjeta
        ? tarjeta.querySelector('.talla.sel') : null;
      var talla = agregarBoton.dataset.talla ||
        (tallaSeleccionada ? tallaSeleccionada.dataset.talla : '');
      var max = agregarBoton.dataset.max ||
        (tallaSeleccionada ? tallaSeleccionada.dataset.stock : '0');
      var selectorCantidad = tarjeta ? tarjeta.querySelector('.select-cantidad')
        : document.getElementById('hero-cantidad');
      agregar({
        id: agregarBoton.dataset.id,
        talla: talla,
        nombre: agregarBoton.dataset.nombre,
        precio: agregarBoton.dataset.precio,
        max: max,
        cantidad: selectorCantidad ? selectorCantidad.value : 1
      });
      return;
    }

    var tallaBoton = evento.target.closest('.tallas-card .talla');
    if (tallaBoton) {
      var tarjeta = tallaBoton.closest('.card-producto');
      tarjeta.querySelectorAll('.talla').forEach(function (b) { b.classList.remove('sel'); });
      tallaBoton.classList.add('sel');
      var stock = parseInt(tallaBoton.dataset.stock, 10) || 0;
      var selector = tarjeta.querySelector('.select-cantidad');
      var boton = tarjeta.querySelector('[data-agregar]');
      opcionesCantidad(selector, stock, selector ? selector.value : 1);
      if (boton) {
        boton.disabled = stock < 1;
        boton.textContent = stock < 1 ? 'Agotado' : 'Agregar al carrito';
      }
      return;
    }

    var borrarBoton = evento.target.closest('[data-quitar]');
    if (borrarBoton) {
      quitar(borrarBoton.dataset.id, borrarBoton.dataset.talla);
      return;
    }

    if (evento.target.closest('#carrito-vaciar')) {
      window.carrito.vaciar();
      aviso('Carrito vaciado');
    }
  });

  document.addEventListener('change', function (evento) {
    var input = evento.target.closest('.input-cantidad');
    if (input && input.dataset.id) {
      cambiar(input.dataset.id, input.dataset.talla, input.value);
    }
  });

  var formulario = document.getElementById('form-pedido');
  if (formulario) {
    formulario.addEventListener('submit', function (evento) {
      var items = leer();
      document.getElementById('carrito-items').value = JSON.stringify(items);
      if (items.length === 0) {
        evento.preventDefault();
        aviso('Agrega productos antes de confirmar.');
      }
    });
  }

  actualizarContador();
  pintarCarrito();
})();
