/* Comentarios por local (se guardan en el navegador con localStorage).
   Cada página de local tiene su propia lista: data-local="local1", "local2"... */
(function () {
    var seccion = document.getElementById('comentarios');
    var btnSeccion = document.getElementById('btn-comentarios');   /* botón de la barra izquierda */
    var btnAgregar = document.getElementById('btn-agregar');       /* tarjeta "Agregar comentario" */
    var caja = document.getElementById('form-comentario');         /* tarjeta "Tu opinión" */
    if (!seccion || !btnSeccion || !btnAgregar || !caja) return;

    var form = caja.querySelector('form');
    var tarjetas = seccion.querySelector('.tarjetas');
    var error = form.querySelector('.error');
    var texto = form.elements['comentario'];
    var KEY = 'comentarios:' + (seccion.dataset.local || 'local');

    function cargar() {
        try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; }
    }
    function guardar(lista) {
        try { localStorage.setItem(KEY, JSON.stringify(lista)); } catch (e) {}
    }
    function el(tag, clase, contenido) {
        var n = document.createElement(tag);
        if (clase) n.className = clase;
        if (contenido !== undefined) n.textContent = contenido;
        return n;
    }

    function crearTarjeta(c) {
        var art = el('article', 'tarjeta comentario');
        var cab = el('div', 'cabecera');
        cab.appendChild(el('span', 'avatar'));
        cab.appendChild(el('span', 'nombre', c.nombre));
        var estrellas = el('span', 'estrellas-fijas');
        estrellas.setAttribute('role', 'img');
        estrellas.setAttribute('aria-label', c.estrellas + ' de 5 estrellas');
        for (var i = 1; i <= 5; i++) estrellas.appendChild(el('i', 'estrella-fija' + (i <= c.estrellas ? ' on' : '')));
        cab.appendChild(estrellas);
        art.appendChild(cab);
        art.appendChild(el('div', 'texto', c.texto));
        return art;
    }

    function mostrar() {
        Array.prototype.slice.call(tarjetas.querySelectorAll('.comentario')).forEach(function (n) { n.remove(); });
        cargar().reverse().forEach(function (c) { tarjetas.appendChild(crearTarjeta(c)); });   /* el más nuevo primero */
    }

    /*Cajita de texto que se ajusta automáticamente*/
    function ajustarAlto() {
        texto.style.height = 'auto';
        texto.style.height = (texto.scrollHeight + texto.offsetHeight - texto.clientHeight) + 'px';
    }
    if (!(window.CSS && CSS.supports && CSS.supports('field-sizing', 'content'))) {
        texto.addEventListener('input', ajustarAlto);
    }

    /* Botón de comentario: muestra y oculta la sección de comentarios */
    btnSeccion.addEventListener('click', function () {
        var abrir = seccion.hidden;
        seccion.hidden = !abrir;
        btnSeccion.setAttribute('aria-expanded', String(abrir));
        if (abrir) seccion.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });

    /* Tarjeta "Agregar comentario": muestra y oculta el formulario */
    btnAgregar.addEventListener('click', function () {
        var abrir = caja.hidden;
        caja.hidden = !abrir;
        btnAgregar.setAttribute('aria-expanded', String(abrir));
        if (abrir) caja.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });

    /* Publicar */
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var marcada = form.querySelector('input[name="estrellas"]:checked');
        var t = texto.value.trim();
        if (!marcada) { error.textContent = 'Elige de 1 a 5 estrellas.'; return; }
        if (!t) { error.textContent = 'Escribe tu comentario.'; return; }
        error.textContent = '';

        var lista = cargar();
        lista.push({
            nombre: form.elements['nombre'].value.trim() || 'Anónimo',
            estrellas: parseInt(marcada.value, 10),
            texto: t,
            fecha: Date.now()
        });
        guardar(lista);

        form.reset();
        texto.style.height = '';
        caja.hidden = true;
        btnAgregar.setAttribute('aria-expanded', 'false');
        mostrar();
    });

    mostrar();
})();
