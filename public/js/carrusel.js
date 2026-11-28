/**
 * Carrusel de la portada.
 * Los productos ya NO están escritos a mano: vienen de la base de datos
 * en el atributo data-productos del elemento #hero (JSON generado en PHP).
 * Aquí se manipula el DOM con JavaScript.
 */
(function () {
  'use strict';

  var hero = document.getElementById('hero');
  if (!hero || !hero.dataset.productos) return;

  var productos;
  try {
    productos = JSON.parse(hero.dataset.productos);
  } catch (e) {
    return;
  }
  if (!Array.isArray(productos) || productos.length === 0) return;

  // Solo colores de fondo: la información de las prendas viene de la BD.
  var temas = [
    { c1: '#2a2a2a', c2: '#5a5a5a', claro: false },
    { c1: '#bdbdc4', c2: '#ececf0', claro: true },
    { c1: '#7a0a36', c2: '#e0145f', claro: false },
    { c1: '#26314a', c2: '#5d7398', claro: false },
    { c1: '#4a3c32', c2: '#a38562', claro: false }
  ];

  var camisa = document.getElementById('camisa');
  var nombre = document.getElementById('nombre');
  var precio = document.getElementById('precio');
  var antes = document.getElementById('antes');
  var contenedorTallas = document.getElementById('tallas');
  var puntos = document.getElementById('puntos');
  var botonAgregar = document.getElementById('hero-agregar');
  var selectCantidad = document.getElementById('hero-cantidad');
  var indice = 0;

  function construirPuntos() {
    if (!puntos) return;
    puntos.replaceChildren();
    productos.forEach(function (_, i) {
      var punto = document.createElement('button');
      punto.type = 'button';
      punto.className = 'punto' + (i === 0 ? ' activo' : '');
      punto.setAttribute('aria-label', 'Ver producto ' + (i + 1));
      punto.addEventListener('click', function () {
        if (i !== indice) mover(i - indice);
      });
      puntos.appendChild(punto);
    });
  }

  function sincronizarBoton() {
    if (!botonAgregar || botonAgregar.dataset.soloClientes === '1') return;
    var producto = productos[indice];
    var seleccion = contenedorTallas ? contenedorTallas.querySelector('.talla.sel') : null;
    var stock = seleccion ? (parseInt(seleccion.dataset.stock, 10) || 0) : 0;
    botonAgregar.dataset.id = String(producto.id);
    botonAgregar.dataset.talla = seleccion ? seleccion.dataset.talla : '';
    botonAgregar.dataset.nombre = producto.nombre;
    botonAgregar.dataset.precio = String(producto.precio);
    botonAgregar.dataset.max = String(stock);
    if (window.opcionesCantidad) {
      window.opcionesCantidad(selectCantidad, stock, selectCantidad ? selectCantidad.value : 1);
    }
    botonAgregar.disabled = stock < 1;
    botonAgregar.textContent = stock < 1 ? 'Agotado' : 'Agregar al carrito';
  }

  function mostrar() {
    var producto = productos[indice];
    var tema = temas[indice % temas.length];

    camisa.src = producto.imagen;
    camisa.alt = producto.nombre;
    nombre.textContent = producto.nombre;
    precio.textContent = '$' + Number(producto.precio).toFixed(2);
    antes.textContent = producto.antes ? '$' + Number(producto.antes).toFixed(2) : '';
    antes.style.display = producto.antes ? 'block' : 'none';

    hero.style.background = 'radial-gradient(circle at 50% 35%, ' + tema.c2 + ', ' + tema.c1 + ' 75%)';
    hero.classList.toggle('claro', tema.claro);

    // Tallas con stock > 0, tal como vienen de la tabla producto_tallas.
    contenedorTallas.replaceChildren();
    (producto.tallas || []).forEach(function (talla, i) {
      var boton = document.createElement('button');
      boton.type = 'button';
      boton.className = 'talla' + (i === 0 ? ' sel' : '');
      boton.textContent = talla.talla;
      boton.dataset.talla = talla.talla;
      boton.dataset.stock = String(talla.stock);
      contenedorTallas.appendChild(boton);
    });

    if (puntos) {
      Array.from(puntos.children).forEach(function (punto, i) {
        punto.classList.toggle('activo', i === indice);
      });
    }
    sincronizarBoton();
    camisa.classList.remove('sale');
  }

  function mover(direccion) {
    indice = (indice + direccion + productos.length) % productos.length;
    camisa.classList.add('sale');
    window.setTimeout(mostrar, 180);
  }

  document.getElementById('prev').addEventListener('click', function () { mover(-1); });
  document.getElementById('next').addEventListener('click', function () { mover(1); });

  contenedorTallas.addEventListener('click', function (evento) {
    var boton = evento.target.closest('.talla');
    if (!boton) return;
    contenedorTallas.querySelectorAll('.talla').forEach(function (b) { b.classList.remove('sel'); });
    boton.classList.add('sel');
    sincronizarBoton();
  });

  construirPuntos();
  mostrar();
})();
